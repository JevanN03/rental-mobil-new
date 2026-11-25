<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Driver merepresentasikan data tenaga sopir / pengemudi rental.
 * Menyimpan profil sopir, kontak, dokumen SIM & KTP, serta status ketersediaan tugas (available / on_duty).
 */
class Driver extends Model
{
    protected $fillable = [
        'name', 'phone', 'address', 'status', 'image_path', 'sim_path', 'ktp_path',
    ];

    /**
     * Relasi satu ke banyak ke riwayat penugasan pesanan sewa mobil.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
