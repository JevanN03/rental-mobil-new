{{-- 
    Tata letak bersama untuk email Bali Sentosa Rent Car.
    Gaya ditulis langsung pada elemen agar tampilan terbaca di berbagai aplikasi email.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bali Sentosa Rent Car')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; -webkit-font-smoothing: antialiased;">
    {{-- Tabel pembungkus agar tata letak konsisten pada aplikasi email --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 32px 16px;">
        <tr>
            <td align="center">
                {{-- Wadah utama pesan --}}
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.07);">
                    
                    {{-- Kepala pesan --}}
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); padding: 28px 32px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 22px; font-weight: 700; letter-spacing: 0.5px;">
                                🚗 Bali Sentosa Rent Car
                            </h1>
                            <p style="margin: 6px 0 0; color: #bfdbfe; font-size: 13px; font-weight: 400;">
                                Layanan Rental Mobil Terpercaya di Bali
                            </p>
                        </td>
                    </tr>

                    {{-- Penanda status --}}
                    @hasSection('badge')
                    <tr>
                        <td style="padding: 24px 32px 0; text-align: center;">
                            @yield('badge')
                        </td>
                    </tr>
                    @endif

                    {{-- Salam pembuka --}}
                    <tr>
                        <td style="padding: 24px 32px 8px;">
                            <p style="margin: 0; color: #1f2937; font-size: 16px; font-weight: 600;">
                                Halo, {{ $recipientName ?? 'Pelanggan' }}! 👋
                            </p>
                        </td>
                    </tr>

                    {{-- Isi pesan --}}
                    <tr>
                        <td style="padding: 8px 32px 24px;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Rincian penyewaan jika tersedia --}}
                    @hasSection('order-details')
                    <tr>
                        <td style="padding: 0 32px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                                <tr>
                                    <td style="background-color: #1e3a5f; padding: 12px 20px;">
                                        <p style="margin: 0; color: #ffffff; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                            @yield('details-title', '📋 Detail Penyewaan')
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        @yield('order-details')
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif

                    {{-- Informasi tambahan jika tersedia --}}
                    @hasSection('extra')
                    <tr>
                        <td style="padding: 0 32px 24px;">
                            @yield('extra')
                        </td>
                    </tr>
                    @endif

                    {{-- Tombol tindakan jika tersedia --}}
                    @hasSection('cta')
                    <tr>
                        <td style="padding: 0 32px 28px; text-align: center;">
                            @yield('cta')
                        </td>
                    </tr>
                    @endif

                    {{-- Pemisah bagian --}}
                    <tr>
                        <td style="padding: 0 32px;">
                            <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 0;">
                        </td>
                    </tr>

                    {{-- Kaki pesan --}}
                    <tr>
                        <td style="padding: 20px 32px 24px; text-align: center;">
                            <p style="margin: 0 0 4px; color: #6b7280; font-size: 12px;">
                                Email ini dikirim otomatis oleh sistem <strong>Bali Sentosa Rent Car</strong>.
                            </p>
                            <p style="margin: 0 0 4px; color: #6b7280; font-size: 12px;">
                                Jika Anda memiliki pertanyaan, silakan hubungi kami.
                            </p>
                            <p style="margin: 8px 0 0; color: #9ca3af; font-size: 11px;">
                                © {{ date('Y') }} Bali Sentosa Rent Car. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
