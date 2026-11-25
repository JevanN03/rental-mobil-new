<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Car merepresentasikan entitas unit armada mobil rental.
 * Menyimpan spesifikasi teknis kendaraan, nomor plat, tarif sewa harian/jam/dengan sopir,
 * serta status operasional unit (available, rented, maintenance).
 */
class Car extends Model
{
    protected $fillable = [
        'name',
        'plate_number',
        'brand',
        'year',
        'type',
        'color',
        'transmission',
        'fuel_type',
        'capacity',
        'price_per_day',
        'price_per_hour',
        'price_with_driver',
        'status',
        'image_path',
    ];

    /**
     * Relasi satu ke banyak ke riwayat kondisi fisik mobil (inspeksi).
     */
    public function carConditions()
    {
        return $this->hasMany(CarCondition::class);
    }

    /**
     * Relasi ke catatan inspeksi kondisi fisik mobil yang paling terkini.
     */
    public function latestCondition()
    {
        return $this->hasOne(CarCondition::class)->latestOfMany();
    }

    /**
     * Relasi satu ke banyak ke semua pesanan rental mobil ini.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Memeriksa ketersediaan mobil secara saat ini berdasarkan status unit dan pesanan aktif.
     */
    public function isAvailable()
    {
        // Mobil tidak dapat disewa jika sedang berstatus perbaikan (maintenance) atau non-aktif
        if (!in_array($this->status, ['available', 'rented'])) {
            return false;
        }

        // Cek ketersediaan berdasarkan ada/tidaknya pesanan pending atau aktif
        $hasActiveOrders = $this->orders()->whereIn('status', ['pending', 'active'])->exists();

        // Sinkronisasi status unit secara otomatis
        if (!$hasActiveOrders && $this->status === 'rented') {
            $this->update(['status' => 'available']);
        } elseif ($hasActiveOrders && $this->status === 'available') {
            $this->update(['status' => 'rented']);
        }

        return !$hasActiveOrders;
    }
}
