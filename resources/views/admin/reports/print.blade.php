<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Bali Sentosa Rent Car</title>
    <!-- Ikon situs -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo_sentosa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_sentosa.png') }}">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 11px; color: #333; padding: 25px; }
        .header { text-align: center; border-bottom: 3px double #0056b3; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { font-size: 22px; color: #0056b3; margin-bottom: 3px; letter-spacing: 1px; }
        .header h2 { font-size: 13px; font-weight: normal; color: #555; margin-bottom: 4px; }
        .header p { font-size: 10px; color: #666; }
        .report-title { text-align: center; margin-bottom: 18px; }
        .report-title h3 { font-size: 15px; text-transform: uppercase; color: #0056b3; margin-bottom: 3px; }
        .report-title p { font-size: 11px; color: #555; }
        .summary-box { display: flex; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
        .summary-item { flex: 1; min-width: 130px; border: 1px solid #ccc; border-radius: 4px; padding: 8px 12px; background: #fdfdfd; }
        .summary-item .label { font-size: 9px; text-transform: uppercase; color: #666; font-weight: 700; }
        .summary-item .value { font-size: 14px; font-weight: 700; color: #111; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table th, table td { border: 1px solid #bbb; padding: 6px 8px; text-align: left; font-size: 10px; }
        table th { background-color: #0056b3; color: white; font-weight: 700; text-transform: uppercase; font-size: 9px; }
        table tbody tr:nth-child(even) { background-color: #f8f9fa; }
        table tfoot td { background: #eef2f7; font-weight: 700; font-size: 10px; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 9px; font-weight: 600; display: inline-block; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .badge-secondary { background: #e2e3e5; color: #383d41; }
        .signature-container { margin-top: 40px; display: flex; justify-content: space-between; page-break-inside: avoid; }
        .signature-box { text-align: center; width: 220px; }
        .signature-box .title { font-size: 11px; font-weight: 600; margin-bottom: 60px; }
        .signature-box .name { font-size: 11px; font-weight: 700; text-decoration: underline; }
        .no-print { margin-bottom: 18px; text-align: center; }
        .no-print button { padding: 8px 20px; background: #0056b3; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600; margin: 0 5px; }
        .no-print button:hover { background: #003d80; }
        .no-print button.secondary { background: #6c757d; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <button class="secondary" onclick="window.close()">✖ Tutup Halaman</button>
    </div>

    <div class="header">
        <h1>BALI SENTOSA RENT CAR</h1>
        <h2>Laporan Operasional & Rekapitulasi Bisnis Rental Mobil</h2>
        <p>Jl. Kusuma Bangsa No. 53 X, Denpasar, Bali | Telp/WA: +6281246916677 | Email: balisentosarentcar@gmail.com</p>
    </div>

    <div class="report-title">
        <h3>
            @if($reportType === 'orders') LAPORAN DETAIL PENYEWAAN & TRANSAKSI
            @elseif($reportType === 'revenue') LAPORAN PENDAPATAN & KEUANGAN
            @elseif($reportType === 'cars') LAPORAN PERFORMA & PENGGUNAAN MOBIL
            @elseif($reportType === 'drivers') LAPORAN PENUGASAN & KINERJA SOPIR
            @elseif($reportType === 'fines') LAPORAN DENDA PELANGGARAN & KETERLAMBATAN
            @elseif($reportType === 'car_conditions') LAPORAN INSPEKSI KONDISI ARMADA MOBIL
            @endif
        </h3>
        <p>Periode Tanggal: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    {{-- Ringkasan laporan --}}
    @if(count($summary) > 0)
    <div class="summary-box">
        @if($reportType === 'orders')
            <div class="summary-item"><div class="label">Total Penyewaan</div><div class="value">{{ $summary['total_orders'] }} Transaksi</div></div>
            <div class="summary-item"><div class="label">Total Pendapatan Sewa</div><div class="value">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div></div>
            <div class="summary-item"><div class="label">DP Terkumpul</div><div class="value">Rp {{ number_format($summary['total_dp'], 0, ',', '.') }}</div></div>
            <div class="summary-item"><div class="label">Penyewaan Selesai / Aktif</div><div class="value">{{ $summary['completed'] }} / {{ $summary['active'] }}</div></div>
        @elseif($reportType === 'revenue')
            <div class="summary-item"><div class="label">Total Pendapatan Kotor</div><div class="value">Rp {{ number_format($summary['total_gross_revenue'], 0, ',', '.') }}</div></div>
            <div class="summary-item"><div class="label">Pendapatan Sewa Mobil</div><div class="value">Rp {{ number_format($summary['rental_revenue'], 0, ',', '.') }}</div></div>
            <div class="summary-item"><div class="label">Denda Lunas</div><div class="value">Rp {{ number_format($summary['fines_revenue'], 0, ',', '.') }}</div></div>
            <div class="summary-item"><div class="label">Rata-rata Transaksi</div><div class="value">Rp {{ number_format($summary['avg_revenue'], 0, ',', '.') }}</div></div>
        @elseif($reportType === 'cars')
            <div class="summary-item"><div class="label">Total Armada</div><div class="value">{{ $summary['total_cars'] }} Unit</div></div>
            <div class="summary-item"><div class="label">Mobil Tersedia</div><div class="value">{{ $summary['available_cars'] }} Unit</div></div>
            <div class="summary-item"><div class="label">Sedang Disewa</div><div class="value">{{ $summary['rented_cars'] }} Unit</div></div>
            <div class="summary-item"><div class="label">Perawatan</div><div class="value">{{ $summary['maintenance_cars'] }} Unit</div></div>
        @elseif($reportType === 'drivers')
            <div class="summary-item"><div class="label">Total Sopir</div><div class="value">{{ $summary['total_drivers'] }} Orang</div></div>
            <div class="summary-item"><div class="label">Sopir Tersedia</div><div class="value">{{ $summary['available_drivers'] }} Orang</div></div>
            <div class="summary-item"><div class="label">Bertugas / Dibooking</div><div class="value">{{ $summary['on_duty_drivers'] }} Orang</div></div>
        @elseif($reportType === 'fines')
            <div class="summary-item"><div class="label">Total Insiden Denda</div><div class="value">{{ $summary['total_fines'] }} Transaksi</div></div>
            <div class="summary-item"><div class="label">Total Nominal Denda</div><div class="value">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</div></div>
            <div class="summary-item"><div class="label">Lunas</div><div class="value">{{ $summary['paid'] }} (Rp {{ number_format($summary['paid_amount'], 0, ',', '.') }})</div></div>
            <div class="summary-item"><div class="label">Belum Lunas</div><div class="value">{{ $summary['unpaid'] }} (Rp {{ number_format($summary['unpaid_amount'], 0, ',', '.') }})</div></div>
        @elseif($reportType === 'car_conditions')
            <div class="summary-item"><div class="label">Total Inspeksi</div><div class="value">{{ $summary['total_inspections'] }} Inspeksi</div></div>
            <div class="summary-item"><div class="label">Total Foto</div><div class="value">{{ $summary['total_photos'] }} Foto</div></div>
        @endif
    </div>
    @endif

    {{-- Tabel rincian laporan --}}
    @if($reportType === 'orders')
    <table>
        <thead><tr><th>No</th><th>ID Penyewaan</th><th>Tgl Penyewaan</th><th>Penyewa</th><th>Mobil</th><th>Layanan & Sopir</th><th>Periode Sewa</th><th>Total Harga</th><th>DP</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($data as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>{{ $order->car->name ?? '-' }} ({{ $order->car->plate_number ?? '-' }})</td>
                <td>{{ $order->service_type === 'dengan_sopir' ? 'Dengan Sopir (' . ($order->driver->name ?? '-') . ')' : 'Lepas Kunci' }}</td>
                <td>{{ $order->start_date->format('d/m') }} - {{ $order->end_date->format('d/m/Y') }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($order->down_payment ?? 0, 0, ',', '.') }}</td>
                <td>
                    @if($order->status == 'completed')<span class="badge badge-success">Selesai</span>
                    @elseif($order->status == 'active')<span class="badge badge-info">Aktif</span>
                    @elseif($order->status == 'cancelled')<span class="badge badge-danger">Batal</span>
                    @else <span class="badge badge-secondary">Menunggu</span>@endif
                </td>
            </tr>
            @empty
            <tr><td colspan="10" style="text-align:center;">Tidak ada data penyewaan.</td></tr>
            @endforelse
        </tbody>
    </table>

    @elseif($reportType === 'revenue')
    <h4 style="margin-bottom: 8px; color: #0056b3;">1. Rincian Pendapatan Sewa Mobil</h4>
    <table>
        <thead><tr><th>No</th><th>ID Penyewaan</th><th>Tanggal</th><th>Penyewa</th><th>Mobil</th><th>Layanan</th><th>Pendapatan Sewa</th></tr></thead>
        <tbody>
            @forelse($data->orders as $i => $order)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>{{ $order->car->name ?? '-' }}</td>
                <td>{{ $order->service_type === 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">Tidak ada data sewa.</td></tr>
            @endforelse
        </tbody>
        @if(count($data->orders) > 0)
        <tfoot><tr><td colspan="6" style="text-align:right;">SUBTOTAL SEWA:</td><td>Rp {{ number_format($summary['rental_revenue'], 0, ',', '.') }}</td></tr></tfoot>
        @endif
    </table>

    <h4 style="margin-bottom: 8px; color: #856404;">2. Rincian Pendapatan Denda Lunas</h4>
    <table>
        <thead><tr><th>No</th><th>ID Penyewaan</th><th>Tanggal Pembayaran</th><th>Jenis Denda</th><th>Nominal Denda</th></tr></thead>
        <tbody>
            @forelse($data->fines as $i => $fine)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>#ORD-{{ str_pad($fine->order_id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $fine->updated_at->format('d/m/Y') }}</td>
                <td>{{ $fine->type_label }}</td>
                <td>Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;">Tidak ada data denda lunas.</td></tr>
            @endforelse
        </tbody>
        @if(count($data->fines) > 0)
        <tfoot><tr><td colspan="4" style="text-align:right;">SUBTOTAL DENDA:</td><td>Rp {{ number_format($summary['fines_revenue'], 0, ',', '.') }}</td></tr></tfoot>
        @endif
    </table>

    <table style="margin-top: 10px;">
        <tfoot>
            <tr>
                <td style="font-size: 12px; text-align: right; width: 80%;">TOTAL PENDAPATAN KOTOR KESELURUHAN:</td>
                <td style="font-size: 13px; color: #155724;">Rp {{ number_format($summary['total_gross_revenue'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @elseif($reportType === 'cars')
    <table>
        <thead><tr><th>No</th><th>Nama Mobil</th><th>Plat Nomor</th><th>Merek & Tahun</th><th>Status Saat Ini</th><th>Total Frekuensi Sewa</th><th>Total Pendapatan Dihasilkan</th></tr></thead>
        <tbody>
            @forelse($data as $i => $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->car->name }}</td>
                <td>{{ $item->car->plate_number }}</td>
                <td>{{ $item->car->brand }} ({{ $item->car->year }})</td>
                <td>
                    @if($item->car->status == 'available')<span class="badge badge-success">Tersedia</span>
                    @elseif($item->car->status == 'rented')<span class="badge badge-warning">Sedang Disewa</span>
                    @else <span class="badge badge-secondary">Tidak Aktif / Maintenance</span>@endif
                </td>
                <td>{{ $item->total_orders }} kali sewa</td>
                <td>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    @elseif($reportType === 'drivers')
    <table>
        <thead><tr><th>No</th><th>Nama Sopir</th><th>No. Handphone</th><th>Status Saat Ini</th><th>Total Penugasan</th><th>Penugasan Selesai</th><th>Total Nilai Sewa</th></tr></thead>
        <tbody>
            @forelse($data as $i => $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->driver->name }}</td>
                <td>{{ $item->driver->phone ?: '-' }}</td>
                <td>
                    @if($item->driver->status == 'available')<span class="badge badge-success">Tersedia</span>
                    @elseif($item->driver->status == 'on_duty')<span class="badge badge-warning">Sedang Jalan</span>
                    @else <span class="badge badge-secondary">{{ $item->driver->status }}</span>@endif
                </td>
                <td>{{ $item->total_assignments }} kali</td>
                <td>{{ $item->completed_assignments }} Selesai</td>
                <td>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">Tidak ada data sopir.</td></tr>
            @endforelse
        </tbody>
    </table>

    @elseif($reportType === 'fines')
    <table>
        <thead><tr><th>No</th><th>ID Penyewaan</th><th>Penyewa</th><th>Mobil</th><th>Jenis Denda</th><th>Jumlah Denda</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($data as $i => $fine)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>#ORD-{{ str_pad($fine->order->id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $fine->order->user->name ?? '-' }}</td>
                <td>{{ $fine->order->car->name ?? '-' }}</td>
                <td>{{ $fine->type_label }}</td>
                <td>Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                <td>
                    @if($fine->status == 'paid')<span class="badge badge-success">Lunas</span>
                    @else <span class="badge badge-warning">Belum Lunas</span>@endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    @elseif($reportType === 'car_conditions')
    <table>
        <thead><tr><th>No</th><th>Tgl Inspeksi</th><th>Mobil</th><th>Plat Nomor</th><th>Total Foto</th><th>Catatan Admin</th></tr></thead>
        <tbody>
            @forelse($data as $i => $condition)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ ($condition->updated_at ?? $condition->created_at)->format('d/m/Y H:i') }}</td>
                <td>{{ $condition->car->name ?? '-' }}</td>
                <td>{{ $condition->car->plate_number ?? '-' }}</td>
                <td>{{ $condition->photos->count() }} Foto</td>
                <td>{{ $condition->admin_notes ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    <div style="margin-top: 30px; text-align: center; font-size: 9px; color: #888; border-top: 1px solid #eee; padding-top: 8px;">
        Dicetak secara otomatis pada {{ date('d F Y, H:i') }} WITA | Sistem Manajemen Bali Sentosa Rent Car
    </div>
</body>
</html>
