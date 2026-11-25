<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use App\Models\Order;
use App\Models\Car;
use App\Models\Driver;

use App\Mail\OrderStatusMail;
use App\Mail\PaymentVerifiedMail;
use App\Mail\PaymentRejectedMail;

/**
 * Mengelola transaksi penyewaan melalui panel admin.
 * Mencakup filter pencarian (kode pesanan, nama, nomor telepon, tanggal),
 * sinkronisasi status unit mobil & sopir otomatis,
 * verifikasi bukti pembayaran (DP/Pelunasan), serta pembatalan & penghapusan pesanan.
 */
class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan sewa dengan pencarian multi-kriteria dan pembatalan otomatis pesanan kedaluwarsa.
     */
    public function index(Request $request)
    {
        // Jalankan pengecekan dan batalkan pesanan pending yang telah melewati batas waktu bayar DP
        Order::cancelExpiredOrders();

        $search = $request->input('search');
        $orders = Order::with(['user', 'car.latestCondition', 'driver', 'extendedFrom', 'extensions'])
            ->when($search, function ($query) use ($search) {
                // Ekstrak ID numerik dari format kode seperti "#ORD-0003", "ORD-0003", atau "0003"
                $idSearch = $search;
                if (preg_match('/^#?ORD-?(\d+)$/i', $search, $matches)) {
                    $idSearch = intval($matches[1]);
                }

                // Kenali tanggal yang dimasukkan pada kolom pencarian.
                $dateStart = null;
                $dateEnd = null;
                try {
                    $parsed = \Carbon\Carbon::parse($search, 'Asia/Makassar');
                    $dateStart = $parsed->copy()->startOfDay()->utc();
                    $dateEnd = $parsed->copy()->endOfDay()->utc();
                } catch (\Exception $e) {}

                $query->where(function ($q) use ($search, $idSearch, $dateStart, $dateEnd) {
                    $q->where('id', $idSearch)
                      ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                      ->orWhereHas('car', fn($c) => $c->where('name', 'like', "%{$search}%"));

                    if ($dateStart && $dateEnd) {
                        $q->orWhereBetween('created_at', [$dateStart, $dateEnd]);
                    }
                });
            })
            ->latest()->paginate(10)->withQueryString();
        return view('admin.orders.index', compact('orders', 'search'));
    }

    /**
     * Menampilkan formulir detail dan pengubahan status pesanan/pembayaran rental.
     */
    public function edit(Order $order)
    {
        $order->load(['user', 'car.latestCondition.photos', 'driver', 'carCondition.photos', 'extendedFrom', 'extensions']);
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Memperbarui tahapan status pesanan rental atau status verifikasi pembayaran oleh admin.
     */
    public function update(Request $request, Order $order)
    {
        if ($order->status === 'cancelled' && ($request->status !== 'cancelled' || $request->payment_status !== $order->payment_status)) {
            return redirect()->back()->with('error', 'Pesanan yang dibatalkan tidak dapat diaktifkan atau diverifikasi kembali.');
        }
        $request->validate([
            'status' => 'required|string|in:pending,active,completed,completed_extended,cancelled',
            'payment_status' => 'required|string|in:unpaid,dp_uploaded,dp_rejected,partially_paid,rest_uploaded,rest_rejected,paid',
            'payment_rejected_reason' => 'nullable|string|max:500',
        ]);

        $previousStatus = $order->status;
        $previousPaymentStatus = $order->payment_status;

        $updateData = [
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ];

        if (in_array($request->payment_status, ['dp_rejected', 'rest_rejected']) && $request->filled('payment_rejected_reason')) {
            $updateData['payment_rejected_reason'] = $request->payment_rejected_reason;
        } elseif (in_array($request->payment_status, ['partially_paid', 'paid'])) {
            $updateData['payment_rejected_reason'] = null;
        }

        if ($request->status === 'cancelled') {
            $updateData['cancelled_by'] = 'admin';
        }

        $order->update($updateData);

        // Pulihkan pesanan induk ke active jika yang dibatalkan adalah perpanjangan sewa
        if ($request->status === 'cancelled' && $order->extended_from_order_id) {
            $parentOrder = Order::find($order->extended_from_order_id);
            if ($parentOrder && $parentOrder->status === 'completed_extended') {
                $parentOrder->update(['status' => 'active']);

                // Pulihkan status mobil induk ke rented
                if ($parentOrder->car) {
                    $parentOrder->car->update(['status' => 'rented']);
                }

                // Pulihkan status sopir induk ke on_duty (jika menggunakan sopir)
                if ($parentOrder->driver) {
                    $parentOrder->driver->update(['status' => 'on_duty']);
                }
            }
        }

        // Sinkronisasi status mobil otomatis
        $car = $order->car;
        if ($car) {
            if ($request->status === 'active') {
                $car->update(['status' => 'rented']);
            } elseif (in_array($request->status, ['completed', 'completed_extended', 'cancelled'])) {
                // Cek apakah ada pesanan aktif/pending lain untuk mobil ini sebelum mengubah ke available
                $otherActiveOrders = Order::where('car_id', $car->id)
                    ->where('id', '!=', $order->id)
                    ->whereIn('status', ['pending', 'active'])
                    ->exists();

                if (!$otherActiveOrders) {
                    $car->update(['status' => 'available']);
                }
            }
        }

        // Sinkronisasi status sopir otomatis (jika menggunakan sopir)
        $driver = $order->driver;
        if ($driver) {
            if ($request->status === 'active') {
                $driver->update(['status' => 'on_duty']);
            } elseif (in_array($request->status, ['completed', 'completed_extended', 'cancelled'])) {
                // Cek apakah ada pesanan aktif/pending lain untuk sopir ini sebelum mengubah ke available
                $otherActiveDriverOrders = Order::where('driver_id', $driver->id)
                    ->where('id', '!=', $order->id)
                    ->whereIn('status', ['pending', 'active'])
                    ->exists();

                if (!$otherActiveDriverOrders) {
                    $driver->update(['status' => 'available']);
                }
            }
        }

        // Kirim email notifikasi jika status pembayaran berubah
        if ($previousPaymentStatus !== $request->payment_status && $order->user && $order->user->email) {
            try {
                if ($request->payment_status === 'partially_paid') {
                    Mail::to($order->user->email)->send(new PaymentVerifiedMail($order, 'dp'));
                } elseif ($request->payment_status === 'paid') {
                    Mail::to($order->user->email)->send(new PaymentVerifiedMail($order, 'rest'));
                } elseif ($request->payment_status === 'dp_rejected') {
                    $reason = $order->payment_rejected_reason ?? 'Bukti transfer DP tidak dapat diverifikasi.';
                    Mail::to($order->user->email)->send(new PaymentRejectedMail($order, 'dp', $reason));
                } elseif ($request->payment_status === 'rest_rejected') {
                    $reason = $order->payment_rejected_reason ?? 'Bukti transfer pelunasan tidak dapat diverifikasi.';
                    Mail::to($order->user->email)->send(new PaymentRejectedMail($order, 'rest', $reason));
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email notifikasi pembayaran: ' . $e->getMessage());
            }
        }

        // Kirim notifikasi email jika tahapan status sewa berubah
        if ($previousStatus !== $request->status && $order->user && $order->user->email) {
            try {
                Mail::to($order->user->email)->send(new OrderStatusMail($order, $previousStatus, 'admin'));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email status pesanan: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders.index')->with('success', 'Detail dan status pesanan #ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) . ' berhasil diperbarui.');
    }

    /**
     * Memverifikasi atau menolak bukti transfer pembayaran (DP / Pelunasan) yang diunggah oleh penyewa.
     */
    public function verifyPayment(Request $request, Order $order)
    {
        if (!in_array($order->status, ['pending', 'active'], true)) {
            return redirect()->route('admin.orders.edit', $order->id)->with('error', 'Pembayaran pesanan ini tidak dapat diverifikasi atau ditolak karena pesanan sudah berakhir.');
        }
        $request->validate([
            'action' => 'required|in:verify,reject',
            'rejected_reason' => 'nullable|required_if:action,reject|string|max:500',
        ]);

        if ($request->action === 'verify') {
            if ($order->payment_status === 'dp_uploaded') {
                $order->payment_status = 'partially_paid';
                $order->status = 'active';
                $order->payment_rejected_reason = null;
                $order->save();

                // Sinkronisasi status mobil ke rented
                if ($order->car) {
                    $order->car->update(['status' => 'rented']);
                }
                // Sinkronisasi status sopir ke on_duty
                if ($order->driver) {
                    $order->driver->update(['status' => 'on_duty']);
                }

                // Kirim email notifikasi DP diverifikasi
                if ($order->user && $order->user->email) {
                    try {
                        Mail::to($order->user->email)->send(new PaymentVerifiedMail($order, 'dp'));
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal mengirim email verifikasi DP: ' . $e->getMessage());
                    }
                }

                return redirect()->route('admin.orders.edit', $order->id)->with('success', 'Bukti transfer DP berhasil diverifikasi. Pesanan aktif.');

            } elseif ($order->payment_status === 'rest_uploaded') {
                $order->payment_status = 'paid';
                $order->payment_rejected_reason = null;
                $order->save();

                // Kirim email notifikasi pelunasan diverifikasi
                if ($order->user && $order->user->email) {
                    try {
                        Mail::to($order->user->email)->send(new PaymentVerifiedMail($order, 'rest'));
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal mengirim email verifikasi pelunasan: ' . $e->getMessage());
                    }
                }

                return redirect()->route('admin.orders.edit', $order->id)->with('success', 'Bukti transfer pelunasan berhasil diverifikasi. Pembayaran lunas.');
            }
        } elseif ($request->action === 'reject') {
            if ($order->payment_status === 'dp_uploaded') {
                $order->payment_status = 'dp_rejected';
                $order->payment_rejected_reason = $request->rejected_reason;
                $order->save();

                // Kirim email notifikasi penolakan transfer DP
                if ($order->user && $order->user->email) {
                    try {
                        Mail::to($order->user->email)->send(new PaymentRejectedMail($order, 'dp', $request->rejected_reason));
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal mengirim email penolakan DP: ' . $e->getMessage());
                    }
                }

                return redirect()->route('admin.orders.edit', $order->id)->with('success', 'Bukti transfer DP ditolak. Penyewa dapat mengupload ulang.');

            } elseif ($order->payment_status === 'rest_uploaded') {
                $order->payment_status = 'rest_rejected';
                $order->payment_rejected_reason = $request->rejected_reason;
                $order->save();

                // Kirim email notifikasi penolakan transfer pelunasan
                if ($order->user && $order->user->email) {
                    try {
                        Mail::to($order->user->email)->send(new PaymentRejectedMail($order, 'rest', $request->rejected_reason));
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Gagal mengirim email penolakan pelunasan: ' . $e->getMessage());
                    }
                }

                return redirect()->route('admin.orders.edit', $order->id)->with('success', 'Bukti transfer pelunasan ditolak. Penyewa dapat mengupload ulang.');
            }
        }

        return redirect()->route('admin.orders.edit', $order->id)->with('error', 'Tidak ada tindakan yang dapat dilakukan pada status ini.');
    }

    /**
     * Menghapus pesanan secara permanen dan memulihkan status mobil/sopir jika tidak ada pesanan aktif lain.
     */
    public function destroy(Order $order)
    {
        // Sinkronisasi status mobil sebelum menghapus pesanan
        $car = $order->car;
        if ($car && in_array($order->status, ['pending', 'active'])) {
            // Cek apakah ada pesanan lain yang aktif/pending untuk mobil ini
            $otherActiveOrders = Order::where('car_id', $car->id)
                ->where('id', '!=', $order->id)
                ->whereIn('status', ['pending', 'active'])
                ->exists();

            if (!$otherActiveOrders) {
                $car->update(['status' => 'available']);
            }
        }

        // Sinkronisasi status sopir sebelum menghapus pesanan
        $driver = $order->driver;
        if ($driver && in_array($order->status, ['pending', 'active'])) {
            $otherActiveDriverOrders = Order::where('driver_id', $driver->id)
                ->where('id', '!=', $order->id)
                ->whereIn('status', ['pending', 'active'])
                ->exists();

            if (!$otherActiveDriverOrders) {
                $driver->update(['status' => 'available']);
            }
        }

        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus secara permanen.');
    }
}
