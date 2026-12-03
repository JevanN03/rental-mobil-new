@extends('layouts.admin')

@section('title', 'Edit Mobil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Data Mobil</h1>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary shadow-sm text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Form Edit Mobil</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <!-- Nama Mobil -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Mobil <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $car->name) }}" placeholder="Contoh: Toyota Avanza" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Merek & Tahun Mobil -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="brand" class="form-label">Merek / Brand <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $car->brand) }}" placeholder="Contoh: Toyota" required>
                            @error('brand')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="year" class="form-label">Tahun Mobil <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', $car->year) }}" placeholder="Contoh: 2024" required>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Jenis Mobil & Warna -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="type" class="form-label">Jenis Mobil <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="" disabled>Pilih Jenis Mobil</option>
                                <option value="SUV" {{ old('type', $car->type) == 'SUV' ? 'selected' : '' }}>SUV</option>
                                <option value="MPV" {{ old('type', $car->type) == 'MPV' ? 'selected' : '' }}>MPV</option>
                                <option value="Sedan" {{ old('type', $car->type) == 'Sedan' ? 'selected' : '' }}>Sedan</option>
                                <option value="Crossover" {{ old('type', $car->type) == 'Crossover' ? 'selected' : '' }}>Crossover</option>
                                <option value="Hatchback" {{ old('type', $car->type) == 'Hatchback' ? 'selected' : '' }}>Hatchback</option>
                                <option value="LCGC" {{ old('type', $car->type) == 'LCGC' ? 'selected' : '' }}>LCGC</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="color" class="form-label">Warna</label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror" id="color" name="color" value="{{ old('color', $car->color) }}" placeholder="Contoh: Putih">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Nomor Plat Kendaraan -->
                    <div class="mb-3">
                        <label for="plate_number" class="form-label">Nomor Plat Kendaraan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('plate_number') is-invalid @enderror" id="plate_number" name="plate_number" value="{{ old('plate_number', $car->plate_number) }}" placeholder="Contoh: DK 1234 AB" required>
                        @error('plate_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Transmisi & Bahan Bakar -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="transmission" class="form-label">Jenis Transmisi <span class="text-danger">*</span></label>
                            <select class="form-select @error('transmission') is-invalid @enderror" id="transmission" name="transmission" required>
                                <option value="" disabled>Pilih Transmisi</option>
                                <option value="AT" {{ old('transmission', $car->transmission) == 'AT' ? 'selected' : '' }}>Otomatis (AT)</option>
                                <option value="MT" {{ old('transmission', $car->transmission) == 'MT' ? 'selected' : '' }}>Manual (MT)</option>
                            </select>
                            @error('transmission')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="fuel_type" class="form-label">Jenis Bahan Bakar <span class="text-danger">*</span></label>
                            <select class="form-select @error('fuel_type') is-invalid @enderror" id="fuel_type" name="fuel_type" required>
                                <option value="" disabled>Pilih Bahan Bakar</option>
                                <option value="Bensin" {{ old('fuel_type', $car->fuel_type) == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                                <option value="Diesel" {{ old('fuel_type', $car->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                            </select>
                            @error('fuel_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Kapasitas Penumpang -->
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Kapasitas Penumpang <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" value="{{ old('capacity', $car->capacity) }}" placeholder="Contoh: 7" min="1" max="20" required>
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga Sewa Per Hari & Per Jam -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="price_per_day" class="form-label">Harga Sewa Per Hari (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control price-format @error('price_per_day') is-invalid @enderror" id="price_per_day" name="price_per_day" value="{{ old('price_per_day', $car->price_per_day ? number_format($car->price_per_day, 0, ',', '.') : '') }}" placeholder="Contoh: 350.000" required>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="price_per_hour" class="form-label">Harga Sewa Per Jam (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control price-format @error('price_per_hour') is-invalid @enderror" id="price_per_hour" name="price_per_hour" value="{{ old('price_per_hour', $car->price_per_hour ? number_format($car->price_per_hour, 0, ',', '.') : '') }}" placeholder="Contoh: 75.000">
                                @error('price_per_hour')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="price_with_driver" class="form-label">Harga Dengan Sopir + BBM (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control price-format @error('price_with_driver') is-invalid @enderror" id="price_with_driver" name="price_with_driver" value="{{ old('price_with_driver', $car->price_with_driver ? number_format($car->price_with_driver, 0, ',', '.') : '') }}" placeholder="Contoh: 550.000">
                                @error('price_with_driver')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Harga sewa per hari sudah termasuk sopir dan BBM.</div>
                        </div>
                    </div>

                    <!-- Status Mobil -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Mobil <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="rented" {{ old('status', $car->status) == 'rented' ? 'selected' : '' }}>Disewa</option>
                            <option value="maintenance" {{ old('status', $car->status) == 'maintenance' ? 'selected' : '' }}>Dalam Perawatan</option>
                            <option value="inactive" {{ old('status', $car->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Foto Mobil -->
                    <div class="mb-4">
                        <label for="image" class="form-label">Foto Mobil @if(!$car->image_path)<span class="text-danger">*</span>@endif</label>
                        @if($car->image_path)
                            <div class="mb-2">
                                <img src="{{ asset($car->image_path) }}" alt="Foto Mobil" class="img-thumbnail" width="150">
                            </div>
                        @endif
                        <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif" @required(!$car->image_path)>
                        <div class="form-text">{{ $car->image_path ? 'Kosongkan jika tetap menggunakan foto mobil yang tersimpan.' : 'Foto mobil belum tersedia. Wajib diunggah.' }} Format: JPG, JPEG, PNG, atau GIF. Maksimal 5 MB.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary" style="background-color: var(--bs-primary) !important;">
                            <i class="bi bi-save me-1"></i> Perbarui Data Mobil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.price-format').forEach(function(input) {
        input.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value) {
                this.value = parseInt(value, 10).toLocaleString('id-ID');
            } else {
                this.value = '';
            }
        });
    });
});
</script>
@endsection
