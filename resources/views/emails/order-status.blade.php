@extends('emails.layout')

@php
    $currentStatus = $order->status;
    $orderId = str_pad($order->id, 4, '0', STR_PAD_LEFT);
    
    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'active' => 'Aktif',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    
    $statusColors = [
        'pending' => '#d97706',
        'active' => '#2563eb',
        'completed' => '#059669',
        'cancelled' => '#dc2626',
    ];
    
    $statusBgColors = [
        'pending' => '#fef3c7',
        'active' => '#dbeafe',
        'completed' => '#d1fae5',
        'cancelled' => '#fee2e2',
    ];
    
    $statusLabel = $statusLabels[$currentStatus] ?? ucfirst($currentStatus);
    $statusColor = $statusColors[$currentStatus] ?? '#6b7280';
    $statusBg = $statusBgColors[$currentStatus] ?? '#f3f4f6';
    $prevLabel = $statusLabels[$previousStatus] ?? ucfirst($previousStatus);
    
    $recipientName = $order->user->name ?? 'Pelanggan';
    $byUser = ($cancelledBy ?? 'admin') === 'user';
    $bySystem = ($cancelledBy ?? 'admin') === 'system';
@endphp

@section('title', $currentStatus === 'cancelled' ? 'Pembatalan Penyewaan' : 'Status Penyewaan Diperbarui')

@section('badge')
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
        <tr>
            <td style="background-color: {{ $statusBg }}; color: {{ $statusColor }}; padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                @if($currentStatus === 'active') ✅ @elseif($currentStatus === 'completed') 🎉 @elseif($currentStatus === 'cancelled') ❌ @else ⏳ @endif
                {{ $statusLabel }}
            </td>
        </tr>
    </table>
@endsection

@section('content')
    @if($currentStatus === 'cancelled')
        @if($byUser)
            <div style="color: #374151; font-size: 14px; line-height: 1.6;">
                <p style="margin: 0 0 12px; font-weight: 600; color: #dc2626; font-size: 15px;">
                    ❌ Pembatalan Penyewaan Berhasil
                </p>
                <p style="margin: 0 0 14px; color: #374151;">
                    Anda telah melakukan pembatalan penyewaan untuk <strong>#ORD-{{ $orderId }}</strong>.
                </p>
                <p style="margin: 0 0 14px; color: #374151;">
                    Jika ingin mengetahui informasi lebih lanjut mengenai pengembalian dana dan lain-lain, mohon hubungi kami melalui:
                </p>
                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 14px 18px; border-radius: 8px; margin-bottom: 16px;">
                    <p style="margin: 0 0 6px; font-size: 13px; color: #1f2937;">
                        📧 <strong>Email:</strong> <a href="mailto:balisentosarentcar@gmail.com" style="color: #2563eb; text-decoration: none; font-weight: 600;">balisentosarentcar@gmail.com</a>
                    </p>
                    <p style="margin: 0; font-size: 13px; color: #1f2937;">
                        💬 <strong>WhatsApp:</strong> <a href="https://wa.me/6281339364877" style="color: #2563eb; text-decoration: none; font-weight: 600;">+62 813-3936-4877</a>
                    </p>
                </div>
            </div>
        @elseif($bySystem)
            <div style="color: #374151; font-size: 14px; line-height: 1.6;">
                <p style="margin: 0 0 12px; font-weight: 600; color: #dc2626; font-size: 15px;">
                    ⏰ Pembatalan Otomatis Penyewaan
                </p>
                <p style="margin: 0 0 14px; color: #374151;">
                    Penyewaan Anda <strong>#ORD-{{ $orderId }}</strong> telah dibatalkan secara otomatis oleh sistem karena pembayaran DP tidak dilakukan dalam batas waktu 1 jam.
                </p>
                <p style="margin: 0 0 14px; color: #374151;">
                    Jika Anda masih berminat untuk menyewa kendaraan, silakan melakukan pemesanan ulang melalui website Bali Sentosa Rent Car.
                </p>
            </div>
        @else
            <div style="color: #374151; font-size: 14px; line-height: 1.6;">
                <p style="margin: 0 0 12px; font-weight: 600; color: #dc2626; font-size: 15px;">
                    ❌ Penyewaan Dibatalkan oleh Bali Sentosa Rent Car
                </p>
                <p style="margin: 0 0 14px; color: #374151;">
                    Penyewaan Anda <strong>#ORD-{{ $orderId }}</strong> telah dibatalkan oleh pihak <strong>Bali Sentosa Rent Car</strong>.
                </p>
                <p style="margin: 0 0 14px; color: #374151;">
                    Jika ingin mengetahui informasi lebih lanjut mengenai pembatalan penyewaan atau pengembalian dana. Mohon hubungi kami melalui:
                </p>
                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 14px 18px; border-radius: 8px; margin-bottom: 16px;">
                    <p style="margin: 0 0 6px; font-size: 13px; color: #1f2937;">
                        📧 <strong>Email:</strong> <a href="mailto:balisentosarentcar@gmail.com" style="color: #2563eb; text-decoration: none; font-weight: 600;">balisentosarentcar@gmail.com</a>
                    </p>
                    <p style="margin: 0; font-size: 13px; color: #1f2937;">
                        💬 <strong>WhatsApp:</strong> <a href="https://wa.me/6281339364877" style="color: #2563eb; text-decoration: none; font-weight: 600;">+62 813-3936-4877</a>
                    </p>
                </div>
            </div>
        @endif
    @else
        <p style="margin: 0 0 12px; color: #374151; font-size: 14px; line-height: 1.6;">
            Status penyewaan Anda telah diperbarui oleh admin:
        </p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 4px;">
            <tr>
                <td style="padding: 8px 0; color: #6b7280; font-size: 13px;">Status Sebelumnya:</td>
                <td style="padding: 8px 0; color: #374151; font-size: 13px; font-weight: 600; text-align: right;">{{ $prevLabel }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #6b7280; font-size: 13px;">Status Terbaru:</td>
                <td style="padding: 8px 0; font-size: 13px; font-weight: 700; text-align: right; color: {{ $statusColor }};">{{ $statusLabel }}</td>
            </tr>
        </table>

        @if($currentStatus === 'active')
            <p style="margin: 12px 0 0; color: #059669; font-size: 13px; line-height: 1.5; background-color: #ecfdf5; padding: 12px 16px; border-radius: 6px;">
                🚗 Penyewaan Anda sekarang aktif! Mobil siap digunakan sesuai jadwal yang telah ditentukan.
            </p>
        @elseif($currentStatus === 'completed')
            <p style="margin: 12px 0 0; color: #1e3a5f; font-size: 13px; line-height: 1.5; background-color: #eff6ff; padding: 12px 16px; border-radius: 6px;">
                🎉 Terima kasih telah menggunakan layanan Bali Sentosa Rent Car! Kami berharap pengalaman Anda menyenangkan.
            </p>
        @endif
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
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Jenis Layanan</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">{{ $order->service_type === 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Tanggal Mulai</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">{{ $order->start_date->format('d M Y, H:i') }} WITA</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Tanggal Selesai</td>
            <td style="padding: 6px 0; color: #1f2937; font-size: 13px; text-align: right;">{{ $order->end_date->format('d M Y, H:i') }} WITA</td>
        </tr>
        <tr><td colspan="2" style="border-bottom: 1px solid #e5e7eb; padding: 2px 0;"></td></tr>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; font-size: 13px;">Total Harga</td>
            <td style="padding: 6px 0; color: #1e3a5f; font-size: 14px; font-weight: 700; text-align: right;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
        </tr>
    </table>
@endsection

@section('cta')
    <p style="margin: 0; color: #374151; font-size: 13px; line-height: 1.6; text-align: center;">
        Untuk melihat detail penyewaan Anda, silakan kunjungi website <strong>Bali Sentosa Rent Car</strong> dan cek pada halaman <strong>Penyewaan Saya</strong>.
    </p>
@endsection
