@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">Cetak Laporan</h1>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach($errors->all() as $message)
                    <div>{{ $message }}</div>
                @endforeach
            </div>
        @endif

        {{-- Penyaring laporan --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-dark">Filter Laporan Operasional & Keuangan</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.index') }}" id="reportForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="report_type" class="form-label fw-bold">Jenis Laporan</label>
                            <select class="form-select" id="report_type" name="report_type">
                                <option value="orders" {{ $reportType == 'orders' ? 'selected' : '' }}>Laporan Penyewaan & Transaksi</option>
                                <option value="revenue" {{ $reportType == 'revenue' ? 'selected' : '' }}>Laporan Pendapatan & Keuangan</option>
                                <option value="cars" {{ $reportType == 'cars' ? 'selected' : '' }}>Laporan Performa Mobil</option>
                                <option value="drivers" {{ $reportType == 'drivers' ? 'selected' : '' }}>Laporan Penugasan Sopir</option>
                                <option value="fines" {{ $reportType == 'fines' ? 'selected' : '' }}>Laporan Denda</option>
                                <option value="car_conditions" {{ $reportType == 'car_conditions' ? 'selected' : '' }}>Laporan Inspeksi Kondisi Mobil</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="start_date" class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label fw-bold">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                        </div>
                        <div class="col-md-3" id="statusFilterGroup">
                            <label for="status" class="form-label fw-bold">Status Penyewaan</label>
                            <select class="form-select" id="status" name="status">
                                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>Semua Status</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Aktif (Sedang Sewa)</option>
                                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                            <i class="bi bi-search me-1"></i> Tampilkan Laporan
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary px-4 fw-bold shadow-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                        </a>
                        @if($startDate && $endDate)
                        <a href="{{ route('admin.reports.print', ['report_type' => $reportType, 'start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" target="_blank" class="btn btn-success px-4 fw-bold shadow-sm">
                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                        </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Tampilkan tabel atau pemberitahuan jika data kosong. --}}
        @if($startDate && $endDate)
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="m-0 font-weight-bold text-dark">
                    @if($reportType === 'orders') Laporan Detail Penyewaan & Transaksi
                    @elseif($reportType === 'revenue') Laporan Pendapatan & Rincian Keuangan
                    @elseif($reportType === 'cars') Laporan Performa Penggunaan Mobil
                    @elseif($reportType === 'drivers') Laporan Penugasan & Kinerja Sopir
                    @elseif($reportType === 'fines') Laporan Denda Pelanggaran & Keterlambatan
                    @elseif($reportType === 'car_conditions') Laporan Riwayat Inspeksi Kondisi Mobil
                    @endif
                    <small class="text-muted fw-normal"> | {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</small>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    @if($reportType === 'orders')
                    <table class="table table-bordered table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Penyewaan</th>
                                <th>Tgl Pesan</th>
                                <th>Penyewa</th>
                                <th>Mobil</th>
                                <th>Layanan & Sopir</th>
                                <th>Periode Sewa</th>
                                <th>Total Harga</th>
                                <th>DP</th>
                                <th>Sisa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $order)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-bold">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $order->user->name ?? '-' }}</td>
                                <td>{{ $order->car->name ?? '-' }} ({{ $order->car->plate_number ?? '-' }})</td>
                                <td>
                                    @if($order->service_type === 'dengan_sopir')
                                        <span class="badge bg-primary">Dengan Sopir</span>
                                        <small class="d-block text-muted">{{ $order->driver->name ?? 'Belum ditentukan' }}</small>
                                    @else
                                        <span class="badge bg-secondary">Lepas Kunci</span>
                                    @endif
                                </td>
                                <td>{{ $order->start_date->format('d/m/Y') }} - {{ $order->end_date->format('d/m/Y') }}</td>
                                <td class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($order->down_payment ?? 0, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($order->remaining_payment ?? 0, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status == 'completed')<span class="badge bg-success">Selesai</span>
                                    @elseif($order->status == 'active')<span class="badge bg-info text-dark">Aktif</span>
                                    @elseif($order->status == 'cancelled')<span class="badge bg-danger">Batal</span>
                                    @else <span class="badge bg-secondary">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="11" class="text-center py-3">Tidak ada data penyewaan pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    @elseif($reportType === 'revenue')
                    <h6 class="fw-bold text-primary mb-3">1. Pendapatan Transaksi Sewa Mobil</h6>
                    <table class="table table-bordered table-hover table-sm align-middle mb-4">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Penyewaan</th>
                                <th>Tanggal</th>
                                <th>Penyewa</th>
                                <th>Mobil</th>
                                <th>Layanan</th>
                                <th>Status Penyewaan</th>
                                <th>Pendapatan Sewa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data->orders as $i => $order)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-bold">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td>{{ $order->user->name ?? '-' }}</td>
                                <td>{{ $order->car->name ?? '-' }}</td>
                                <td>{{ $order->service_type === 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}</td>
                                <td>
                                    @if($order->status == 'completed')<span class="badge bg-success">Selesai</span>
                                    @else <span class="badge bg-info text-dark">Aktif</span>@endif
                                </td>
                                <td class="fw-bold text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center py-3">Tidak ada transaksi sewa pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                        @if(count($data->orders) > 0)
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="7" class="text-end fw-bold">SUBTOTAL SEWA:</td>
                                <td class="fw-bold text-success">Rp {{ number_format($summary['rental_revenue'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>

                    <h6 class="fw-bold text-warning mb-3">2. Pendapatan Denda Lunas</h6>
                    <table class="table table-bordered table-hover table-sm align-middle mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Penyewaan</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Jenis Denda</th>
                                <th>Nominal Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data->fines as $i => $fine)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-bold">#ORD-{{ str_pad($fine->order_id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $fine->updated_at->format('d/m/Y') }}</td>
                                <td>{{ $fine->type_label }}</td>
                                <td class="fw-bold text-warning">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-3">Tidak ada pendapatan denda pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                        @if(count($data->fines) > 0)
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end fw-bold">SUBTOTAL DENDA:</td>
                                <td class="fw-bold text-warning">Rp {{ number_format($summary['fines_revenue'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>

                    <div class="p-3 bg-light rounded border d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="fs-6 fw-bold">TOTAL PENDAPATAN KOTOR KESELURUHAN:</span>
                        <span class="fs-4 fw-bold text-success">Rp {{ number_format($summary['total_gross_revenue'], 0, ',', '.') }}</span>
                    </div>

                    @elseif($reportType === 'cars')
                    <table class="table table-bordered table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Mobil</th>
                                <th>Plat Nomor</th>
                                <th>Merek & Tahun</th>
                                <th>Status Saat Ini</th>
                                <th>Total Sewa (Frekuensi)</th>
                                <th>Sewa Selesai / Aktif</th>
                                <th>Total Pendapatan Dihasilkan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $item->car->name }}</td>
                                <td>{{ $item->car->plate_number }}</td>
                                <td>{{ $item->car->brand }} ({{ $item->car->year }})</td>
                                <td>
                                    @if($item->car->status == 'available')<span class="badge bg-success">Tersedia</span>
                                    @elseif($item->car->status == 'rented')<span class="badge bg-warning text-dark">Sedang Disewa</span>
                                    @elseif($item->car->status == 'maintenance')<span class="badge bg-danger">Dalam Perawatan</span>
                                    @else <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-center">{{ $item->total_orders }} kali</td>
                                <td>{{ $item->completed_orders }} Selesai / {{ $item->active_orders }} Aktif</td>
                                <td class="fw-bold text-success">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center py-3">Tidak ada data mobil.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    @elseif($reportType === 'drivers')
                    <table class="table table-bordered table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Sopir</th>
                                <th>No. Handphone</th>
                                <th>Status Saat Ini</th>
                                <th>Total Penugasan</th>
                                <th>Penugasan Selesai</th>
                                <th>Penugasan Aktif</th>
                                <th>Nilai Transaksi Dihasilkan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $item->driver->name }}</td>
                                <td>{{ $item->driver->phone ?: '-' }}</td>
                                <td>
                                    @if($item->driver->status == 'available')<span class="badge bg-success">Tersedia</span>
                                    @elseif($item->driver->status == 'on_duty')<span class="badge bg-warning text-dark">Sedang Jalan</span>
                                    @elseif($item->driver->status == 'booked')<span class="badge bg-info text-dark">Dibooking</span>
                                    @else <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-center">{{ $item->total_assignments }} kali</td>
                                <td>{{ $item->completed_assignments }} Selesai</td>
                                <td>{{ $item->active_assignments }} Aktif</td>
                                <td class="fw-bold text-success">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center py-3">Tidak ada data penugasan sopir.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    @elseif($reportType === 'fines')
                    <table class="table table-bordered table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Penyewaan</th>
                                <th>Penyewa</th>
                                <th>Mobil</th>
                                <th>Jenis Denda</th>
                                <th>Jumlah Denda</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $fine)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-bold">#ORD-{{ str_pad($fine->order->id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $fine->order->user->name ?? '-' }}</td>
                                <td>{{ $fine->order->car->name ?? '-' }}</td>
                                <td>{{ $fine->type_label }}</td>
                                <td class="fw-bold">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($fine->status == 'paid')<span class="badge bg-success">Lunas</span>
                                    @else <span class="badge bg-warning text-dark">Belum Lunas</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-3">Tidak ada data denda pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>

                    @elseif($reportType === 'car_conditions')
                    <table class="table table-bordered table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal Inspeksi</th>
                                <th>Mobil</th>
                                <th>Plat Nomor</th>
                                <th>Total Foto</th>
                                <th>Catatan Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $condition)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ ($condition->updated_at ?? $condition->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="fw-bold">{{ $condition->car->name ?? '-' }}</td>
                                <td>{{ $condition->car->plate_number ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $condition->photos->count() }} Foto</span></td>
                                <td>{{ $condition->admin_notes ? \Illuminate\Support\Str::limit($condition->admin_notes, 50) : '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-3">Tidak ada data inspeksi pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>
        @else
        <div class="card shadow mb-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-bar-graph text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Pilih Jenis Laporan & Periode Tanggal</h4>
                <p class="text-muted">Gunakan filter di atas untuk memilih tanggal mulai dan akhir lalu klik Tampilkan Laporan.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@vite('resources/js/admin/reports.js')
@endsection
