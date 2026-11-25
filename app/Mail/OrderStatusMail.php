<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email untuk notifikasi perubahan status pesanan rental (aktif, selesai, dibatalkan) ke penyewa.
 */
class OrderStatusMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public Order $order,
        public string $previousStatus,
        public string $cancelledBy = 'admin',
    ) {}

    public function envelope(): Envelope
    {
        $orderId = str_pad($this->order->id, 4, '0', STR_PAD_LEFT);
        $subject = "Status Penyewaan #ORD-{$orderId} Diperbarui — Bali Sentosa Rent Car";
        if ($this->order->status === 'cancelled') {
            if ($this->cancelledBy === 'user') {
                $subject = "Konfirmasi Pembatalan Penyewaan #ORD-{$orderId} — Bali Sentosa Rent Car";
            } else {
                $subject = "Pemberitahuan Pembatalan Penyewaan #ORD-{$orderId} — Bali Sentosa Rent Car";
            }
        }
        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status',
            with: [
                'cancelledBy' => $this->cancelledBy,
            ],
        );
    }
}
