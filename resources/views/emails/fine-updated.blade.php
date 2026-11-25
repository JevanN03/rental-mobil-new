@extends('emails.layout')

@section('title', 'Status Denda Diperbarui')
@section('details-title', '📋 Detail Denda')

@php
    $orderId = str_pad($fine->order_id, 4, '0', STR_PAD_LEFT);
    $recipientName = $fine->order->user->name ?? 'Pelanggan';
    $isPaid = $fine->status === 'paid';
    $statusLabel = match($fine->status) {
        'paid' => 'Sudah Dibayar',
        'payment_uploaded' => 'Menunggu Verifikasi',
        'payment_rejected' => 'Bukti Ditolak',
        default => 'Belum Dibayar',
    };
@endphp

@section('badge')
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
        <tr>
            <td style="background-color: {{ $isPaid ? '#d1fae5' : '#fef3c7' }}; color: {{ $isPaid ? '#059669' : '#d97706' }}; padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                @if($isPaid) ✅ Denda {{ $fine->type_label }} Lunas @else 📝 Denda {{ $fine->type_label }} Diperbarui @endif
            </td>
        </tr>
    </table>
@endsection

@section('content')
    <p style="margin: 0 0 16px; color: #374151; font-size: 14px; line-height: 1.6;">
        Data denda {{ $fine->type_label }} pada penyewaan <strong>#ORD-{{ $orderId }}</strong> telah diperbarui oleh admin. Silakan mengecek di website kami untuk melihat rincian terbaru denda.
    </p>

    @if($isPaid)
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; margin-bottom: 16px;">
            <tr>
                <td style="padding: 16px 20px; text-align: center;">
                    <p style="margin: 0 0 4px; color: #059669; font-size: 16px; font-weight: 700;">🎉 Pembayaran Denda Diterima!</p>
                    <p style="margin: 0; color: #6b7280; font-size: 13px;">Denda sebesar <strong style="color: #059669;">Rp {{ number_format($fine->amount, 0, ',', '.') }}</strong> sudah lunas.</p>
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
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Jenis Denda</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; font-weight: 600; text-align: right;">{{ $fine->type_label }}</td>
        </tr>
        @if($fine->type === 'keterlambatan' && $fine->delay_hours)
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Keterlambatan</td>
            <td style="padding: 6px 0; color: #d97706; font-size: 13px; font-weight: 600; text-align: right;">{{ $fine->delay_hours }} jam</td>
        </tr>
        @endif
        @if($fine->description)
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Catatan Denda</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">{{ $fine->description }}</td>
        </tr>
        @endif
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Jumlah Denda</td>
            <td style="padding: 6px 0; color: #1e3a5f; font-size: 14px; font-weight: 700; text-align: right;">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Status Pembayaran</td>
            <td style="padding: 6px 0; color: {{ $isPaid ? '#059669' : '#dc2626' }}; font-size: 13px; font-weight: 600; text-align: right;">
                {{ $statusLabel }}
            </td>
        </tr>
    </table>
@endsection

@section('cta')
    <p style="margin: 0; color: #374151; font-size: 13px; line-height: 1.6; text-align: center;">
        Untuk melihat rincian denda terbaru, silakan kunjungi website <strong>Bali Sentosa Rent Car</strong> dan cek pada halaman <strong>Denda Penyewaan</strong>.
    </p>
@endsection
