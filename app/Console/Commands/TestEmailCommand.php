<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

class TestEmailCommand extends Command
{
    protected $signature = 'mail:test {--to= : Email tujuan (default: sender email)}';
    protected $description = 'Test pengiriman email via SMTP Gmail';

    public function handle()
    {
        $to = $this->option('to') ?: config('mail.from.address');

        $this->info('=== Test Koneksi SMTP Gmail ===');
        $this->newLine();
        $this->table(['Config', 'Value'], [
            ['Mailer', config('mail.default')],
            ['Host', config('mail.mailers.smtp.host')],
            ['Port', config('mail.mailers.smtp.port')],
            ['Username', config('mail.mailers.smtp.username')],
            ['From', config('mail.from.address')],
            ['From Name', config('mail.from.name')],
        ]);

        $this->newLine();
        $this->info("Mengirim email test ke: {$to}...");

        try {
            Mail::raw(
                "Ini adalah email test dari sistem Bali Sentosa Rent Car.\n\nJika Anda menerima email ini, berarti konfigurasi SMTP berhasil!\n\nWaktu: " . now()->timezone('Asia/Makassar')->format('d M Y H:i:s') . " WITA",
                function (Message $message) use ($to) {
                    $message->to($to)
                            ->subject('Test Email - Bali Sentosa Rent Car');
                }
            );

            $this->newLine();
            $this->info('EMAIL BERHASIL DIKIRIM!');
            $this->info("Silakan cek inbox: {$to}");
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->newLine();
            $this->error('GAGAL MENGIRIM EMAIL!');
            $this->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}
