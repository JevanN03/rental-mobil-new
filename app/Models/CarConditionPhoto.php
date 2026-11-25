<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model CarConditionPhoto merepresentasikan item foto dokumentasi pada inspeksi kondisi mobil.
 * Simpan lokasi berkas dan kategori foto untuk setiap inspeksi.
 */
class CarConditionPhoto extends Model
{
    protected $fillable = [
        'car_condition_id',
        'category',
        'photo_path',
        'caption',
    ];

    /**
     * Relasi ke sesi inspeksi kondisi fisik mobil pemilik foto.
     */
    public function carCondition()
    {
        return $this->belongsTo(CarCondition::class);
    }
}
