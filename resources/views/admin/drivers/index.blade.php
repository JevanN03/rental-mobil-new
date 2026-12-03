@extends('layouts.admin')

@section('title', 'Manajemen Sopir')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Sopir</h1>
            <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary shadow-sm text-nowrap">
                <i class="bi bi-plus-circle me-1"></i> Tambah Sopir Baru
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
                <h6 class="m-0 font-weight-bold text-dark">Daftar Sopir</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.drivers.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau no. HP sopir..." value="{{ $search ?? '' }}">
                        <button class="btn btn-primary text-white" type="submit"><i class="bi bi-search"></i> Cari</button>
                        @if($search ?? false)
                            <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary text-white" title="Batal Cari"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">No</th>
                                <th class="text-nowrap">Foto</th>
                                <th class="text-nowrap">Nama Sopir</th>
                                <th class="text-nowrap">No. Handphone</th>
                                <th class="text-nowrap">Alamat</th>
                                <th class="text-nowrap">Foto SIM</th>
                                <th class="text-nowrap">Foto KTP</th>
                                <th class="text-nowrap">Status</th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($drivers as $driver)
                            <tr>
                                <td>{{ $loop->iteration + $drivers->firstItem() - 1 }}</td>
                                <td>
                                    @if ($driver->image_path)
                                        <img src="{{ Str::startsWith($driver->image_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'photo']) : asset($driver->image_path) }}" alt="{{ $driver->name }}" width="60" height="60" style="object-fit: cover;" class="img-thumbnail rounded-circle">
                                    @else
                                        <i class="bi bi-person-circle fs-1 text-muted"></i>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $driver->name }}</td>
                                <td>{{ $driver->phone ?: '-' }}</td>
                                <td>{{ $driver->address ?: '-' }}</td>
                                <td>
                                    @if($driver->sim_path)
                                        <a href="{{ Str::startsWith($driver->sim_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'sim']) : asset($driver->sim_path) }}" target="_blank" title="Klik untuk lihat foto SIM">
                                            <img src="{{ Str::startsWith($driver->sim_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'sim']) : asset($driver->sim_path) }}" alt="SIM {{ $driver->name }}" width="70" height="45" style="object-fit: cover;" class="img-thumbnail rounded border-primary shadow-sm">
                                        </a>
                                    @else
                                        <span class="badge bg-light text-muted border">Belum Ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if($driver->ktp_path)
                                        <a href="{{ Str::startsWith($driver->ktp_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'ktp']) : asset($driver->ktp_path) }}" target="_blank" title="Klik untuk lihat foto KTP">
                                            <img src="{{ Str::startsWith($driver->ktp_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'ktp']) : asset($driver->ktp_path) }}" alt="KTP {{ $driver->name }}" width="70" height="45" style="object-fit: cover;" class="img-thumbnail rounded border-info shadow-sm">
                                        </a>
                                    @else
                                        <span class="badge bg-light text-muted border">Belum Ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if($driver->status == 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($driver->status == 'on_duty')
                                        <span class="badge bg-warning text-dark">Sedang Jalan</span>
                                    @elseif($driver->status == 'booked')
                                        <span class="badge bg-info text-dark">Dibooking</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <a href="{{ route('admin.drivers.show', $driver) }}" class="btn btn-sm btn-primary text-white" title="Detail Sopir"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-sm btn-warning text-dark fw-bold" title="Edit Sopir"><i class="bi bi-pencil-square"></i></a>
                                        <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sopir ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus Sopir"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">Belum ada data sopir.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Navigasi halaman. -->
                <div class="mt-3">
                    {{ $drivers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
