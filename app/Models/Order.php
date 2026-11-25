<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Order merepresentasikan entitas inti transaksi penyewaan mobil.
 * Menyimpan seluruh data sewa mulai dari periode rental, skema pembayaran (DP & Pelunasan),
 * kaitan unit mobil, pengemudi, denda, status sewa, hingga sinkronisasi pembatalan otomatis.
 */
class Order extends Model
{
    protected $fillable = [
        'user_id', 'car_id', 'driver_id', 'extended_from_order_id',
        'start_date', 'end_date',
        'total_price', 'down_payment', 'remaining_payment',
        'car_cost', 'driver_cost',
        'status', 'payment_status', 'cancelled_by',
        'notes', 'service_type', 'rent_type',
        'pickup_location', 'identity_doc_path',
        'age', 'address', 'birth_date',
        'car_condition_id',
        'car_condition_confirmed',
        'car_condition_confirmed_at',
        'payment_proof_dp',
        'payment_proof_rest',
        'payment_rejected_reason',
        'payment_deadline',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'car_condition_confirmed_at' => 'datetime',
        'car_condition_confirmed' => 'boolean',
        'payment_deadline' => 'datetime',
        'birth_date' => 'date',
    ];

    /**
     * Relasi ke data pelanggan / pengguna yang melakukan penyewaan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke unit armada mobil yang disewa.
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Relasi ke data sopir yang ditugaskan (jika layanan Dengan Sopir).
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Relasi ke pesanan induk (jika pesanan ini adalah perpanjangan durasi).
     */
    public function extendedFrom()
    {
        return $this->belongsTo(Order::class, 'extended_from_order_id');
    }

    /**
     * Relasi satu ke banyak ke daftar perpanjangan pesanan yang terhubung.
     */
    public function extensions()
    {
        return $this->hasMany(Order::class, 'extended_from_order_id');
    }

    /**
     * Relasi satu ke banyak ke seluruh catatan denda yang dikenakan pada pesanan ini.
     */
    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    /**
     * Relasi ke catatan inspeksi kondisi fisik mobil yang disetujui penyewa.
     */
    public function carCondition()
    {
        return $this->belongsTo(CarCondition::class);
    }

    /**
     * Membatalkan penyewaan otomatis jika penyewa belum membayar DP dalam batas waktu 1 jam.
     * Pemeriksaan berjalan melalui perintah Artisan dan saat halaman penyewaan dibuka.
     */
    public static function cancelExpiredOrders(): void
    {
        // 1. Cari penyewaan status pending, belum bayar DP (unpaid), dan batas waktu (payment_deadline) sudah terlewati
        $expiredOrders = self::where('status', 'pending')
            ->where('payment_status', 'unpaid')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<=', now())
            ->get();

        foreach ($expiredOrders as $order) {
            $previousStatus = $order->status;

            // 2. Ubah status penyewaan menjadi dibatalkan oleh sistem
            $order->update([
                'status' => 'cancelled',
                'cancelled_by' => 'system',
            ]);

            // 2b. Pulihkan pesanan induk ke active jika yang dibatalkan adalah perpanjangan sewa
            if ($order->extended_from_order_id) {
                $parentOrder = self::find($order->extended_from_order_id);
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

            // 3. Bebaskan status mobil (ubah ke available) jika tidak ada penyewaan aktif/pending lainnya
            if ($order->car) {
                $otherActiveOrders = self::where('car_id', $order->car->id)
                    ->where('id', '!=', $order->id)
                    ->whereIn('status', ['pending', 'active'])
                    ->exists();

                if (!$otherActiveOrders) {
                    $order->car->update(['status' => 'available']);
                }
            }

            // 4. Bebaskan status sopir (jika penyewaan menggunakan sopir)
            if ($order->driver) {
                $otherActiveDriverOrders = self::where('driver_id', $order->driver->id)
                    ->where('id', '!=', $order->id)
                    ->whereIn('status', ['pending', 'active'])
                    ->exists();

                if (!$otherActiveDriverOrders) {
                    $order->driver->update(['status' => 'available']);
                }
            }

            // 5. Kirim notifikasi email pembatalan ke penyewa
            if ($order->user && $order->user->email) {
                try {
                    \Illuminate\Support\Facades\Mail::to($order->user->email)
                        ->send(new \App\Mail\OrderStatusMail($order, $previousStatus, 'system'));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal mengirim email pembatalan otomatis: ' . $e->getMessage());
                }
            }
        }
    }
}
