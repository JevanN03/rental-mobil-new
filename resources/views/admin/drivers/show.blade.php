@extends('layouts.admin')

@section('title', 'Detail Sopir')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Data Sopir</h1>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-warning text-dark fw-bold shadow-sm text-nowrap">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary shadow-sm text-nowrap">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        {{-- Profil sopir. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-dark">Informasi Sopir — {{ $driver->name }}</h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        @if ($driver->image_path)
                            <img src="{{ Str::startsWith($driver->image_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'photo']) : asset($driver->image_path) }}" alt="{{ $driver->name }}" class="img-fluid rounded-circle shadow border" style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center border shadow-sm mx-auto" style="width: 150px; height: 150px;">
                                <i class="bi bi-person-fill text-muted" style="font-size: 5rem;"></i>
                            </div>
                        @endif
                        <div class="mt-2">
                            <span class="fw-bold fs-5 d-block">{{ $driver->name }}</span>
                            @if($driver->status == 'available')
                                <span class="badge bg-success px-3 py-2 mt-1">Tersedia</span>
                            @elseif($driver->status == 'on_duty')
                                <span class="badge bg-warning text-dark px-3 py-2 mt-1">Sedang Jalan</span>
                            @elseif($driver->status == 'booked')
                                <span class="badge bg-info text-dark px-3 py-2 mt-1">Dibooking</span>
                            @else
                                <span class="badge bg-secondary px-3 py-2 mt-1">Tidak Aktif</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-9 border-start-md">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Nama Lengkap</label>
                                <span class="fw-bold fs-6">{{ $driver->name }}</span>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small d-block">No. Handphone</label>
                                <span class="fw-bold fs-6">{{ $driver->phone ?: '-' }}</span>
                            </div>

                            <div class="col-md-12">
                                <label class="text-muted small d-block">Alamat Lengkap</label>
                                <span class="fw-bold fs-6">{{ $driver->address ?: '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dokumen identitas sopir. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Dokumen Sopir (SIM & KTP)</h6>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    {{-- Foto SIM --}}
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light text-center h-100">
                            <h6 class="fw-bold mb-3"><i class="bi bi-card-heading me-1 text-primary"></i> Foto SIM</h6>
                            @if($driver->sim_path)
                                <a href="{{ Str::startsWith($driver->sim_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'sim']) : asset($driver->sim_path) }}" target="_blank" title="Klik untuk membuka ukuran penuh">
                                    <img src="{{ Str::startsWith($driver->sim_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'sim']) : asset($driver->sim_path) }}" alt="SIM {{ $driver->name }}" class="img-fluid rounded shadow-sm border" style="max-height: 220px; object-fit: contain;">
                                </a>
                                <small class="text-muted d-block mt-2">Klik gambar untuk melihat ukuran penuh</small>
                            @else
                                <div class="py-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                                    <span>Foto SIM belum diunggah</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Foto KTP --}}
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light text-center h-100">
                            <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-1 text-info"></i> Foto KTP</h6>
                            @if($driver->ktp_path)
                                <a href="{{ Str::startsWith($driver->ktp_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'ktp']) : asset($driver->ktp_path) }}" target="_blank" title="Klik untuk membuka ukuran penuh">
                                    <img src="{{ Str::startsWith($driver->ktp_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'ktp']) : asset($driver->ktp_path) }}" alt="KTP {{ $driver->name }}" class="img-fluid rounded shadow-sm border" style="max-height: 220px; object-fit: contain;">
                                </a>
                                <small class="text-muted d-block mt-2">Klik gambar untuk melihat ukuran penuh</small>
                            @else
                                <div class="py-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                                    <span>Foto KTP belum diunggah</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
