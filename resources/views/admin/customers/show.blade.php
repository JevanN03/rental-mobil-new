@extends('layouts.admin')

@section('title', 'Detail Data Penyewa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Data Penyewa</h1>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary shadow-sm text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="row">
            <div class="col-md-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">Profil Penyewa</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Nama</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $customer->name }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Email</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $customer->email }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">No. HP</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $customer->phone ?: '-' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Alamat</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $customer->address ?: '-' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold">Terdaftar</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $customer->created_at->format('d M Y, H:i') }}</div>
                        </div>
                        <hr>
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit Data
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">Riwayat Penyewaan ({{ $orders->count() }})</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Mobil</th>
                                        <th>Periode</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $order)
                                    <tr>
                                        <td class="fw-bold">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td>{{ $order->car->name ?? '-' }}</td>
                                        <td>
                                            <small>
                                                {{ \Carbon\Carbon::parse($order->start_date)->format('d M') }} -
                                                {{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}
                                            </small>
                                        </td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            @if($order->status == 'completed')
                                                <span class="badge bg-success">Selesai</span>
                                            @elseif($order->status == 'active')
                                                <span class="badge bg-info text-dark">Aktif</span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="badge bg-danger">Batal</span>
                                            @else
                                                <span class="badge bg-secondary">Menunggu</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat penyewaan.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
