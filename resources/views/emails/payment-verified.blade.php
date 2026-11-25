@extends('emails.layout')

@section('title', 'Pembayaran Diverifikasi')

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
            <td style="background-color: #d1fae5; color: #059669; padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                ✅ Pembayaran Diverifikasi
            </td>
        </tr>
    </table>
@endsection

@section('content')
    <p style="margin: 0 0 12px; color: #374151; font-size: 14px; line-height: 1.6;">
        Pembayaran <strong>{{ $label }}</strong> Anda untuk penyewaan <strong>#ORD-{{ $orderId }}</strong> telah berhasil diverifikasi oleh admin.
    </p>

    {{-- Ringkasan pembayaran --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; margin-bottom: 16px;">
        <tr>
            <td style="padding: 16px 20px; text-align: center;">
                <p style="margin: 0 0 4px; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah Diverifikasi</p>
                <p style="margin: 0; color: #059669; font-size: 24px; font-weight: 700;">Rp {{ number_format($amount, 0, ',', '.') }}</p>
            </td>
        </tr>
    </table>

    @if($isDP)
        <p style="margin: 0 0 8px; color: #374151; font-size: 13px; line-height: 1.5;">
            🎉 Penyewaan Anda sekarang <strong>aktif</strong>! Mobil akan disiapkan sesuai jadwal.
        </p>
        
        @if($order->remaining_payment > 0)
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px;">
                <tr>
                    <td style="padding: 14px 20px;">
                        <p style="margin: 0 0 4px; color: #92400e; font-size: 13px; font-weight: 600;">
                            💰 Sisa Pembayaran
                        </p>
                        <p style="margin: 0; color: #b45309; font-size: 18px; font-weight: 700;">
                            Rp {{ number_format($order->remaining_payment, 0, ',', '.') }}
                        </p>
                        <p style="margin: 6px 0 0; color: #92400e; font-size: 12px;">
                            Silakan lakukan pelunasan sebelum masa sewa berakhir. Anda juga bisa membayar tunai saat pengambilan unit mobil.
                        </p>
                    </td>
                </tr>
            </table>
        @endif
    @else
        <p style="margin: 0; color: #059669; font-size: 14px; line-height: 1.5; background-color: #ecfdf5; padding: 12px 16px; border-radius: 6px;">
            🎉 <strong>Pembayaran Anda sudah lunas!</strong> Terima kasih atas kepercayaan Anda menggunakan Bali Sentosa Rent Car.
        </p>
    @endif
@endsection

@section('order-details')
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px; width: 45%;">ID Penyewaan</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; font-weight: 600; text-align: right;">#ORD-{{ $orderId }}</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Mobil</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; font-weight: 600; text-align: right;">{{ $order->car->name ?? '-' }}</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Total Harga</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">DP (30%)</td>
            <td style="padding: 6px 0; color: {{ $isDP ? '#059669' : '#1f2937' }}; font-size: 13px; font-weight: {{ $isDP ? '700' : '400' }}; text-align: right;">
                Rp {{ number_format($order->down_payment, 0, ',', '.') }} {{ $isDP ? '✓' : '' }}
            </td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Sisa (70%)</td>
            <td style="padding: 6px 0; color: {{ !$isDP ? '#059669' : '#d97706' }}; font-size: 13px; font-weight: {{ !$isDP ? '700' : '400' }}; text-align: right;">
                Rp {{ number_format($order->remaining_payment, 0, ',', '.') }} {{ !$isDP ? '✓' : '' }}
            </td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Status Pembayaran</td>
            <td style="padding: 6px 0; color: #059669; font-size: 13px; font-weight: 600; text-align: right;">
                {{ $isDP ? 'DP Lunas' : 'Lunas Penuh' }}
            </td>
        </tr>
    </table>
@endsection

@section('cta')
    <p style="margin: 0; color: #374151; font-size: 13px; line-height: 1.6; text-align: center;">
        Untuk melihat detail penyewaan Anda, silakan kunjungi website <strong>Bali Sentosa Rent Car</strong> dan cek pada halaman <strong>Penyewaan Saya</strong>.
    </p>
@endsection
