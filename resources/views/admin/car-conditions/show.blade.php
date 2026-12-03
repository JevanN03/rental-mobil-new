@extends('layouts.admin')

@section('title', 'Detail Kondisi Mobil')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Kondisi Awal Mobil</h1>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.car-conditions.edit', $car_condition->id) }}" class="btn btn-warning text-nowrap"><i class="bi bi-pencil me-1"></i> Edit</a>
                <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary text-nowrap"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-permanent">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Informasi mobil. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-dark">Mobil — {{ $car_condition->car->name }}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <span class="text-muted small">Nama Mobil</span>
                        <div class="fw-bold">{{ $car_condition->car->name }}</div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="text-muted small">Plat Nomor</span>
                        <div class="fw-bold">{{ $car_condition->car->plate_number }}</div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="text-muted small">Merek / Model</span>
                        <div class="fw-bold">{{ $car_condition->car->brand }} {{ $car_condition->car->model }}</div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span class="text-muted small">Diinspeksi / Terakhir Diperbarui</span>
                        <div class="fw-bold">{{ ($car_condition->updated_at ?? $car_condition->created_at)->format('d M Y, H:i') }} WITA</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Foto inspeksi menurut kategori. --}}
        @php
            $categories = [
                'eksterior' => ['label' => 'Eksterior', 'icon' => 'bi-car-front', 'badge' => 'bg-primary'],
                'interior' => ['label' => 'Interior', 'icon' => 'bi-ev-front', 'badge' => 'bg-info text-dark'],
                'ban' => ['label' => 'Ban & Velg', 'icon' => 'bi-circle', 'badge' => 'bg-warning text-dark'],
                'mesin' => ['label' => 'Mesin', 'icon' => 'bi-gear', 'badge' => 'bg-danger'],
            ];
        @endphp

        <div class="row g-4 mb-4">
            @foreach($categories as $catKey => $catData)
            @php
                $catPhotos = $car_condition->photosByCategory($catKey);
            @endphp
            <div class="col-md-6">
                <div class="card shadow-sm h-100 border rounded-3">
                    <div class="card-header bg-light py-3">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="bi {{ $catData['icon'] }} me-2 text-primary"></i> {{ $catData['label'] }}
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($catPhotos->count() > 0)
                        <div class="row g-3">
                            @foreach($catPhotos as $photo)
                            <div class="col-12">
                                <div class="card border bg-light shadow-sm">
                                    <div class="row g-0 align-items-center">
                                        <div class="col-sm-5">
                                            <a href="{{ route('car-condition-photo.show', $photo->id) }}" target="_blank">
                                                <img src="{{ route('car-condition-photo.show', $photo->id) }}" class="img-fluid rounded-start w-100" alt="{{ $photo->caption ?? 'Foto kondisi' }}" style="height: 120px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="card-body p-2">
                                                <span class="text-muted small d-block mb-1"><i class="bi bi-pencil-square me-1"></i> Catatan Admin:</span>
                                                @if($photo->caption)
                                                    <p class="card-text small text-dark fw-medium mb-0">{{ $photo->caption }}</p>
                                                @else
                                                    <p class="card-text small text-muted fst-italic mb-0">Tidak ada catatan khusus.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center text-muted py-4 small">
                            <i class="bi bi-image me-1"></i> Belum didokumentasikan. Lengkapi minimal satu foto {{ $catData['label'] }} melalui Edit.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
