<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model CarCondition merepresentasikan sesi inspeksi/pemeriksaan kondisi fisik armada mobil.
 * Foto inspeksi dikelompokkan menurut eksterior, interior, ban, dan mesin.
 */
class CarCondition extends Model
{
    protected $fillable = [
        'car_id',
    ];

    /**
     * Relasi ke unit mobil yang diinspeksi.
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Relasi satu ke banyak ke galeri foto inspeksi kondisi mobil.
     */
    public function photos()
    {
        return $this->hasMany(CarConditionPhoto::class);
    }

    /**
     * Ambil foto inspeksi untuk satu kategori kondisi mobil.
     */
    public function photosByCategory(string $category)
    {
        return $this->photos->where('category', $category);
    }

    /**
     * Relasi satu ke banyak ke pesanan yang menyetujui kondisi fisik ini saat pemesanan.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Tentukan label status kondisi untuk ditampilkan.
     */
    public static function conditionLabel(string $value): string
    {
        return match ($value) {
            'baik' => 'Baik',
            'ada_catatan' => 'Ada Catatan',
            default => ucfirst(str_replace('_', ' ', $value)),
        };
    }

    /**
     * Tentukan kelas CSS Bootstrap sesuai status kondisi.
     */
    public static function conditionBadge(string $value): string
    {
        return match ($value) {
            'baik' => 'bg-success',
            'ada_catatan' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }
}
