<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class CancelExpiredOrdersCommand extends Command
{
    /**
     * Nama perintah artisan yang dapat dijalankan melalui terminal:
     * php artisan orders:cancel-expired
     */
    protected $signature = 'orders:cancel-expired';

    /**
     * Deskripsi perintah untuk membatalkan penyewaan yang DP-nya belum dibayar dalam 1 jam.
     */
    protected $description = 'Membatalkan penyewaan secara otomatis jika pembayaran DP tidak dilakukan dalam waktu 1 jam.';

    /**
     * Jalankan logika pembatalan penyewaan yang kedaluwarsa.
     */
    public function handle()
    {
        Order::cancelExpiredOrders();
        $this->info('Pemeriksaan penyewaan kedaluwarsa selesai diproses.');
    }
}
