@extends('layouts.admin')

@section('title', 'Input Kondisi Mobil')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Kondisi Awal Mobil — {{ $car->name }}</h1>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary text-nowrap"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show alert-permanent">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Ringkasan mobil yang diperiksa. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-dark">Informasi Mobil — {{ $car->name }}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3 mb-md-0">
                        @if ($car->image_path)
                            <img src="{{ asset($car->image_path) }}" class="img-fluid rounded shadow-sm" alt="{{ $car->name }}">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 120px;">
                                <i class="bi bi-car-front text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <span class="text-muted small">Nama Mobil</span>
                                <div class="fw-bold">{{ $car->name }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted small">Plat Nomor</span>
                                <div class="fw-bold">{{ $car->plate_number }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted small">Merek / Model</span>
                                <div class="fw-bold">{{ $car->brand }} {{ $car->model }}</div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted small">Status</span>
                                <div class="fw-bold">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulir inspeksi mobil. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-camera me-1"></i> Foto Kondisi Awal Terkategori</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.car-conditions.store') }}" method="POST" enctype="multipart/form-data" data-condition-form>
                    @csrf
                    <input type="hidden" name="car_id" value="{{ $car->id }}">

                    <p class="text-muted small mb-4">
                        Wajib unggah minimal satu foto untuk setiap kategori: Eksterior, Interior, Ban &amp; Velg, dan Mesin. Format JPG, JPEG, atau PNG, maksimal 5.120 KB per foto.
                    </p>

                    @php
                        $categories = [
                            'eksterior' => ['label' => 'Eksterior', 'icon' => 'bi-car-front', 'badge' => 'bg-primary'],
                            'interior' => ['label' => 'Interior', 'icon' => 'bi-ev-front', 'badge' => 'bg-info text-dark'],
                            'ban' => ['label' => 'Ban & Velg', 'icon' => 'bi-circle', 'badge' => 'bg-warning text-dark'],
                            'mesin' => ['label' => 'Mesin', 'icon' => 'bi-gear', 'badge' => 'bg-danger'],
                        ];
                    @endphp

                    <div class="row g-4">
                        @foreach($categories as $catKey => $catData)
                        <div class="col-12">
                            <div class="card border rounded-3 shadow-sm">
                                <div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi {{ $catData['icon'] }} me-2 text-primary"></i> Foto Kategori {{ $catData['label'] }}
                                    </h6>
                                    <span class="badge {{ $catData['badge'] }} px-2 py-1">{{ strtoupper($catKey) }}</span>
                                </div>
                                <div class="card-body" data-photo-category="{{ $catKey }}" data-photo-label="{{ $catData['label'] }}">
                                    <p class="small text-muted">Minimal satu foto wajib diisi.</p>
                                    <div id="photo-container-{{ $catKey }}">
                                        <div class="photo-entry mb-3 p-3 bg-light rounded border">
                                            <div class="row align-items-center g-2">
                                                <div class="col-md-5">
                                                    <label class="form-label small fw-bold mb-1">Unggah Foto {{ $catData['label'] }}</label>
                                                    <input type="file" class="form-control" name="photos[{{ $catKey }}][]" accept="image/jpeg,image/png,image/jpg">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Catatan Foto (Opsional)</label>
                                                    <input type="text" class="form-control" name="captions[{{ $catKey }}][]" placeholder="Contoh: Baret tipis di bumper depan kanan">
                                                </div>
                                                <div class="col-md-1 text-end mt-3 mt-md-0">
                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" style="display: none;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-add-photo" data-category="{{ $catKey }}" data-label="{{ $catData['label'] }}">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Foto {{ $catData['label'] }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i> Simpan Kondisi Awal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tambahkan baris unggahan ke kategori yang dipilih.
    document.querySelectorAll('.btn-add-photo').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const cat = this.getAttribute('data-category');
            const label = this.getAttribute('data-label');
            const container = document.getElementById('photo-container-' + cat);

            const newRow = document.createElement('div');
            newRow.className = 'photo-entry mb-3 p-3 bg-light rounded border';
            newRow.innerHTML = `
                <div class="row align-items-center g-2">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold mb-1">Unggah Foto ${label}</label>
                        <input type="file" class="form-control" name="photos[${cat}][]" accept="image/jpeg,image/png,image/jpg">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Catatan Foto (Opsional)</label>
                        <input type="text" class="form-control" name="captions[${cat}][]" placeholder="Contoh: Baret tipis di bumper depan kanan">
                    </div>
                    <div class="col-md-1 text-end mt-3 mt-md-0">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(newRow);
            updateRemoveButtons(container);
        });
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-row')) {
            const row = e.target.closest('.photo-entry');
            const container = row.parentElement;
            row.remove();
            updateRemoveButtons(container);
        }
    });

    function updateRemoveButtons(container) {
        const rows = container.querySelectorAll('.photo-entry');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.btn-remove-row');
            if (removeBtn) {
                removeBtn.style.display = rows.length > 1 ? 'inline-block' : 'none';
            }
        });
    }
});
</script>
@include('admin.car-conditions.partials.photo-validation')
@endsection
