<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Fine merepresentasikan catatan tagihan denda keterlambatan atau kerusakan armada rental.
 * Menyimpan jenis denda, durasi overtime, nominal tagihan, berkas bukti denda & bukti transfer pelunasan.
 */
class Fine extends Model
{
    protected $fillable = [
        'order_id',
        'type',
        'delay_hours',
        'amount',
        'description',
        'proof_image',
        'payment_proof',
        'payment_rejected_reason',
        'status',
    ];

    /**
     * Relasi ke transaksi pesanan rental terkait tagihan denda.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Nama jenis denda yang ditampilkan kepada pengguna.
     */
    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'keterlambatan' => 'Keterlambatan (Overtime)',
            'kerusakan' => 'Kerusakan Kendaraan',
            'kebersihan' => 'Kebersihan',
            'kelengkapan' => 'Kelengkapan Mobil',
            default => ucfirst($this->type ?? 'Denda'),
        };
    }

    /**
     * Nama status pembayaran yang ditampilkan kepada pengguna.
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'paid' => 'Lunas',
            'payment_uploaded' => 'Menunggu Verifikasi',
            'payment_rejected' => 'Bukti Ditolak',
            default => 'Belum Dibayar',
        };
    }

    /**
     * Alamat foto bukti denda pada penyimpanan publik.
     */
    public function getProofImageUrlAttribute()
    {
        if ($this->proof_image) {
            return asset('storage/' . $this->proof_image);
        }
        return null;
    }
}
