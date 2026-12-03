@extends('layouts.admin')

@section('title', 'Manajemen Denda')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Denda</h1>
            <a href="{{ route('admin.fines.create') }}" class="btn btn-primary shadow-sm text-nowrap">
                <i class="bi bi-plus-circle me-1"></i> Tambah Denda
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-permanent" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Daftar Denda Penyewaan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.fines.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari ID penyewaan, nama penyewa, jenis, atau deskripsi denda..." value="{{ $search ?? '' }}">
                        <button class="btn btn-primary text-white" type="submit"><i class="bi bi-search"></i> Cari</button>
                        @if($search ?? false)
                            <a href="{{ route('admin.fines.index') }}" class="btn btn-secondary text-white" title="Batal Cari"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">No</th>
                                <th class="text-nowrap">ID Penyewaan</th>
                                <th class="text-nowrap">Penyewa & Mobil</th>
                                <th class="text-nowrap">Jenis Denda</th>
                                <th class="text-nowrap">Nominal Denda</th>
                                <th>Catatan / Deskripsi</th>
                                <th class="text-nowrap">Status</th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($fines as $fine)
                            <tr>
                                <td>{{ $loop->iteration + $fines->firstItem() - 1 }}</td>
                                <td class="fw-bold text-nowrap">#ORD-{{ str_pad($fine->order->id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="fw-bold">{{ $fine->order->user->name ?? '-' }}</div>
                                    <small class="text-muted"><i class="bi bi-car-front me-1"></i>{{ $fine->order->car->name ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $fine->type_label }}</span>
                                    @if($fine->type === 'keterlambatan' && $fine->delay_hours)
                                        <div class="small text-muted mt-1"><i class="bi bi-clock me-1"></i>{{ $fine->delay_hours }} jam</div>
                                    @endif
                                </td>
                                <td class="fw-bold text-danger text-nowrap">Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                                <td>
                                     <div style="max-width: 250px; font-size: 0.9rem;">
                                        {{ $fine->description ?? '-' }}
                                     </div>
                                </td>
                                <td>
                                    @if($fine->status == 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($fine->status == 'payment_uploaded')
                                        <span class="badge bg-info text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi</span>
                                    @elseif($fine->status == 'payment_rejected')
                                        <span class="badge bg-danger">Bukti Ditolak</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.fines.show', $fine->id) }}" class="btn btn-sm btn-primary text-white" title="Lihat Detail & Verifikasi Denda"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.fines.edit', $fine) }}" class="btn btn-sm btn-warning text-dark fw-bold" title="Edit Denda"><i class="bi bi-pencil-square"></i></a>
                                        <form action="{{ route('admin.fines.destroy', $fine) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus denda ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus Denda"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data denda.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $fines->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
