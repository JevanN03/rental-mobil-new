<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email untuk notifikasi persetujuan/verifikasi bukti transfer pembayaran (DP atau Pelunasan) kepada penyewa.
 */
class PaymentVerifiedMail extends Mailable
{
    use SerializesModels;

    /**
     * @param Order  $order
     * @param string $paymentType 'dp' or 'rest'
     */
    public function __construct(
        public Order $order,
        public string $paymentType,
    ) {}

    public function envelope(): Envelope
    {
        $orderId = str_pad($this->order->id, 4, '0', STR_PAD_LEFT);
        $label = $this->paymentType === 'dp' ? 'DP' : 'Pelunasan';
        return new Envelope(
            subject: "Pembayaran {$label} Diverifikasi — Penyewaan #ORD-{$orderId} — Bali Sentosa Rent Car",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-verified',
        );
    }
}
