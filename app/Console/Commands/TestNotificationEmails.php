<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;
use App\Models\Fine;
use App\Mail\OrderStatusMail;
use App\Mail\PaymentVerifiedMail;
use App\Mail\PaymentRejectedMail;
use App\Mail\FineCreatedMail;
use App\Mail\FineUpdatedMail;

class TestNotificationEmails extends Command
{
    protected $signature = 'mail:test-notifications {--order= : ID pesanan untuk test} {--to= : Email tujuan}';
    protected $description = 'Test semua template email notifikasi dengan data pesanan';

    public function handle()
    {
        $this->info('=== Test Email Notifikasi ===');
        $this->newLine();

        $orderId = $this->option('order');
        $order = $orderId
            ? Order::with(['user', 'car', 'driver'])->find($orderId)
            : Order::with(['user', 'car', 'driver'])->latest()->first();

        if (!$order) {
            $this->error('Pesanan tidak ditemukan.');
            return Command::FAILURE;
        }

        $to = $this->option('to') ?: $order->user->email;

        $this->info("Pesanan: #ORD-" . str_pad($order->id, 4, '0', STR_PAD_LEFT));
        $this->info("Penyewa: " . ($order->user->name ?? 'N/A') . " ({$order->user->email})");
        $this->info("Mobil: " . ($order->car->name ?? 'N/A'));
        $this->info("Kirim ke: {$to}");
        $this->newLine();

        $sent = 0;

        // Notifikasi status penyewaan
        $this->info('[1/5] Mengirim OrderStatusMail...');
        try {
            Mail::to($to)->send(new OrderStatusMail($order, 'pending'));
            $this->info('      ✓ Berhasil!');
            $sent++;
        } catch (\Exception $e) {
            $this->error('      ✗ Gagal: ' . $e->getMessage());
        }

        // Notifikasi verifikasi uang muka
        $this->info('[2/5] Mengirim PaymentVerifiedMail (DP)...');
        try {
            Mail::to($to)->send(new PaymentVerifiedMail($order, 'dp'));
            $this->info('      ✓ Berhasil!');
            $sent++;
        } catch (\Exception $e) {
            $this->error('      ✗ Gagal: ' . $e->getMessage());
        }

        // Notifikasi penolakan bukti pembayaran
        $this->info('[3/5] Mengirim PaymentRejectedMail...');
        try {
            Mail::to($to)->send(new PaymentRejectedMail($order, 'dp', 'Foto bukti transfer tidak jelas/buram. Mohon upload ulang dengan foto yang lebih jelas.'));
            $this->info('      ✓ Berhasil!');
            $sent++;
        } catch (\Exception $e) {
            $this->error('      ✗ Gagal: ' . $e->getMessage());
        }

        // Notifikasi denda baru
        $fine = Fine::with(['order.user', 'order.car'])->where('order_id', $order->id)->first();
        if (!$fine) {
            $fine = Fine::with(['order.user', 'order.car'])->latest()->first();
        }

        if ($fine) {
            $this->info('[4/5] Mengirim FineCreatedMail...');
            try {
                Mail::to($to)->send(new FineCreatedMail($fine));
                $this->info('      ✓ Berhasil!');
                $sent++;
            } catch (\Exception $e) {
                $this->error('      ✗ Gagal: ' . $e->getMessage());
            }

            $this->info('[5/5] Mengirim FineUpdatedMail...');
            try {
                Mail::to($to)->send(new FineUpdatedMail($fine, 'unpaid'));
                $this->info('      ✓ Berhasil!');
                $sent++;
            } catch (\Exception $e) {
                $this->error('      ✗ Gagal: ' . $e->getMessage());
            }
        } else {
            $this->warn('[4/5] Skip FineCreatedMail - tidak ada data denda');
            $this->warn('[5/5] Skip FineUpdatedMail - tidak ada data denda');
        }

        $this->newLine();
        $total = $fine ? 5 : 3;
        $this->info("Hasil: {$sent}/{$total} email berhasil dikirim ke {$to}");

        return Command::SUCCESS;
    }
}
