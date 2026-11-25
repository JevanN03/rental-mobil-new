@extends('emails.layout')

@section('title', 'Denda Baru')
@section('details-title', '📋 Detail Denda')

@php
    $orderId = str_pad($fine->order_id, 4, '0', STR_PAD_LEFT);
    $recipientName = $fine->order->user->name ?? 'Pelanggan';
@endphp

@section('badge')
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
        <tr>
            <td style="background-color: #fef3c7; color: #d97706; padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                ⚠️ Denda {{ $fine->type_label }}
            </td>
        </tr>
    </table>
@endsection

@section('content')
    <p style="margin: 0 0 12px; color: #374151; font-size: 14px; line-height: 1.6;">
        Kami informasikan bahwa terdapat <strong>denda {{ strtolower($fine->type_label) }}</strong> pada penyewaan Anda <strong>#ORD-{{ $orderId }}</strong>.
    </p>

    {{-- Nominal denda --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; margin-bottom: 16px;">
        <tr>
            <td style="padding: 16px 20px; text-align: center;">
                <p style="margin: 0 0 4px; color: #92400e; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah Denda</p>
                <p style="margin: 0; color: #d97706; font-size: 24px; font-weight: 700;">Rp {{ number_format($fine->amount, 0, ',', '.') }}</p>
            </td>
        </tr>
    </table>

    {{-- Rincian denda --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 8px;">
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Jenis Denda:</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; font-weight: 600; text-align: right;">{{ $fine->type_label }}</td>
        </tr>
        @if($fine->type === 'keterlambatan' && $fine->delay_hours)
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Keterlambatan:</td>
            <td style="padding: 6px 0; color: #d97706; font-size: 13px; font-weight: 600; text-align: right;">{{ $fine->delay_hours }} jam</td>
        </tr>
        @endif
        @if($fine->description)
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Deskripsi Denda:</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">{{ $fine->description }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Status Pembayaran:</td>
            <td style="padding: 6px 0; color: {{ $fine->status === 'paid' ? '#059669' : '#dc2626' }}; font-size: 13px; font-weight: 600; text-align: right;">
                {{ $fine->status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }}
            </td>
        </tr>
    </table>

    @if($fine->status === 'unpaid')
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; margin-top: 12px;">
            <tr>
                <td style="padding: 14px 20px;">
                    <p style="margin: 0; color: #991b1b; font-size: 13px; line-height: 1.5;">
                        ⏰ <strong>Mohon segera mengecek di website kami</strong> untuk melihat rincian lengkap denda serta menyelesaikan pembayaran denda Anda. Silakan hubungi kami jika memerlukan bantuan.
                    </p>
                </td>
            </tr>
        </table>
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
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; font-weight: 600; text-align: right;">{{ $fine->order->car->name ?? '-' }}</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Penyewa</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">{{ $fine->order->user->name ?? '-' }}</td>
        </tr>
    </table>
@endsection

@section('extra')
    {{-- Rekening tujuan pembayaran denda --}}
    @if($fine->status === 'unpaid')
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
        <tr>
            <td style="padding: 16px 20px;">
                <p style="margin: 0 0 10px; color: #475569; font-size: 13px; font-weight: 600;">
                    🏦 Informasi Rekening Pembayaran Denda:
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
                        <td style="padding: 4px 0; color: #d97706; font-size: 14px; font-weight: 700;">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    @endif
@endsection

@section('cta')
    <p style="margin: 0; color: #374151; font-size: 13px; line-height: 1.6; text-align: center;">
        Untuk melihat rincian denda dan penyewaan Anda, silakan kunjungi website <strong>Bali Sentosa Rent Car</strong> dan cek pada halaman <strong>Penyewaan Saya</strong>.
    </p>
@endsection
