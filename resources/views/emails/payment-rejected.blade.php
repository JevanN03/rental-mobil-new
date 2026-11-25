@extends('emails.layout')

@section('title', 'Pembayaran Ditolak')

@php
    $orderId = str_pad($order->id, 4, '0', STR_PAD_LEFT);
    $isDP = $paymentType === 'dp';
    $label = $isDP ? 'Uang Muka (DP)' : 'Pelunasan';
    $amount = $isDP ? $order->down_payment : $order->remaining_payment;
    $recipientName = $order->user->name ?? 'Pelanggan';
@endphp

@section('badge')
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
        <tr>
            <td style="background-color: #fee2e2; color: #dc2626; padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                ❌ Pembayaran Ditolak
            </td>
        </tr>
    </table>
@endsection

@section('content')
    <p style="margin: 0 0 12px; color: #374151; font-size: 14px; line-height: 1.6;">
        Mohon maaf, bukti pembayaran <strong>{{ $label }}</strong> Anda untuk penyewaan <strong>#ORD-{{ $orderId }}</strong> tidak dapat diverifikasi oleh admin.
    </p>

    {{-- Alasan penolakan --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; margin-bottom: 16px;">
        <tr>
            <td style="padding: 16px 20px;">
                <p style="margin: 0 0 6px; color: #991b1b; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                    ⚠️ Alasan Penolakan
                </p>
                <p style="margin: 0; color: #dc2626; font-size: 14px; font-weight: 500; line-height: 1.5;">
                    {{ $reason }}
                </p>
            </td>
        </tr>
    </table>

    {{-- Langkah selanjutnya untuk penyewa --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px;">
        <tr>
            <td style="padding: 16px 20px;">
                <p style="margin: 0 0 8px; color: #1e40af; font-size: 13px; font-weight: 600;">
                    📝 Langkah Selanjutnya:
                </p>
                <ol style="margin: 0; padding-left: 20px; color: #1e3a8a; font-size: 13px; line-height: 1.8;">
                    <li>Pastikan foto bukti transfer jelas dan terbaca</li>
                    <li>Pastikan nominal transfer sesuai: <strong>Rp {{ number_format($amount, 0, ',', '.') }}</strong></li>
                    <li>Upload ulang bukti transfer melalui halaman pembayaran</li>
                </ol>
            </td>
        </tr>
    </table>
@endsection

@section('extra')
    {{-- Informasi rekening tujuan --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
        <tr>
            <td style="padding: 16px 20px;">
                <p style="margin: 0 0 10px; color: #475569; font-size: 13px; font-weight: 600;">
                    🏦 Informasi Rekening Transfer:
                </p>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding: 4px 0; color: #6b7280; font-size: 13px; width: 35%;">Bank</td>
                        <td style="padding: 4px 0; color: #1f2937; font-size: 13px; font-weight: 600;">BRI</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; color: #6b7280; font-size: 13px;">No. Rekening</td>
                        <td style="padding: 4px 0; color: #1f2937; font-size: 13px; font-weight: 600;">4640 0100 0590 538</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; color: #6b7280; font-size: 13px;">Atas Nama</td>
                        <td style="padding: 4px 0; color: #1f2937; font-size: 13px; font-weight: 600;">I Ketut Kresna Andiana</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; color: #6b7280; font-size: 13px;">Jumlah Transfer</td>
                        <td style="padding: 4px 0; color: #dc2626; font-size: 14px; font-weight: 700;">Rp {{ number_format($amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection

@section('cta')
    <p style="margin: 0; color: #374151; font-size: 13px; line-height: 1.6; text-align: center;">
        Silakan kunjungi website <strong>Bali Sentosa Rent Car</strong> dan buka halaman <strong>Penyewaan Saya</strong> untuk mengupload ulang bukti transfer Anda.
    </p>
@endsection
