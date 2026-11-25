<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Menyimpan ulasan dan penilaian bintang dari penyewa.
 * Status aktif (is_active) menentukan apakah testimoni ditampilkan pada halaman beranda utama.
 */
class Testimonial extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'rating',
        'content',
        'is_active',
    ];

    /**
     * Relasi ke pengguna (penyewa) yang menulis ulasan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
