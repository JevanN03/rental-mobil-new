<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Car;

use App\Models\Driver;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Mail\OrderStatusMail;

/**
 * Mengelola pemesanan mobil oleh penyewa.
 * Mencakup pemesanan baru, perpanjangan, pengunggahan identitas dan bukti pembayaran,
 * halaman instruksi pembayaran (DP / Pelunasan), riwayat pesanan sewa, serta pembatalan oleh penyewa.
 */
class OrderController extends Controller
{
    /**
     * Menampilkan formulir pemesanan sewa mobil (atau opsi ubah pesanan pending).
     */
    public function create(Request $request)
    {
        $car = Car::with('latestCondition.photos')->findOrFail($request->car_id);
        [$sourceOrder, $sourceExtension] = $this->bookingContext($request, $car);

        if (!$car->isAvailable() && !$sourceExtension && !$sourceOrder) {
            return redirect()->route('cars.index')->with('error', 'Mobil ini saat ini tidak tersedia untuk disewa.');
        }

        $drivers = Driver::where('status', 'available')->get();
        $prefill = $sourceOrder;
        $extendOrder = $sourceExtension;
        // Sopir yang sedang bertugas hanya ditampilkan jika terkait pesanan milik penyewa.
        foreach ([$sourceOrder?->driver, $sourceExtension?->driver] as $currentDriver) {
            if ($currentDriver && !$drivers->contains('id', $currentDriver->id)) {
                $drivers->push($currentDriver);
            }
        }

        return view('frontend.orders.create', compact('car', 'drivers', 'prefill', 'extendOrder'));
    }

    /**
     * Menampilkan formulir perpanjangan durasi sewa untuk pesanan yang sedang aktif.
     */
    public function extend(Order $order)
    {
        // Hanya penyewa yang memiliki pesanan aktif yang dapat memperpanjangnya.
        if ($order->user_id !== auth()->id() || $order->status !== 'active') {
            abort(403, 'Akses ditolak atau pesanan tidak dapat diperpanjang.');
        }

        $car = $order->car;
        
        $drivers = Driver::where('status', 'available')->get();
        if ($order->driver_id) {
            $currentDriver = Driver::find($order->driver_id);
            if ($currentDriver && !$drivers->contains('id', $currentDriver->id)) {
                $drivers->push($currentDriver);
            }
        }

        $extendOrder = $order;
        return view('frontend.orders.create', compact('car', 'drivers', 'extendOrder'));
    }

    /**
     * Memperbarui profil data diri pelanggan secara instan melalui AJAX dari formulir sewa.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:1000',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->save();

        return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui.']);
    }

    /**
     * Menyimpan transaksi pesanan rental baru / pembaruan pesanan pending ke basis data.
     */
    public function store(Request $request)
    {
        return DB::transaction(fn () => $this->storeBooking($request));
    }

    private function storeBooking(Request $request)
    {
        $request->validate([
            'car_id' => 'required|integer|exists:cars,id',
            'from_order' => 'nullable|integer|exists:orders,id',
            'extend_from_id' => 'nullable|integer|exists:orders,id',
        ]);
        $car = Car::lockForUpdate()->findOrFail($request->car_id);
        [$existingOrder, $extendOrder] = $this->bookingContext($request, $car);

        $rules = [
            'car_id' => 'required|exists:cars,id',
            'service_type' => 'required|in:lepas_kunci,dengan_sopir',
            'rent_type' => 'required|in:harian,jam',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'birth_date' => 'required|date|before_or_equal:' . now()->subYears(17)->format('Y-m-d') . '|after_or_equal:' . now()->subYears(80)->format('Y-m-d'),
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'car_condition_confirmed' => 'nullable|accepted',
        ];

        // Identitas wajib untuk kedua layanan; pesanan yang sah dapat memakai dokumen sebelumnya.
        $hasExistingDoc = (bool) ($extendOrder?->identity_doc_path ?? $existingOrder?->identity_doc_path);
        $rules['identity_doc'] = ($hasExistingDoc ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg|max:5120';

        if ($request->service_type === 'dengan_sopir') {
            $rules['rent_type'] = 'required|in:harian';
            $rules['pickup_location'] = 'required|string|max:500';
            $rules['driver_id'] = 'required|exists:drivers,id';
        }

        $messages = [
            'car_id.required' => 'Mobil yang akan disewa wajib dipilih.',
            'car_id.exists' => 'Mobil yang dipilih tidak ditemukan dalam sistem kami.',
            'service_type.required' => 'Tipe layanan (Lepas Kunci / Dengan Sopir) wajib dipilih.',
            'service_type.in' => 'Tipe layanan yang dipilih tidak valid.',
            'rent_type.required' => 'Durasi sewa (Harian / Per Jam) wajib dipilih.',
            'rent_type.in' => 'Durasi sewa yang dipilih tidak valid.',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.date' => 'Format tanggal mulai sewa tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi.',
            'end_date.date' => 'Format tanggal selesai sewa tidak valid.',
            'end_date.after' => 'Tanggal selesai sewa harus sesudah tanggal mulai sewa.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'birth_date.before_or_equal' => 'Usia penyewa minimal harus 17 tahun.',
            'birth_date.after_or_equal' => 'Tanggal lahir yang diisi tidak valid.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.max' => 'Alamat tidak boleh lebih dari 500 karakter.',
            'car_condition_confirmed.accepted' => 'Checklist konfirmasi kondisi mobil wajib dicentang.',
            'identity_doc.required' => 'Dokumen identitas (SIM/KTP/Paspor) wajib diunggah.',
            'identity_doc.image' => 'Dokumen identitas harus berupa file gambar.',
            'identity_doc.mimes' => 'Format dokumen identitas harus JPG, JPEG, atau PNG.',
            'identity_doc.max' => 'Ukuran file dokumen identitas maksimal 5MB.',
            'pickup_location.required' => 'Lokasi penjemputan wajib diisi.',
            'pickup_location.max' => 'Lokasi penjemputan tidak boleh lebih dari 500 karakter.',
            'driver_id.required' => 'Sopir wajib dipilih.',
            'driver_id.exists' => 'Sopir yang dipilih tidak ditemukan dalam sistem kami.',
        ];

        $request->validate($rules, $messages);

        if (!$car->isAvailable() && !$extendOrder && !$existingOrder) {
            return redirect()->route('cars.index')->with('error', 'Mobil ini saat ini tidak tersedia untuk disewa.');
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        if ($extendOrder && $start->lt($extendOrder->end_date)) {
            throw ValidationException::withMessages(['start_date' => 'Perpanjangan dimulai setelah periode pesanan sebelumnya berakhir.']);
        }

        if ($request->service_type === 'dengan_sopir') {
            $driver = Driver::lockForUpdate()->findOrFail($request->driver_id);
            $retainedDriver = ($extendOrder && $extendOrder->driver_id == $driver->id)
                || ($existingOrder && $existingOrder->driver_id == $driver->id);
            $otherAssignments = Order::where('driver_id', $driver->id)
                ->whereIn('status', ['pending', 'active'])
                ->whereNotIn('id', array_filter([$existingOrder?->id, $extendOrder?->id]))
                ->exists();
            if ($otherAssignments || ($driver->status !== 'available' && !($retainedDriver && in_array($driver->status, ['on_duty', 'booked'], true)))) {
                throw ValidationException::withMessages(['driver_id' => 'Sopir yang dipilih sedang tidak tersedia.']);
            }
        }

        // Perhitungan biaya rental berdasarkan tipe durasi sewa
        if ($request->rent_type === 'harian') {
            $totalHours = $start->diffInHours($end);
            $baseDays = (int) floor($totalHours / 24);
            $duration = $baseDays > 0 ? $baseDays : 1;
            
            if ($request->service_type === 'dengan_sopir' && $car->price_with_driver > 0) {
                $carCost = $duration * $car->price_with_driver;
            } else {
                $carCost = $duration * $car->price_per_day;
            }
        } else {
            $duration = max(1, (int) ceil($start->diffInHours($end)));
            $carCost = $duration * ($car->price_per_hour ?? $car->price_per_day / 12);
        }

        // Biaya jasa sopir
        $driverCost = 0;
        $driverId = null;
        if ($request->service_type === 'dengan_sopir') {
            $driverId = $request->driver_id;
            // Tambahkan tarif sopir terpisah jika kolom price_with_driver tidak diatur
            if ($car->price_with_driver <= 0) {
                if ($request->rent_type === 'harian') {
                    $driverCost = $duration * 500000;
                } else {
                    $hours = $start->diffInHours($end);
                    if ($hours == 0) $hours = 1;
                    $driverCost = $hours * 100000;
                }
            }
        }

        $totalPrice = $carCost + $driverCost;
        $downPayment = ceil($totalPrice * 0.3);
        $remainingPayment = $totalPrice - $downPayment;
        $paymentDeadline = now()->addHours(1); // Tetapkan tenggat pembayaran uang muka satu jam sejak pemesanan.

        // Pesanan sumber sudah diperiksa kepemilikan dan statusnya sebelum berkas ditulis.

        // Pengelolaan berkas unggahan identitas penyewa (KTP/SIM/Paspor)
        $identityDocPath = null;
        if ($request->hasFile('identity_doc')) {
            $file = $request->file('identity_doc');
            $fileName = time() . '_' . auth()->id() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('identity_docs', $fileName, 'local');
            $identityDocPath = 'identity_docs/' . $fileName;

            // Hapus berkas lama jika memperbarui pesanan pending
            if ($existingOrder && $existingOrder->identity_doc_path) {
                Storage::disk('local')->delete($existingOrder->identity_doc_path);
            }
        } elseif ($request->extend_from_id) {
            // Salin berkas identitas dari pesanan lama jika ini perpanjangan sewa
            $prevOrder = $extendOrder;
            if ($prevOrder && $prevOrder->identity_doc_path) {
                $identityDocPath = $prevOrder->identity_doc_path;
            }
        } elseif ($existingOrder) {
            // Pertahankan berkas identitas dari pesanan yang sedang diedit
            $identityDocPath = $existingOrder->identity_doc_path;
        }

        $orderData = [
            'car_id' => $car->id,
            'driver_id' => $driverId,
            'extended_from_order_id' => $request->extend_from_id,
            'start_date' => $start,
            'end_date' => $end,
            'car_cost' => $carCost,
            'driver_cost' => $driverCost,
            'total_price' => $totalPrice,
            'down_payment' => $downPayment,
            'remaining_payment' => $remainingPayment,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_deadline' => $paymentDeadline,
            'notes' => $request->notes,
            'service_type' => $request->service_type,
            'rent_type' => $request->rent_type,
            'pickup_location' => $request->pickup_location,
            'identity_doc_path' => $identityDocPath,
            'age' => Carbon::parse($request->birth_date)->age,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'car_condition_id' => Car::find($request->car_id)->latestCondition?->id,
            'car_condition_confirmed' => $request->has('car_condition_confirmed'),
            'car_condition_confirmed_at' => $request->has('car_condition_confirmed') ? now() : null,
            'payment_rejected_reason' => null,
            'payment_proof_dp' => null,
            'payment_proof_rest' => null,
        ];

        if ($existingOrder) {
            // Hapus berkas bukti pembayaran lama jika ada
            if ($existingOrder->payment_proof_dp) {
                Storage::disk('local')->delete($existingOrder->payment_proof_dp);
            }
            if ($existingOrder->payment_proof_rest) {
                Storage::disk('local')->delete($existingOrder->payment_proof_rest);
            }

            $existingOrder->update($orderData);
            $order = $existingOrder;
            $successMsg = 'Penyewaan berhasil diperbarui! Silakan lakukan pembayaran uang muka.';

            if ($request->extend_from_id) {
                $prevOrder = $extendOrder;
                if ($prevOrder) {
                    $prevOrder->status = 'completed_extended';
                    $prevOrder->save();

                    if ($prevOrder->driver_id && $prevOrder->driver_id != $driverId) {
                        $prevDriver = Driver::find($prevOrder->driver_id);
                        if ($prevDriver) {
                            $prevDriver->update(['status' => 'available']);
                        }
                    }
                }
            }
        } else {
            $orderData['user_id'] = auth()->id();
            $order = Order::create($orderData);
            $successMsg = 'Penyewaan berhasil dibuat! Silakan lakukan pembayaran uang muka.';

            if ($request->extend_from_id) {
                $prevOrder = $extendOrder;
                if ($prevOrder) {
                    $prevOrder->status = 'completed_extended';
                    $prevOrder->save();

                    if ($prevOrder->driver_id && $prevOrder->driver_id != $driverId) {
                        $prevDriver = Driver::find($prevOrder->driver_id);
                        if ($prevDriver) {
                            $prevDriver->update(['status' => 'available']);
                        }
                    }
                }
            }
        }

        return redirect()->route('orders.payment', $order->id)->with('success', $successMsg);
    }

    private function bookingContext(Request $request, Car $car): array
    {
        $existingOrder = null;
        if ($request->filled('from_order')) {
            $existingOrder = Order::lockForUpdate()->findOrFail($request->from_order);
            abort_unless($existingOrder->user_id === auth()->id()
                && $existingOrder->car_id === $car->id
                && $existingOrder->status === 'pending'
                && in_array($existingOrder->payment_status, ['unpaid', 'dp_rejected'], true), 403, 'Pesanan tidak dapat diubah.');
            if ($existingOrder->extended_from_order_id) {
                abort_if($request->filled('extend_from_id') && $request->extend_from_id != $existingOrder->extended_from_order_id, 403);
                $request->merge(['extend_from_id' => $existingOrder->extended_from_order_id]);
            } else {
                abort_if($request->filled('extend_from_id'), 403);
            }
        }

        $extendOrder = null;
        if ($request->filled('extend_from_id')) {
            $extendOrder = Order::lockForUpdate()->findOrFail($request->extend_from_id);
            $editingExtension = $existingOrder && $existingOrder->extended_from_order_id === $extendOrder->id;
            abort_unless($extendOrder->user_id === auth()->id()
                && $extendOrder->car_id === $car->id
                && ($extendOrder->status === 'active' || ($editingExtension && $extendOrder->status === 'completed_extended')), 403, 'Pesanan tidak dapat diperpanjang.');
        }

        return [$existingOrder, $extendOrder];
    }

    /**
     * Menampilkan halaman instruksi dan tagihan pembayaran rental (DP atau Pelunasan).
     */
    public function payment(Order $order)
    {
        Order::cancelExpiredOrders();

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('car', 'driver');

        $amountToPay = 0;
        if ($order->payment_status === 'unpaid' || $order->payment_status === 'dp_rejected') {
            $amountToPay = $order->down_payment;
        } elseif ($order->payment_status === 'partially_paid' || $order->payment_status === 'rest_rejected') {
            $amountToPay = $order->remaining_payment;
        }

        return view('frontend.orders.payment', compact('order', 'amountToPay'));
    }

    /**
     * Menampilkan daftar riwayat pesanan rental milik pelanggan yang sedang login.
     */
    public function index()
    {
        Order::cancelExpiredOrders();

        $orders = Order::where('user_id', auth()->id())->with(['car', 'extendedFrom', 'extensions'])->latest()->paginate(10);
        return view('frontend.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail lengkap transaksi pesanan sewa mobil milik penyewa.
     */
    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        $order->load(['car.latestCondition.photos', 'driver', 'carCondition.photos', 'user', 'extendedFrom', 'extensions']);
        return view('frontend.orders.show', compact('order'));
    }

    /**
     * Menangani proses upload bukti transfer pembayaran (DP atau Pelunasan) oleh penyewa.
     */
    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            return response()->json(['error' => 'Anda tidak memiliki izin untuk mengakses pembayaran ini.'], 403);
        }

        Order::cancelExpiredOrders();
        $order->refresh();
        if (!in_array($order->status, ['pending', 'active'], true)
            || ($request->type === 'dp' && $order->payment_deadline && $order->payment_deadline->lte(now()))) {
            return redirect()->route('orders.payment', $order->id)->with('error', 'Pesanan tidak dapat dibayar atau batas waktu pembayaran DP telah berakhir.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'type' => 'required|in:dp,rest',
        ], [
            'payment_proof.required' => 'Bukti transfer wajib diunggah.',
            'payment_proof.image' => 'Bukti transfer harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar bukti transfer harus JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran gambar bukti transfer maksimal 5 MB.',
            'payment_proof.uploaded' => 'Bukti transfer gagal diunggah. Pastikan ukuran gambar maksimal 5 MB, lalu coba lagi.',
            'type.required' => 'Jenis pembayaran wajib dipilih.',
            'type.in' => 'Jenis pembayaran tidak valid. Pilih DP atau pelunasan.',
        ]);

        $allowedStates = $request->type === 'dp' ? ['unpaid', 'dp_rejected'] : ['partially_paid', 'rest_rejected'];
        if (!in_array($order->payment_status, $allowedStates, true)) {
            return redirect()->route('orders.payment', $order->id)->with('error', 'Status pembayaran tidak valid untuk upload ini.');
        }

        $file = $request->file('payment_proof');
        $fileName = time() . '_proof_' . $order->id . '_' . $request->type . '.' . $file->getClientOriginalExtension();
        $file->storeAs('payment_proofs', $fileName, 'local');
        $filePath = 'payment_proofs/' . $fileName;

        if ($request->type === 'dp' && in_array($order->payment_status, ['unpaid', 'dp_rejected'])) {
            $order->payment_proof_dp = $filePath;
            $order->payment_status = 'dp_uploaded';
            $order->payment_rejected_reason = null;
            $order->save();

            return redirect()->route('orders.payment', $order->id)->with('success', 'Bukti transfer DP berhasil diupload! Menunggu verifikasi admin.');

        } elseif ($request->type === 'rest' && in_array($order->payment_status, ['partially_paid', 'rest_rejected'])) {
            $order->payment_proof_rest = $filePath;
            $order->payment_status = 'rest_uploaded';
            $order->payment_rejected_reason = null;
            $order->save();

            return redirect()->route('orders.payment', $order->id)->with('success', 'Bukti transfer pelunasan berhasil diupload! Menunggu verifikasi admin.');
        }

        return redirect()->route('orders.payment', $order->id)->with('error', 'Status pembayaran tidak valid untuk upload ini.');
    }

    /**
     * Membatalkan pesanan rental secara mandiri oleh penyewa dan melepaskan jadwal mobil/sopir.
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if (in_array($order->status, ['completed', 'completed_extended', 'cancelled'])) {
            return redirect()->route('orders.index')->with('error', 'Penyewaan yang telah selesai atau dibatalkan tidak dapat dibatalkan lagi.');
        }

        $previousStatus = $order->status;
        $order->status = 'cancelled';
        $order->cancelled_by = 'user';
        $order->save();

        // Pulihkan pesanan induk ke active jika yang dibatalkan adalah perpanjangan sewa
        if ($order->extended_from_order_id) {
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

        // Sinkronisasi status ketersediaan armada mobil
        $car = $order->car;
        if ($car) {
            $otherActiveOrders = Order::where('car_id', $car->id)
                ->where('id', '!=', $order->id)
                ->whereIn('status', ['pending', 'active'])
                ->exists();

            if (!$otherActiveOrders) {
                $car->update(['status' => 'available']);
            }
        }

        // Sinkronisasi status ketersediaan sopir
        $driver = $order->driver;
        if ($driver) {
            $otherActiveDriverOrders = Order::where('driver_id', $driver->id)
                ->where('id', '!=', $order->id)
                ->whereIn('status', ['pending', 'active'])
                ->exists();

            if (!$otherActiveDriverOrders) {
                $driver->update(['status' => 'available']);
            }
        }

        // Kirim email notifikasi pembatalan ke penyewa
        if ($order->user && $order->user->email) {
            try {
                Mail::to($order->user->email)->send(new OrderStatusMail($order, $previousStatus, 'user'));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email pembatalan penyewa: ' . $e->getMessage());
            }
        }

        // Cek apakah penyewa sudah membayar DP/lunas saat melakukan pembatalan
        $hasPaid = in_array($order->payment_status, ['dp_uploaded', 'partially_paid', 'rest_uploaded', 'paid']);
        if ($hasPaid) {
            return redirect()->route('orders.index')->with('warning', 'Penyewaan berhasil dibatalkan oleh penyewa. Karena Anda sudah melakukan pembayaran DP, mohon hubungi admin untuk proses pengembalian dana (refund) sesuai kebijakan yang ada pada halaman syarat & ketentuan.');
        }

        return redirect()->route('orders.index')->with('success', 'Penyewaan berhasil dibatalkan.');
    }
}
