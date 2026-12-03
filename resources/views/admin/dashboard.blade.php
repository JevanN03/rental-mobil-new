@extends('layouts.admin')

@section('title', 'Beranda Admin')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-1 pt-md-3 pb-2 mb-3 border-bottom">
        <h1 class="h3 mb-0">Beranda Admin</h1>
    </div>

    <!-- Kartu ringkasan statistik. -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-muted text-uppercase mb-1" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                                Total Penyewaan Hari Ini</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ $totalOrdersToday }}</div>
                        </div>
                        <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-muted text-uppercase mb-1" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                                Total Pendapatan Hari Ini</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">Rp {{ number_format($totalRevenueToday, 0, ',', '.') }}</div>
                        </div>
                        <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                            <i class="bi bi-cash-stack fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-muted text-uppercase mb-1" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                                Mobil Tersedia</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ $availableCars }} <span class="text-muted fw-normal fs-6">/ {{ $totalCars }}</span></div>
                        </div>
                        <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                            <i class="bi bi-car-front fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100 py-2">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-muted text-uppercase mb-1" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                                Mobil Sedang Disewa</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ $rentedCars }}</div>
                        </div>
                        <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-key fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar penyewaan terbaru. -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-dark">
                Penyewaan Masuk Terbaru (Hari Ini)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Penyewaan</th>
                            <th>Tanggal Sewa</th>
                            <th>Penyewa</th>
                            <th>Mobil</th>
                            <th>Status Sewa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                        <tr>
                            <td>#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->start_date->format('d M Y') }} - {{ $order->end_date->format('d M Y') }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>{{ $order->car->name ?? '-' }}</td>
                            <td>
                                @if($order->status == 'completed')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($order->status == 'completed_extended')
                                    <span class="badge bg-secondary">Selesai (Diperpanjang)</span>
                                @elseif($order->status == 'active')
                                    <span class="badge bg-info text-dark">Sedang Disewa</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="badge bg-danger">Batal</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-sm btn-primary text-white"><i class="bi bi-eye"></i> Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada penyewaan masuk hari ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Pilihan bulan untuk kedua grafik. -->
    <div class="card shadow mb-4">
        <div class="card-body py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h5 class="mb-1 font-weight-bold text-dark">
                    <i class="bi bi-bar-chart-line-fill text-primary me-2"></i> Grafik Performa Bulanan
                </h5>
                <p class="mb-0 text-muted small">
                    Menampilkan data tren harian untuk bulan <strong>{{ $selectedMonthName }}</strong>
                </p>
            </div>
            <div>
                <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <label for="chart_month" class="form-label mb-0 fw-bold small text-muted text-nowrap">
                        <i class="bi bi-calendar-month me-1"></i> Pilih Bulan:
                    </label>
                    <input type="month" id="chart_month" name="chart_month" class="form-control form-control-sm w-auto" value="{{ $selectedMonth }}" onchange="this.form.submit()">
                </form>
            </div>
        </div>
    </div>

    <!-- Tren pendapatan dan jumlah penyewaan per bulan. -->
    <div class="row mb-4">
        <!-- Grafik tren pendapatan. -->
        <div class="col-xl-6 col-lg-6 mb-4 mb-xl-0">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-graph-up-arrow me-1"></i> Tren Pendapatan ({{ $selectedMonthName }})
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="revenueChart" data-labels="{{ json_encode($chartLabels) }}" data-values="{{ json_encode($chartRevenueData) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik tren penyewaan. -->
        <div class="col-xl-6 col-lg-6 mb-4 mb-xl-0">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-cart-check-fill me-1"></i> Tren Penyewaan ({{ $selectedMonthName }})
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 300px;">
                        <canvas id="ordersChart" data-labels="{{ json_encode($chartLabels) }}" data-values="{{ json_encode($chartOrdersData) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengembalian hari ini dan ketersediaan armada. -->
    <div class="row mb-4">
        <!-- Jadwal pengembalian hari ini. -->
        <div class="col-xl-5 col-lg-5 mb-4 mb-lg-0">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-dark">
                        Pengembalian Hari Ini
                    </h6>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="list-group list-group-flush flex-grow-1" style="max-height: 320px; overflow-y: auto;">
                        @forelse($returnsToday as $returnOrder)
                        <div class="list-group-item px-0 border-bottom">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold">{{ $returnOrder->car->name }}</h6>
                                <small>#ORD-{{ str_pad($returnOrder->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </div>
                            <p class="mb-1 small">Penyewa: {{ $returnOrder->user->name }}</p>
                            <small class="text-danger"><i class="bi bi-clock"></i> Jatuh tempo hari ini</small>
                        </div>
                        @empty
                        <div class="text-center py-4 text-muted my-auto">
                            <i class="bi bi-check-circle display-4 d-block mb-2 text-success"></i>
                            Tidak ada mobil yang dijadwalkan kembali hari ini.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Ketersediaan mobil saat ini. -->
        <div class="col-xl-7 col-lg-7">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-dark">
                        Status Ketersediaan Armada Real-time
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($carsStatus as $carItem)
                        <div class="col-md-6 col-lg-6 col-xl-4 mb-3">
                            <div class="p-3 border rounded shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $carItem->name }}</div>
                                    <small class="text-muted">{{ $carItem->plate_number }}</small>
                                </div>
                                <div>
                                    @if($carItem->status == 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($carItem->status == 'rented')
                                        <span class="badge bg-warning text-dark">Disewa</span>
                                    @elseif($carItem->status == 'maintenance')
                                        <span class="badge bg-danger">Maintenance</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($carItem->status) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center text-muted">Belum ada data armada mobil.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Muat pustaka Chart.js. -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@vite('resources/js/admin/dashboard.js')
@endsection
