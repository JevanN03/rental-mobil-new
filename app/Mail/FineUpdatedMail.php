<?php

namespace App\Mail;

use App\Models\Fine;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email untuk notifikasi pembaruan status pembayaran tagihan denda ke penyewa.
 */
class FineUpdatedMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public Fine $fine,
        public string $previousStatus,
    ) {}

    public function envelope(): Envelope
    {
        $orderId = str_pad($this->fine->order_id, 4, '0', STR_PAD_LEFT);
        return new Envelope(
            subject: "Status Denda Diperbarui — Penyewaan #ORD-{$orderId} — Bali Sentosa Rent Car",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.fine-updated',
        );
    }
}
