@extends('layouts.admin')

@section('title', 'Manajemen Penyewaan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Penyewaan</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-permanent" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Daftar Transaksi Penyewaan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari ID, nama penyewa, atau mobil..." value="{{ $search ?? '' }}">
                        <button class="btn btn-primary text-white" type="submit"><i class="bi bi-search"></i> Cari</button>
                        @if($search ?? false)
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary text-white" title="Batal Cari"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">ID</th>
                                <th class="text-nowrap">Tgl Transaksi</th>
                                <th class="text-nowrap">Penyewa</th>
                                <th class="text-nowrap">Mobil <br><small>Tgl Sewa</small></th>
                                <th class="text-nowrap">Total</th>
                                <th class="text-nowrap">DP</th>
                                <th class="text-nowrap">Sisa</th>
                                <th class="text-nowrap">Status Sewa</th>
                                <th class="text-nowrap">Kondisi Awal</th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                            <tr>
                                <td class="fw-bold">
                                    #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                    @if($order->extended_from_order_id)
                                        <br><small class="text-info" style="font-size: 0.75rem;"><i class="bi bi-clock-history me-1"></i>Ext dari #{{ str_pad($order->extended_from_order_id, 4, '0', STR_PAD_LEFT) }}</small>
                                    @endif
                                    @if($order->status === 'completed_extended' && $order->extensions->isNotEmpty())
                                        @php $extOrder = $order->extensions->first(); @endphp
                                        <br><small class="text-secondary" style="font-size: 0.75rem;"><i class="bi bi-arrow-right-short me-1"></i>Ext ke #{{ str_pad($extOrder->id, 4, '0', STR_PAD_LEFT) }}</small>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>
                                    {{ $order->user->name }}<br>
                                    <small class="text-muted">{{ $order->user->phone }}</small>
                                </td>
                                <td>
                                    {{ $order->car->name }} <br>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($order->start_date)->format('d M') }} - 
                                        {{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}
                                    </small>
                                </td>
                                <td>
                                    <h6 class="mb-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h6>
                                </td>
                                <td>
                                    <div class="mb-1 fw-semibold">Rp {{ number_format($order->down_payment ?? 0, 0, ',', '.') }}</div>
                                    @if(in_array($order->payment_status, ['paid', 'partially_paid', 'rest_uploaded', 'rest_rejected']))
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @elseif($order->payment_status == 'dp_uploaded')
                                        <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                                    @elseif($order->payment_status == 'dp_rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Upload</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="mb-1 fw-semibold">Rp {{ number_format($order->remaining_payment ?? 0, 0, ',', '.') }}</div>
                                    @if($order->payment_status == 'paid')
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @elseif($order->payment_status == 'rest_uploaded')
                                        <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                                    @elseif($order->payment_status == 'rest_rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Lunas</span>
                                    @endif
                                </td>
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
                                        <span class="badge bg-secondary">Menunggu</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->car_condition_confirmed)
                                        <span class="badge bg-success" title="Dikonfirmasi penyewa"><i class="bi bi-check-circle me-1"></i>Dikonfirmasi</span>
                                    @elseif($order->car_condition_id)
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Belum Konfirmasi</span>
                                    @else
                                        <span class="badge bg-light text-muted border">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-sm btn-primary text-white" title="Detail / Verifikasi"><i class="bi bi-eye"></i></a>
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Peringatan: Apakah Anda yakin ingin menghapus riwayat penyewaan ini secara permanen? Data tidak dapat dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">Belum ada data penyewaan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Navigasi halaman. -->
                <div class="mt-3">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
