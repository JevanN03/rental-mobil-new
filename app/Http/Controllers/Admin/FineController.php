<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

use App\Mail\FineCreatedMail;
use App\Mail\FineUpdatedMail;

/**
 * Mengelola data denda penyewaan mobil oleh admin.
 * Mencakup pencatatan denda (keterlambatan, kerusakan, kebersihan, kelengkapan),
 * verifikasi/penolakan bukti transfer pembayaran denda, dan pengiriman notifikasi email ke penyewa.
 */
class FineController extends Controller
{
    /**
     * Menampilkan daftar denda dengan filter pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $fines = Fine::with('order.user', 'order.car')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('order', function ($q) use ($search) {
                    $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('car', fn($c) => $c->where('name', 'like', "%{$search}%"));
                })
                ->orWhere('id', 'like', "%{$search}%")
                ->orWhere('type', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()->paginate(10)->withQueryString();
        return view('admin.fines.index', compact('fines', 'search'));
    }

    /**
     * Menampilkan formulir pembuatan denda baru untuk pesanan rental.
     */
    public function create()
    {
        $orders = Order::with('user', 'car')
            ->where('status', 'completed')
            ->latest()
            ->get();
        return view('admin.fines.create', compact('orders'));
    }

    /**
     * Menyimpan data denda baru dan mengirimkan email notifikasi ke penyewa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => [
                'required',
                Rule::exists('orders', 'id')->where('status', 'completed'),
            ],
            'type' => 'required|in:keterlambatan,kerusakan,kebersihan,kelengkapan',
            'delay_hours' => 'required_if:type,keterlambatan|nullable|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:2000',
            'proof_image' => 'exclude_if:type,keterlambatan|required_if:type,kerusakan,kebersihan,kelengkapan|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => 'required|in:unpaid,payment_uploaded,payment_rejected,paid',
        ], $this->proofImageMessages());

        // Denda keterlambatan dihitung dari durasi, sedangkan kategori lainnya memerlukan bukti foto.
        if ($validated['type'] === 'keterlambatan') {
            $validated['amount'] = round(Order::findOrFail($validated['order_id'])->total_price * 0.1 * $validated['delay_hours'], 2);
            $validated['proof_image'] = null;
        } else {
            $validated['delay_hours'] = null;
            if ($request->hasFile('proof_image')) {
                $validated['proof_image'] = $request->file('proof_image')->store('fines', 'public');
            }
        }

        $fine = Fine::create($validated);

        // Kirim email notifikasi denda baru ke penyewa
        $fine->load('order.user', 'order.car');
        if ($fine->order && $fine->order->user && $fine->order->user->email) {
            try {
                Mail::to($fine->order->user->email)->send(new FineCreatedMail($fine));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email denda baru: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.fines.index')->with('success', 'Data denda berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail denda beserta foto bukti kondisi dan status pembayaran.
     */
    public function show(Fine $fine)
    {
        $fine->load('order.user', 'order.car');
        return view('admin.fines.show', compact('fine'));
    }

    /**
     * Menampilkan form edit data denda.
     */
    public function edit(Fine $fine)
    {
        $orders = Order::with('user', 'car')
            ->where(function ($query) use ($fine) {
                $query->where('status', 'completed')
                    ->orWhere('id', $fine->order_id);
            })
            ->latest()
            ->get();
        return view('admin.fines.edit', compact('fine', 'orders'));
    }

    /**
     * Memperbarui informasi denda dan mengirim email notifikasi perubahan ke penyewa.
     */
    public function update(Request $request, Fine $fine)
    {
        $validated = $request->validate([
            'order_id' => [
                'required',
                Rule::exists('orders', 'id')->where(function ($query) use ($fine) {
                    $query->where('status', 'completed')
                        ->orWhere('id', $fine->order_id);
                }),
            ],
            'type' => 'required|in:keterlambatan,kerusakan,kebersihan,kelengkapan',
            'delay_hours' => 'required_if:type,keterlambatan|nullable|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:2000',
            'proof_image' => 'exclude_if:type,keterlambatan|' . ($fine->proof_image ? 'nullable' : 'required_if:type,kerusakan,kebersihan,kelengkapan') . '|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => 'required|in:unpaid,payment_uploaded,payment_rejected,paid',
        ], $this->proofImageMessages());

        if ($validated['type'] === 'keterlambatan') {
            $validated['amount'] = round(Order::findOrFail($validated['order_id'])->total_price * 0.1 * $validated['delay_hours'], 2);
            if ($fine->proof_image && Storage::disk('public')->exists($fine->proof_image)) {
                Storage::disk('public')->delete($fine->proof_image);
            }
            $validated['proof_image'] = null;
        } else {
            $validated['delay_hours'] = null;
            if ($request->hasFile('proof_image')) {
                if ($fine->proof_image && Storage::disk('public')->exists($fine->proof_image)) {
                    Storage::disk('public')->delete($fine->proof_image);
                }
                $validated['proof_image'] = $request->file('proof_image')->store('fines', 'public');
            }
        }

        // Jika admin tidak memilih foto baru, pertahankan bukti yang tersimpan.
        if ($validated['type'] !== 'keterlambatan' && !$request->hasFile('proof_image')) {
            unset($validated['proof_image']);
        }

        $previousStatus = $fine->status;

        $fine->update($validated);

        // Kirim email notifikasi perubahan denda ke penyewa
        $fine->load('order.user', 'order.car');
        if ($fine->order && $fine->order->user && $fine->order->user->email) {
            try {
                Mail::to($fine->order->user->email)->send(new FineUpdatedMail($fine, $previousStatus));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email pembaruan denda: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.fines.index')->with('success', 'Data denda berhasil diperbarui.');
    }

    private function proofImageMessages(): array
    {
        return [
            'order_id.exists' => 'Penyewaan yang dipilih harus berstatus selesai.',
            'proof_image.required_if' => 'Foto bukti wajib diunggah untuk denda kerusakan, kebersihan, atau kelengkapan.',
            'proof_image.image' => 'Foto bukti denda harus berupa gambar.',
            'proof_image.mimes' => 'Format foto bukti denda harus JPG, JPEG, PNG, atau WEBP.',
            'proof_image.max' => 'Ukuran foto bukti denda maksimal 5 MB.',
            'proof_image.uploaded' => 'Foto bukti denda gagal diunggah. Pastikan ukuran berkas maksimal 5 MB.',
        ];
    }

    /**
     * Memverifikasi atau menolak bukti transfer pembayaran denda yang diunggah penyewa.
     */
    public function verifyPayment(Request $request, Fine $fine)
    {
        $request->validate([
            'action' => 'required|in:verify,reject',
            'rejected_reason' => 'nullable|required_if:action,reject|string|max:500',
        ]);

        $previousStatus = $fine->status;

        if ($request->action === 'verify') {
            $fine->status = 'paid';
            $fine->payment_rejected_reason = null;
            $fine->save();

            // Kirim email notifikasi denda lunas
            $fine->load('order.user', 'order.car');
            if ($fine->order && $fine->order->user && $fine->order->user->email) {
                try {
                    Mail::to($fine->order->user->email)->send(new FineUpdatedMail($fine, $previousStatus));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal mengirim email verifikasi denda: ' . $e->getMessage());
                }
            }

            return redirect()->back()->with('success', 'Bukti transfer denda berhasil diverifikasi. Status denda LUNAS.');
        } elseif ($request->action === 'reject') {
            $fine->status = 'payment_rejected';
            $fine->payment_rejected_reason = $request->rejected_reason;
            $fine->save();

            // Kirim email notifikasi denda ditolak
            $fine->load('order.user', 'order.car');
            if ($fine->order && $fine->order->user && $fine->order->user->email) {
                try {
                    Mail::to($fine->order->user->email)->send(new FineUpdatedMail($fine, $previousStatus));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal mengirim email penolakan denda: ' . $e->getMessage());
                }
            }

            return redirect()->back()->with('success', 'Bukti transfer denda ditolak. Penyewa dapat mengupload ulang.');
        }

        return redirect()->back()->with('error', 'Tindakan tidak valid.');
    }

    /**
     * Menghapus catatan denda dan berkas bukti fisik terkait dari penyimpanan.
     */
    public function destroy(Fine $fine)
    {
        if ($fine->proof_image && Storage::disk('public')->exists($fine->proof_image)) {
            Storage::disk('public')->delete($fine->proof_image);
        }
        if ($fine->payment_proof && Storage::disk('local')->exists($fine->payment_proof)) {
            Storage::disk('local')->delete($fine->payment_proof);
        }
        $fine->delete();
        return redirect()->route('admin.fines.index')->with('success', 'Data denda berhasil dihapus.');
    }
}
