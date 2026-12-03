@extends('layouts.admin')

@section('title', 'Edit Kondisi Mobil')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Kondisi Awal Mobil</h1>
            <a href="{{ route('admin.car-conditions.show', $car_condition->id) }}" class="btn btn-secondary text-nowrap"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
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

        {{-- Informasi mobil. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-dark">Mobil — {{ $car_condition->car->name }} ({{ $car_condition->car->plate_number }})</h6>
            </div>
        </div>

        {{-- Formulir perubahan data. --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Edit Foto Kondisi Terkategori & Catatan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.car-conditions.update', $car_condition->id) }}" method="POST" enctype="multipart/form-data" data-condition-form>
                    @csrf
                    @method('PUT')

                    <p class="text-muted small mb-4">Setiap kategori wajib memiliki minimal satu foto. Foto yang sudah tersimpan tetap dihitung, sehingga tidak perlu diunggah ulang. Untuk mengganti foto terakhir, unggah dan simpan foto pengganti terlebih dahulu, lalu hapus foto lama. Format JPG, JPEG, atau PNG, maksimal 5.120 KB per foto. Catatan tetap opsional; jelaskan kerusakan yang terlihat.</p>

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
                        @php
                            $existingPhotos = $car_condition->photosByCategory($catKey);
                        @endphp
                        <div class="col-12">
                            <div class="card border rounded-3 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi {{ $catData['icon'] }} me-2 text-primary"></i> Kategori {{ $catData['label'] }}
                                    </h6>
                                </div>
                                <div class="card-body" data-photo-category="{{ $catKey }}" data-photo-label="{{ $catData['label'] }}">
                                    <p class="small text-muted">Minimal satu foto wajib tersedia dalam kategori ini.</p>

                                    {{-- Foto yang sudah tersimpan. --}}
                                    @if($existingPhotos->count() > 0)
                                    <h6 class="fw-bold small text-muted mb-3"><i class="bi bi-images me-1"></i> Foto {{ $catData['label'] }} yang Sudah Ada</h6>
                                    <div class="row g-3 mb-4">
                                        @foreach($existingPhotos as $photo)
                                        <div class="col-12 col-sm-6 col-md-4 photo-item" id="photo-card-{{ $photo->id }}">
                                            <div class="card h-100 shadow-sm border">
                                                <a href="{{ route('car-condition-photo.show', $photo->id) }}" target="_blank">
                                                    <img src="{{ route('car-condition-photo.show', $photo->id) }}" class="card-img-top" alt="{{ $photo->caption ?? 'Foto' }}" style="height: 140px; object-fit: cover;">
                                                </a>
                                                <div class="card-body p-2 d-flex flex-column justify-content-between">
                                                    <div class="mb-2">
                                                        <label class="form-label small fw-bold mb-1">Catatan Foto</label>
                                                        <input type="text" class="form-control form-control-sm" name="existing_captions[{{ $photo->id }}]" value="{{ $photo->caption }}" placeholder="Catatan foto">
                                                    </div>
                                                    <button type="button" class="btn btn-danger btn-sm w-100 btn-delete-direct" data-id="{{ $photo->id }}" data-url="{{ route('admin.car-condition-photos.destroy', $photo->id) }}">
                                                        <i class="bi bi-trash me-1"></i> Hapus Foto
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif

                                    {{-- Unggah foto tambahan. --}}
                                    <h6 class="fw-bold small text-muted mb-3"><i class="bi bi-plus-circle me-1"></i> Tambah Foto Baru {{ $catData['label'] }}</h6>
                                    <div id="photo-container-{{ $catKey }}">
                                        <div class="photo-entry mb-3 p-3 bg-light rounded border">
                                            <div class="row align-items-center g-2">
                                                <div class="col-md-5">
                                                    <label class="form-label small fw-bold mb-1">Pilih File Foto Baru</label>
                                                    <input type="file" class="form-control" name="photos[{{ $catKey }}][]" accept="image/jpeg,image/png,image/jpg">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Catatan Foto Baru (Opsional)</label>
                                                    <input type="text" class="form-control" name="captions[{{ $catKey }}][]" placeholder="Catatan foto...">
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
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Baris Foto {{ $catData['label'] }} Baru
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = '{{ csrf_token() }}';

    // Hapus foto tersimpan melalui permintaan AJAX.
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-delete-direct');
        if (!btn) return;

        const photoId = btn.getAttribute('data-id');
        const deleteUrl = btn.getAttribute('data-url');
        const card = document.getElementById('photo-card-' + photoId);

        if (!confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
            return;
        }

        btn.disabled = true;

        fetch(deleteUrl, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (card) {
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        card.remove();
                    }, 300);
                }
            } else {
                alert(data.message || 'Gagal menghapus foto.');
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus foto.');
            btn.disabled = false;
        });
    });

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
                        <label class="form-label small fw-bold mb-1">Pilih File Foto Baru</label>
                        <input type="file" class="form-control" name="photos[${cat}][]" accept="image/jpeg,image/png,image/jpg">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold mb-1">Catatan Foto Baru (Opsional)</label>
                        <input type="text" class="form-control" name="captions[${cat}][]" placeholder="Catatan foto...">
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
