@extends('layouts.admin')

@section('title', 'Edit Sopir')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Data Sopir</h1>
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary shadow-sm text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Form Edit Data Sopir</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.drivers.update', $driver) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $driver->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label for="phone" class="form-label fw-bold">No. Handphone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $driver->phone) }}">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="available" {{ old('status', $driver->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="booked" {{ old('status', $driver->status) == 'booked' ? 'selected' : '' }}>Dibooking (Belum Jalan)</option>
                                <option value="on_duty" {{ old('status', $driver->status) == 'on_duty' ? 'selected' : '' }}>Bertugas / Sedang Jalan</option>
                                <option value="inactive" {{ old('status', $driver->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address', $driver->address) }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image_path" class="form-label fw-bold">Foto Sopir @if(!$driver->image_path)<span class="text-danger">*</span>@endif</label>
                        @if($driver->image_path)
                            <div class="mb-2">
                                <img src="{{ Str::startsWith($driver->image_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'photo']) : asset($driver->image_path) }}" alt="Foto Sopir" width="100" class="img-thumbnail rounded">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image_path') is-invalid @enderror" id="image_path" name="image_path" accept="image/jpeg,image/png" @required(!$driver->image_path)>
                        <div class="form-text">{{ $driver->image_path ? 'Kosongkan jika tetap menggunakan foto sopir yang tersimpan.' : 'Foto sopir belum tersedia. Wajib diunggah.' }} Foto ditampilkan kepada penyewa saat memilih sopir. Format: JPG, JPEG, atau PNG. Maksimal 5 MB.</div>
                        @error('image_path') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="sim_path" class="form-label fw-bold">Foto SIM @if(!$driver->sim_path)<span class="text-danger">*</span>@endif</label>
                            @if($driver->sim_path)
                                <div class="mb-2">
                                    <a href="{{ Str::startsWith($driver->sim_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'sim']) : asset($driver->sim_path) }}" target="_blank">
                                        <img src="{{ Str::startsWith($driver->sim_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'sim']) : asset($driver->sim_path) }}" alt="Foto SIM" width="120" class="img-thumbnail rounded">
                                    </a>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('sim_path') is-invalid @enderror" id="sim_path" name="sim_path" accept="image/jpeg,image/png" @required(!$driver->sim_path)>
                            <div class="form-text">{{ $driver->sim_path ? 'Kosongkan jika tetap menggunakan SIM yang tersimpan.' : 'Foto SIM belum tersedia. Wajib diunggah.' }}</div>
                            <div class="form-text">Format: jpeg, png, jpg. Max: 5MB.</div>
                            @error('sim_path') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="ktp_path" class="form-label fw-bold">Foto KTP @if(!$driver->ktp_path)<span class="text-danger">*</span>@endif</label>
                            @if($driver->ktp_path)
                                <div class="mb-2">
                                    <a href="{{ Str::startsWith($driver->ktp_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'ktp']) : asset($driver->ktp_path) }}" target="_blank">
                                        <img src="{{ Str::startsWith($driver->ktp_path, 'driver_docs/') ? route('admin.driver-doc.show', [$driver, 'ktp']) : asset($driver->ktp_path) }}" alt="Foto KTP" width="120" class="img-thumbnail rounded">
                                    </a>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('ktp_path') is-invalid @enderror" id="ktp_path" name="ktp_path" accept="image/jpeg,image/png" @required(!$driver->ktp_path)>
                            <div class="form-text">{{ $driver->ktp_path ? 'Kosongkan jika tetap menggunakan KTP yang tersimpan.' : 'Foto KTP belum tersedia. Wajib diunggah.' }}</div>
                            <div class="form-text">Format: jpeg, png, jpg. Max: 5MB.</div>
                            @error('ktp_path') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
