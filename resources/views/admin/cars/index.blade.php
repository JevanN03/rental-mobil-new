@extends('layouts.admin')

@section('title', 'Manajemen Mobil')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Mobil</h1>
            <a href="{{ route('admin.cars.create') }}" class="btn btn-primary shadow-sm text-nowrap">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mobil Baru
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
                <h6 class="m-0 font-weight-bold text-dark">Daftar Mobil</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.cars.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, merek, model, atau plat nomor..." value="{{ $search ?? '' }}">
                        <button class="btn btn-primary text-white" type="submit"><i class="bi bi-search"></i> Cari</button>
                        @if($search ?? false)
                            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary text-white" title="Batal Cari"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">No</th>
                                <th class="text-nowrap">Foto</th>
                                <th class="text-nowrap">Plat Nomor</th>
                                <th class="text-nowrap">Nama & Jenis Mobil</th>
                                <th class="text-nowrap">Harga/Hari</th>
                                <th class="text-nowrap">Harga/Jam</th>
                                <th class="text-nowrap">Status</th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cars as $car)
                            @php
                                $priceHour = $car->price_per_hour ?? ($car->price_per_day / 12);
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + $cars->firstItem() - 1 }}</td>
                                <td>
                                    @if ($car->image_path)
                                        <img src="{{ asset($car->image_path) }}" alt="{{ $car->brand }}" width="100" class="img-thumbnail">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $car->plate_number }}</td>
                                <td>{{ $car->name }} <br><small class="text-muted">{{ $car->type }} | {{ $car->transmission == 'AT' ? 'Otomatis' : 'Manual' }}</small></td>
                                <td>Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($priceHour, 0, ',', '.') }}</td>
                                <td>
                                    @if($car->status == 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($car->status == 'booked')
                                        <span class="badge bg-warning text-dark">Dipesan</span>
                                    @elseif($car->status == 'rented')
                                        <span class="badge bg-info text-dark">Disewa</span>
                                    @elseif($car->status == 'inactive')
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Dalam Perawatan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        @if($car->latestCondition)
                                            <a href="{{ route('admin.car-conditions.show', $car->latestCondition->id) }}" class="btn btn-sm btn-info text-dark fw-bold" title="Lihat Kondisi Awal Mobil"><i class="bi bi-clipboard-check"></i></a>
                                        @else
                                            <a href="{{ route('admin.car-conditions.create', ['car_id' => $car->id]) }}" class="btn btn-sm btn-info text-dark fw-bold" title="Isi Kondisi Awal Mobil"><i class="bi bi-clipboard-plus"></i></a>
                                        @endif
                                        <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-sm btn-warning text-dark fw-bold" title="Edit Mobil"><i class="bi bi-pencil-square"></i></a>
                                        <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus Mobil"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Belum ada data mobil.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Navigasi halaman. -->
                <div class="mt-3">
                    {{ $cars->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
