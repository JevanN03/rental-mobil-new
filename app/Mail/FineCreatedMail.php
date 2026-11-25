<?php

namespace App\Mail;

use App\Models\Fine;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email untuk notifikasi pembuatan tagihan denda baru kepada penyewa.
 */
class FineCreatedMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public Fine $fine,
    ) {}

    public function envelope(): Envelope
    {
        $orderId = str_pad($this->fine->order_id, 4, '0', STR_PAD_LEFT);
        return new Envelope(
            subject: "Denda Baru pada Penyewaan #ORD-{$orderId} — Bali Sentosa Rent Car",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.fine-created',
        );
    }
}
