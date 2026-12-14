@extends('layouts.app')

@section('title', 'Sewa ' . ($car->brand ?? '') . ' ' . ($car->name ?? 'Mobil'))

@section('content')
<div class="bg-light py-5" style="background-color: #f8f9fa !important;">
    <div class="container" id="order-form-container"
         data-price-day="{{ $car->price_per_day ?? 0 }}"
         data-price-hour="{{ $car->price_per_hour ?? 0 }}"
         data-price-with-driver="{{ $car->price_with_driver ?? 0 }}"
         data-profile-update-url="{{ route('profile.update.ajax') }}"
         data-csrf-token="{{ csrf_token() }}"
         data-old-driver-id="{{ old('driver_id', isset($prefill) ? $prefill->driver_id : '') }}">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #1a1d20;">
                    <i class="bi {{ isset($extendOrder) ? 'bi-clock-history' : 'bi-clipboard-check' }} me-2 text-primary"></i> 
                    {{ isset($extendOrder) ? 'Perpanjangan Sewa' : 'Formulir Penyewaan' }}
                </h2>
                <p class="mb-0" style="color: #6c757d;">
                    {{ isset($extendOrder) ? 'Lengkapi formulir di bawah ini untuk memperpanjang waktu sewa Anda.' : 'Lengkapi formulir di bawah ini untuk melakukan penyewaan kendaraan.' }}
                </p>
            </div>
            <div>
                <a href="{{ isset($extendOrder) ? route('orders.index') : route('cars.index') }}" class="btn btn-secondary text-white btn-sm rounded-3">
                    <i class="bi bi-arrow-left me-1"></i> {{ isset($extendOrder) ? 'Kembali ke Riwayat' : 'Kembali ke Mobil' }}
                </a>
            </div>
        </div>

        <div class="alert alert-primary border border-primary border-opacity-25 rounded-3 shadow-sm p-3 mb-4 d-flex align-items-center alert-permanent">
            <i class="bi bi-info-circle-fill fs-4 text-primary me-3" style="flex-shrink: 0;"></i>
            <div>
                <strong class="text-primary d-block mb-1">Pemberitahuan Penting</strong>
                <span class="text-dark opacity-75 small">
                    {{ isset($extendOrder) ? 'Mohon pastikan waktu & durasi perpanjangan sewa sudah benar.' : 'Mohon pastikan seluruh data pada formulir ini sudah benar demi menghindari kesalahan pemrosesan penyewaan.' }}
                </span>
            </div>
        </div>



        <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" id="bookingForm">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">
            @isset($extendOrder)
                <input type="hidden" name="extend_from_id" value="{{ $extendOrder->id }}">
                @if($extendOrder->service_type == 'dengan_sopir')
                    <input type="hidden" name="extend_driver_id" value="{{ $extendOrder->driver_id }}">
                @endif
            @endisset

            <div class="row g-4">
                <!-- Kolom formulir penyewaan -->
                <div class="col-lg-8">

                    <!-- Data penyewa -->
                    <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
                                <div>
                                    <h5 class="fw-bold mb-0"><i class="bi bi-person-fill text-primary me-2"></i>Data Penyewa</h5>
                                    <p class="small mb-0 mt-1" style="color: #6c757d;">Pastikan data sudah sesuai dengan kartu identitas</p>
                                </div>
                                @if(!isset($extendOrder))
                                <div class="d-flex flex-wrap gap-2 flex-shrink-0 mt-1 mt-md-0">
                                    <button type="button" id="btnEditData" class="btn btn-sm btn-primary rounded-3 px-3 text-nowrap"><i class="bi bi-pencil-square me-1"></i> Edit Data</button>
                                    <button type="button" id="btnBatalEdit" class="btn btn-sm btn-secondary text-white rounded-3 px-3 text-nowrap d-none"><i class="bi bi-x-lg me-1"></i> Batal</button>
                                    <button type="button" id="btnSelesaiEdit" class="btn btn-sm btn-primary rounded-3 px-3 text-nowrap d-none"><i class="bi bi-check-lg me-1"></i> Selesai</button>
                                </div>
                                @endif
                            </div>

                            <div class="row g-4 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-person-fill me-1 text-primary text-opacity-75"></i>Nama Lengkap</label>
                                    <input type="text" id="editName" name="edit_name" class="form-control form-control-lg fs-6 bg-light border-0 editable-field px-3" value="{{ auth()->user()->name }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-envelope-fill me-1 text-primary text-opacity-75"></i>Email</label>
                                    <input type="email" id="editEmail" name="edit_email" class="form-control form-control-lg fs-6 bg-light border-0 editable-field px-3" value="{{ auth()->user()->email }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-telephone-fill me-1 text-primary text-opacity-75"></i>No. Telepon / WhatsApp</label>
                                    <input type="text" id="editPhone" name="edit_phone" class="form-control form-control-lg fs-6 bg-light border-0 editable-field px-3" value="{{ auth()->user()->phone ?? '' }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-calendar-event-fill me-1 text-primary text-opacity-75"></i>Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" class="form-control form-control-lg fs-6 shadow-sm border-light-subtle px-3 {{ isset($extendOrder) ? 'bg-light' : '' }}" value="{{ old('birth_date', isset($extendOrder) ? \Carbon\Carbon::parse($extendOrder->birth_date)->format('Y-m-d') : (isset($prefill) && $prefill->birth_date ? \Carbon\Carbon::parse($prefill->birth_date)->format('Y-m-d') : '')) }}" {{ isset($extendOrder) ? 'readonly' : '' }} required>
                                    @error('birth_date')
                                        <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-geo-alt-fill me-1 text-primary text-opacity-75"></i>Alamat Lengkap</label>
                                    <textarea id="editAddress" name="address" class="form-control shadow-sm bg-light border-0 editable-field px-3 py-2" rows="2" placeholder="Belum ada alamat, silakan Edit Data" readonly required>{{ old('address', isset($prefill) ? $prefill->address : auth()->user()->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rincian kendaraan dan layanan -->
                    <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="bi bi-car-front-fill text-primary me-2"></i>Detail Kendaraan & Layanan</h5>

                            <div class="row align-items-center mb-4">
                                <div class="col-md-7">
                                    <h4 class="fw-bold mb-1 text-dark">{{ $car->name }}</h4>
                                    <p class="mb-0" style="color: #6c757d;">{{ $car->brand }} <span class="badge ms-2" style="background-color: #0d6efd; color: #ffffff;">{{ $car->type }}</span></p>
                                </div>
                                <div class="col-md-5 text-md-end mt-3 mt-md-0">
                                    <div class="d-inline-block bg-light border rounded-3 px-4 py-2">
                                        <span class="d-block small fw-semibold mb-1" style="color: #6c757d;">Plat Nomor</span>
                                        <span class="fs-5 fw-bold text-dark">{{ $car->plate_number }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <!-- Spesifikasi kendaraan -->
                                <div class="col-6 col-md-3">
                                    <div class="d-flex align-items-center p-2 p-sm-3 h-100 border border-light-subtle rounded-3 bg-light bg-opacity-50">
                                        <i class="bi bi-palette text-primary fs-4 me-2 me-sm-3 flex-shrink-0"></i>
                                        <div class="overflow-hidden">
                                            <small class="d-block text-muted fw-semibold" style="font-size: 0.75rem;">Warna</small>
                                            <span class="fw-bold text-dark text-break">{{ $car->color }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex align-items-center p-2 p-sm-3 h-100 border border-light-subtle rounded-3 bg-light bg-opacity-50">
                                        <i class="bi bi-gear text-primary fs-4 me-2 me-sm-3 flex-shrink-0"></i>
                                        <div class="overflow-hidden">
                                            <small class="d-block text-muted fw-semibold" style="font-size: 0.75rem;">Transmisi</small>
                                            <span class="fw-bold text-dark">{{ strtoupper($car->transmission) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex align-items-center p-2 p-sm-3 h-100 border border-light-subtle rounded-3 bg-light bg-opacity-50">
                                        <i class="bi bi-fuel-pump text-primary fs-4 me-2 me-sm-3 flex-shrink-0"></i>
                                        <div class="overflow-hidden">
                                            <small class="d-block text-muted fw-semibold" style="font-size: 0.75rem;">Bahan Bakar</small>
                                            <span class="fw-bold text-dark">{{ ucfirst($car->fuel_type) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex align-items-center p-2 p-sm-3 h-100 border border-light-subtle rounded-3 bg-light bg-opacity-50">
                                        <i class="bi bi-people text-primary fs-4 me-2 me-sm-3 flex-shrink-0"></i>
                                        <div class="overflow-hidden">
                                            <small class="d-block text-muted fw-semibold" style="font-size: 0.75rem;">Kapasitas</small>
                                            <span class="fw-bold text-dark">{{ $car->capacity }} Kursi</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <label class="form-label fw-semibold small" style="color: #333;">Jenis Layanan <span class="text-danger">*</span></label>
                            <div class="row g-3 mt-1">
                                @php
                                    $defaultSvc = isset($extendOrder) ? $extendOrder->service_type : old('service_type', isset($prefill) ? $prefill->service_type : 'lepas_kunci');
                                    $isExtend = isset($extendOrder);
                                @endphp
                                <div class="col-md-6">
                                    <div class="form-check border rounded-3 p-3 ps-5 h-100 {{ $defaultSvc === 'lepas_kunci' ? 'border-primary bg-primary bg-opacity-10' : '' }}" id="serviceCard1" style="{{ $isExtend && $defaultSvc !== 'lepas_kunci' ? 'opacity:0.5; pointer-events:none;' : '' }}">
                                        <input class="form-check-input" type="radio" name="service_type" id="service_lepas_kunci" value="lepas_kunci" {{ $defaultSvc === 'lepas_kunci' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold d-block" for="service_lepas_kunci">
                                            <i class="bi bi-key-fill me-1"></i> Lepas Kunci (Tanpa Sopir)
                                        </label>
                                        <small style="color: #6c757d;">Anda menyetir sendiri</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check border rounded-3 p-3 ps-5 h-100 {{ $defaultSvc === 'dengan_sopir' ? 'border-primary bg-primary bg-opacity-10' : '' }}" id="serviceCard2" style="{{ $isExtend && $defaultSvc !== 'dengan_sopir' ? 'opacity:0.5; pointer-events:none;' : '' }}">
                                        <input class="form-check-input" type="radio" name="service_type" id="service_dengan_sopir" value="dengan_sopir" {{ $defaultSvc === 'dengan_sopir' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold d-block" for="service_dengan_sopir">
                                            <i class="bi bi-person-badge-fill me-1"></i> Dengan Sopir
                                        </label>
                                        <small style="color: #6c757d;">Sopir profesional kami</small>
                                    </div>
                                </div>
                            </div>


                            <!-- Pemberitahuan khusus layanan lepas kunci -->
                            <div id="lepasKunciAlert" class="alert alert-info alert-permanent mt-4 mb-0 rounded-3 d-flex align-items-start {{ old('service_type', isset($prefill) ? $prefill->service_type : 'lepas_kunci') === 'lepas_kunci' ? '' : 'd-none' }}">
                                <i class="bi bi-info-circle-fill me-3 fs-5 mt-1"></i>
                                <div>
                                    <strong>Informasi Lepas Kunci:</strong><br>
                                    Penyewa wajib mengambil dan mengembalikan unit di kantor kami:<br>
                                    <strong>Jl. Kusuma Bangsa No. 53 X, Denpasar.</strong>
                                </div>
                            </div>

                            <!-- Pemberitahuan khusus layanan dengan sopir -->
                            <div id="denganSopirAlert" class="alert alert-info alert-permanent mt-4 mb-0 rounded-3 d-flex align-items-start {{ old('service_type', isset($prefill) ? $prefill->service_type : 'lepas_kunci') === 'dengan_sopir' ? '' : 'd-none' }}">
                                <i class="bi bi-info-circle-fill me-3 fs-5 mt-1"></i>
                                <div>
                                    <strong>Informasi Dengan Sopir:</strong><br>
                                    Harga pilihan ini sudah termasuk BBM
                                </div>
                            </div>

                            <!-- Kolom tambahan untuk layanan dengan sopir -->
                            <div id="denganSopirFields" style="{{ old('service_type', isset($prefill) ? $prefill->service_type : '') === 'dengan_sopir' ? '' : 'display: none;' }}">
                                <div class="row g-4 mt-2">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-geo-alt-fill me-1 text-primary text-opacity-75"></i>Lokasi Penjemputan <span class="text-danger">*</span></label>
                                        @php
                                            $defaultPickup = isset($extendOrder) ? $extendOrder->pickup_location : old('pickup_location', isset($prefill) ? $prefill->pickup_location : '');
                                        @endphp
                                        <textarea name="pickup_location" id="pickup_location" class="form-control shadow-sm border-light-subtle @error('pickup_location') is-invalid @enderror px-3 py-2" rows="2" placeholder="Contoh: Alamat Lengkap atau Link Google Map" {{ isset($extendOrder) ? 'readonly' : '' }}>{{ $defaultPickup }}</textarea>
                                        @error('pickup_location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small" style="color: #333;"><i class="bi bi-person-badge-fill me-1 text-primary text-opacity-75"></i>Pilih Sopir <span class="text-danger">*</span></label>
                                        <div>
                                            @php
                                                $defaultDriverId = isset($extendOrder) ? $extendOrder->driver_id : old('driver_id', isset($prefill) ? $prefill->driver_id : null);
                                                $driverDisabledAttr = isset($extendOrder) ? 'disabled style="pointer-events:none; background-color:#e9ecef!important;"' : '';
                                                $isDriverSet = isset($extendOrder) && $extendOrder->driver_id;
                                            @endphp
                                            <div class="dropdown w-100 position-relative">
                                                <button class="btn btn-light border w-100 text-start d-flex justify-content-between align-items-center bg-white shadow-sm border-light-subtle px-3 py-2 @error('driver_id') is-invalid @enderror" type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" id="driverDropdownBtn" {!! $driverDisabledAttr !!} style="min-height: 58px;">
                                                    <div class="d-flex align-items-center" id="driverDropdownSelected">
                                                        @if($defaultDriverId)
                                                            @php
                                                                $selectedDriver = $drivers->firstWhere('id', $defaultDriverId);
                                                            @endphp
                                                            @if($selectedDriver)
                                                                @if($selectedDriver->image_path)
                                                                    <img src="{{ asset($selectedDriver->image_path) }}" alt="{{ $selectedDriver->name }}" class="rounded-circle me-3" style="width: 35px; height: 35px; object-fit: cover;" id="driverDropdownSelectedImg">
                                                                @else
                                                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;" id="driverDropdownSelectedImgFallback">
                                                                        <i class="bi bi-person-fill"></i>
                                                                    </div>
                                                                @endif
                                                                <div id="driverDropdownSelectedInfo">
                                                                    <span class="d-block fw-bold text-dark fs-6">{{ $selectedDriver->name }}</span>
                                                                    <span class="d-block small text-muted" style="font-size: 0.75rem;"><i class="bi bi-telephone-fill me-1"></i>{{ $selectedDriver->phone }}</span>
                                                                </div>
                                                            @else
                                                                <span id="driverDropdownText" class="text-muted fs-6">-- Pilih Sopir Profesional Kami --</span>
                                                            @endif
                                                        @else
                                                            <span id="driverDropdownText" class="text-muted fs-6">-- Pilih Sopir Profesional Kami --</span>
                                                        @endif
                                                    </div>
                                                    @if(!isset($extendOrder))
                                                        <i class="bi bi-chevron-down ms-2" style="color: #6c757d;"></i>
                                                    @endif
                                                 </button>
                                                <ul class="dropdown-menu w-100 shadow-sm border border-light-subtle rounded-3 p-2 select-dropdown-menu" style="max-height: 280px; overflow-y: auto; z-index: 1000; position: absolute !important; top: 100% !important; left: 0 !important; margin-top: 0.5rem !important;">
                                                    @foreach($drivers as $driver)
                                                        <li>
                                                            <a class="dropdown-item py-2 px-3 rounded-3 mb-1 driver-option {{ $defaultDriverId == $driver->id ? 'bg-primary text-white' : '' }}" href="#" 
                                                               data-value="{{ $driver->id }}" 
                                                               data-name="{{ $driver->name }}" 
                                                               data-phone="{{ $driver->phone }}" 
                                                               data-image="{{ $driver->image_path ? asset($driver->image_path) : '' }}">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="me-3" style="flex-shrink: 0;">
                                                                        @if($driver->image_path)
                                                                            <img src="{{ asset($driver->image_path) }}" alt="{{ $driver->name }}" class="rounded-circle {{ $defaultDriverId == $driver->id ? 'border border-2 border-white' : '' }}" style="width: 35px; height: 35px; object-fit: cover;">
                                                                        @else
                                                                            <div class="{{ $defaultDriverId == $driver->id ? 'bg-white text-primary' : 'bg-primary bg-opacity-10 text-primary' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                                                <i class="bi bi-person-fill"></i>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div>
                                                                        <span class="d-block fw-bold {{ $defaultDriverId == $driver->id ? 'text-white' : 'text-dark' }}">{{ $driver->name }}</span>
                                                                        <span class="d-block small" style="color: {{ $defaultDriverId == $driver->id ? 'rgba(255,255,255,0.5)' : '#6c757d' }};"><i class="bi bi-telephone-fill me-1"></i>{{ $driver->phone }}</span>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <input type="hidden" name="driver_id" id="hidden_driver_id" value="{{ $defaultDriverId }}">
                                        </div>
                                        @error('driver_id')
                                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kondisi awal mobil -->
                    @if($car->latestCondition)
                    <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-1"><i class="bi bi-clipboard-check text-primary me-2"></i>Kondisi Awal Mobil</h5>
                            <p class="small mb-4" style="color: #6c757d;">Berikut adalah foto dan catatan inspeksi kondisi mobil dari tim kami. Harap periksa foto per kategori sebelum melanjutkan.</p>

                            @php
                                $categories = [
                                    'eksterior' => ['label' => 'Eksterior', 'icon' => 'bi-car-front', 'badge' => 'bg-primary'],
                                    'interior' => ['label' => 'Interior', 'icon' => 'bi-ev-front', 'badge' => 'bg-info text-dark'],
                                    'ban' => ['label' => 'Ban & Velg', 'icon' => 'bi-circle', 'badge' => 'bg-warning text-dark'],
                                    'mesin' => ['label' => 'Mesin', 'icon' => 'bi-gear', 'badge' => 'bg-danger'],
                                ];
                            @endphp

                            <div class="row g-3 mb-4">
                                @foreach($categories as $catKey => $catData)
                                @php
                                    $catPhotos = $car->latestCondition->photosByCategory($catKey);
                                @endphp
                                <div class="col-md-6">
                                    <div class="card border rounded-3 bg-light h-100">
                                        <div class="card-header bg-white py-2">
                                            <span class="fw-bold small text-dark"><i class="bi {{ $catData['icon'] }} me-1 text-primary"></i> {{ $catData['label'] }}</span>
                                        </div>
                                        <div class="card-body p-3">
                                            @if($catPhotos->count() > 0)
                                                <div class="row g-2">
                                                    @foreach($catPhotos as $photo)
                                                    <div class="col-12">
                                                        <div class="bg-white p-2 rounded border shadow-sm">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <a href="{{ route('car-condition-photo.show', $photo->id) }}" target="_blank" style="flex-shrink: 0;">
                                                                    <img src="{{ route('car-condition-photo.show', $photo->id) }}" class="rounded" alt="{{ $photo->caption ?? 'Foto' }}" style="width: 80px; height: 65px; object-fit: cover;">
                                                                </a>
                                                                <div class="flex-grow-1 overflow-hidden">
                                                                    <span class="d-block small text-muted fw-bold" style="font-size: 0.75rem;"><i class="bi bi-pencil-square me-1"></i>Catatan Admin:</span>
                                                                    <p class="small mb-0 text-dark" style="word-break: break-word;">{{ $photo->caption ?: 'Tidak ada catatan khusus.' }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="text-muted small py-2 text-center">
                                                    <i class="bi bi-info-circle text-warning me-1"></i> Belum didokumentasikan
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <hr class="my-3">

                            <div class="form-check mb-0 d-flex align-items-center">
                                @if(isset($extendOrder))
                                <input type="hidden" name="car_condition_confirmed" value="1">
                                <input class="form-check-input me-3" type="checkbox" checked disabled style="width: 24px; height: 24px; margin-top: 0; flex-shrink: 0; opacity: 0.7;">
                                @else
                                <input class="form-check-input me-3" type="checkbox" name="car_condition_confirmed" value="1" id="car_condition_confirmed" {{ old('car_condition_confirmed', (isset($prefill) && $prefill->car_condition_confirmed) ? '1' : '') ? 'checked' : '' }} style="width: 24px; height: 24px; cursor: pointer; margin-top: 0; flex-shrink: 0;">
                                @endif
                                <label class="form-check-label fw-bold text-dark fs-6" for="car_condition_confirmed" style="{{ isset($extendOrder) ? '' : 'cursor: pointer;' }} user-select: none;">
                                    <i class="bi bi-shield-check text-success"></i> Saya telah memeriksa dan menyetujui kondisi awal mobil di atas
                                </label>
                            </div>
                            @error('car_condition_confirmed')
                                <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @endif

                    <!-- Waktu dan durasi sewa -->
                    <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="bi bi-calendar-event-fill text-primary me-2"></i>Pengaturan Waktu & Durasi</h5>

                            <label class="form-label fw-semibold small" style="color: #333;">Tipe Sewa <span class="text-danger">*</span></label>
                            <div class="btn-group w-100 mb-4" role="group">
                                <input type="radio" class="btn-check" name="rent_type" id="rent_harian" value="harian" {{ old('rent_type', isset($prefill) ? $prefill->rent_type : 'harian') === 'harian' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary fw-bold py-2" for="rent_harian"><i class="bi bi-calendar3 me-1"></i> Sewa Per Hari</label>

                                <input type="radio" class="btn-check" name="rent_type" id="rent_jam" value="jam" {{ old('rent_type', isset($prefill) ? $prefill->rent_type : '') === 'jam' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary fw-bold py-2" for="rent_jam" id="rent_jam_label"><i class="bi bi-clock me-1"></i> Sewa Per Jam</label>
                            </div>
                            @error('rent_type')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                            
                            <div id="sopirRentTypeNote" class="alert alert-warning alert-permanent py-2 px-3 mt-n3 mb-4 rounded-3 d-none small">
                                <i class="bi bi-info-circle-fill me-1"></i> Opsi sewa per jam tidak tersedia untuk layanan dengan sopir.
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small" style="color: #333;">Waktu Mulai <span class="text-danger">*</span></label>
                                    @php
                                        if(isset($extendOrder)) {
                                            $defaultStartRaw = \Carbon\Carbon::parse($extendOrder->end_date)->format('Y-m-d\TH:i');
                                            $defaultStartStr = old('start_date', $defaultStartRaw);
                                        } elseif(isset($prefill)) {
                                            $defaultStartStr = old('start_date', \Carbon\Carbon::parse($prefill->start_date)->format('Y-m-d\TH:i'));
                                        } else {
                                            $defaultStartStr = old('start_date', request('start_date') ? request('start_date') . 'T12:00' : '');
                                        }
                                    @endphp
                                    <input type="datetime-local" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ $defaultStartStr }}" {{ isset($extendOrder) ? 'readonly' : '' }} required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small" style="color: #333;">Waktu Selesai <span class="text-danger">*</span></label>
                                    {{-- Pada sewa harian, penyewa memilih tanggal dan jam mengikuti waktu mulai. --}}
                                    <div id="end_date_harian_wrapper" class="input-group">
                                        <input type="date" id="end_date_harian" class="form-control @error('end_date') is-invalid @enderror">
                                        <span class="input-group-text bg-primary bg-opacity-10 text-primary fw-semibold border-0 shadow-sm" id="end_time_hint" style="display:none;"><i class="bi bi-clock me-1"></i><span id="end_time_value"></span></span>
                                    </div>
                                    {{-- Pada sewa per jam, penyewa memilih jam dan tanggal dihitung otomatis. --}}
                                    <div id="end_date_jam_wrapper" class="input-group" style="display:none;">
                                        <span class="input-group-text bg-primary bg-opacity-10 text-primary fw-semibold border-0 shadow-sm" id="end_date_hint" style="display:none;"><i class="bi bi-calendar-event me-1"></i><span id="end_date_value"></span></span>
                                        <div class="dropdown">
                                            <button class="btn bg-white border border-start-0 text-center fw-bold text-primary dropdown-toggle d-flex align-items-center justify-content-center px-3 @error('end_date') is-invalid @enderror" type="button" id="end_date_jam_hour_btn" data-bs-toggle="dropdown" aria-expanded="false" style="max-width: 80px; min-width: 75px; height: 100%; border-radius: 0; border-color: #dee2e6 !important;">
                                                00
                                            </button>
                                            <ul class="dropdown-menu text-center shadow-sm border border-light-subtle rounded-3 p-2 select-dropdown-menu" aria-labelledby="end_date_jam_hour_btn" id="hourDropdownMenu" style="max-height: 220px; overflow-y: auto; min-width: 80px; z-index: 1050; position: absolute !important;">
                                                @for($i = 0; $i <= 23; $i++)
                                                    @php $val = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                                                    <li>
                                                        <a class="dropdown-item py-2 rounded-3 hour-option fw-bold text-primary" href="#" data-value="{{ $val }}">
                                                            {{ $val }}
                                                        </a>
                                                    </li>
                                                @endfor
                                            </ul>
                                        </div>
                                        <input type="hidden" name="end_date_jam_hour" id="end_date_jam_hour" value="00">
                                        <span class="input-group-text bg-white border-start-0 border-end-0 px-2 fw-bold" style="color: #6c757d;">:</span>
                                        <span class="input-group-text bg-light fw-bold border-start-0" style="color: #6c757d;" id="end_date_jam_minute">00</span>
                                    </div>
                                    {{-- Nilai waktu selesai yang dikirim bersama formulir. --}}
                                    <input type="hidden" name="end_date" id="end_date" value="{{ old('end_date', isset($prefill) ? \Carbon\Carbon::parse($prefill->end_date)->format('Y-m-d\TH:i') : '') }}">
                                    @error('end_date')
                                        <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 mt-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="fw-semibold text-primary"><i class="bi bi-hourglass-split me-2"></i>Total Durasi:</span>
                                <span class="fw-bold fs-5 text-primary" id="durationDisplay">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Unggah dokumen identitas -->
                    <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="bi bi-file-earmark-person-fill text-primary me-2"></i>Unggah Dokumen Identitas</h5>
                            <p class="small mb-3" style="color: #6c757d;">Unggah foto identitas Anda (SIM A / KTP / Paspor / SIM Internasional). Format: jpeg, png, jpg. Max: 5MB.</p>

                            @if(isset($extendOrder) && $extendOrder->identity_doc_path)
                            <input type="file" class="form-control" accept="image/jpeg,image/png,image/jpg" disabled style="opacity: 0.7;">
                            @if($extendOrder->identity_doc_path)
                            <div class="mt-3 p-3 bg-light rounded-3 border">
                                <span class="small fw-bold d-block mb-2"><i class="bi bi-file-earmark-image me-1 text-primary"></i> Dokumen identitas dari penyewaan sebelumnya:</span>
                                <a href="{{ route('identity-doc.show', $extendOrder->id) }}" target="_blank" class="btn btn-sm btn-primary rounded-2">
                                    <i class="bi bi-eye me-1"></i> Lihat Dokumen Identitas
                                </a>
                            </div>
                            @endif
                            @elseif(isset($prefill) && $prefill->identity_doc_path)
                            <div class="alert alert-info alert-permanent mt-0 mb-3" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> Dokumen identitas sudah ada dari penyewaan sebelumnya (#ORD-{{ str_pad($prefill->id, 4, '0', STR_PAD_LEFT) }}). Unggah ulang jika ingin mengganti.
                            </div>
                            <input type="file" name="identity_doc" id="identity_doc" class="form-control @error('identity_doc') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg">
                            <input type="hidden" name="from_order" value="{{ $prefill->id }}">
                            @else
                            <input type="file" name="identity_doc" id="identity_doc" class="form-control @error('identity_doc') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg" aria-label="Unggah Dokumen Identitas" required>
                            @endif
                            <div class="form-text">Format: jpeg, png, jpg. Max: 5MB.</div>
                            
                            @error('identity_doc')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror

                            <div id="identityPreview" class="mt-3" style="display: none;">
                                <img id="identityPreviewImg" src="#" alt="Preview" class="img-thumbnail rounded-3" style="max-height: 200px;">
                            </div>

                            @if(isset($prefill) && $prefill->identity_doc_path)
                            <div class="mt-3 p-3 bg-light rounded-3 border">
                                <span class="small fw-bold d-block mb-2"><i class="bi bi-file-earmark-image me-1 text-primary"></i> Dokumen yang sudah diunggah sebelumnya:</span>
                                <a href="{{ route('identity-doc.show', $prefill->id) }}" target="_blank" class="btn btn-sm btn-primary rounded-2">
                                    <i class="bi bi-eye me-1"></i> Lihat Dokumen Identitas
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Catatan tambahan -->
                    <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="bi bi-chat-left-text-fill text-primary me-2"></i>Catatan Tambahan <span class="text-muted fw-normal fs-6">(Opsional)</span></h5>
                            @php
                                $prefillNotes = '';
                                if (isset($extendOrder) && $extendOrder->notes) {
                                    $prefillNotes = preg_replace('/^Perpanjangan sewa dari ID Pesanan #ORD-\d+\.\s*/i', '', $extendOrder->notes);
                                } elseif (isset($prefill) && $prefill->notes) {
                                    // Pisahkan awalan perpanjangan dari catatan asli agar tidak ditambahkan dua kali.
                                    $prefillNotes = preg_replace('/^Perpanjangan sewa dari ID Pesanan #ORD-\d+\.\s*/i', '', $prefill->notes);
                                }
                            @endphp
                            <textarea name="notes" class="form-control {{ isset($extendOrder) ? 'bg-light' : '' }}" rows="3" placeholder="Contoh: Pastikan kendaraan siap jalan & wangi" {{ isset($extendOrder) ? 'readonly' : '' }}>{{ old('notes', $prefillNotes) }}</textarea>
                        </div>
                    </div>

                </div>

                <!-- Ringkasan pembayaran yang tetap terlihat saat formulir digulir. -->
                <div class="col-lg-4">
                    <div class="card border border-light-subtle shadow-sm rounded-3 sticky-top bg-white" style="top: 100px; z-index: 1;">
                        <div class="card-header bg-primary text-white p-3 rounded-top-3">
                            <h5 class="fw-bold mb-0"><i class="bi bi-receipt me-2"></i>Ringkasan Pembayaran</h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Ringkasan kendaraan -->
                            <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                                @if($car->image_path)
                                    <img src="{{ asset($car->image_path) }}" class="rounded-3 me-3" style="width: 70px; height: 50px; object-fit: cover;" alt="{{ $car->name }}">
                                @else
                                    <div class="bg-light rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 50px;">
                                        <i class="bi bi-car-front" style="color: #6c757d;"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $car->name }}</h6>
                                    <small style="color: #6c757d;">{{ $car->brand }} {{ $car->model }}</small>
                                </div>
                            </div>

                            <!-- Rincian biaya sewa -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span style="color: #6c757d;" id="summaryCarCostLabel"><i class="bi bi-car-front me-1"></i> Harga Sewa Pokok</span>
                                    <span class="fw-bold" id="summaryCarCost">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2" id="summaryDriverRow" style="display: none;">
                                    <span style="color: #6c757d;"><i class="bi bi-person-badge me-1"></i> Biaya Sopir</span>
                                    <span class="fw-bold" id="summaryDriverCost">Rp 0</span>
                                </div>
                                <div class="small text-success mb-1 d-none" id="summaryBBMNote">
                                    <i class="bi bi-fuel-pump me-1"></i> Sudah termasuk sopir & BBM
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold fs-5">Total Biaya</span>
                                <span class="fw-bold fs-5 text-dark" id="summaryTotal">Rp 0</span>
                            </div>

                            <hr>

                            <div class="bg-success bg-opacity-10 rounded-3 p-3 mb-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1">
                                    <div>
                                        <span class="fw-bold text-success"><i class="bi bi-wallet2 me-1"></i> Wajib Bayar (DP 30%)</span>
                                    </div>
                                    <span class="fw-bold fs-5 text-success" id="summaryDP">Rp 0</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mb-4">
                                <span style="color: #6c757d;">Sisa Pembayaran</span>
                                <span class="fw-bold" style="color: #333;" id="summaryRemaining">Rp 0</span>
                            </div>

                            <!-- Tombol kirim pada layar besar -->
                            <div class="d-none d-lg-block">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm" id="submitBtnDesktop">
                                    <i class="bi bi-check-circle-fill me-2"></i> {{ isset($extendOrder) ? 'Buat Perpanjangan Sewa' : 'Buat Penyewaan' }}
                                </button>
                            </div>
                    </div>

                    <!-- Tombol kirim pada layar kecil -->
                    <div class="d-lg-none mt-3">
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm" id="submitBtnMobile">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ isset($extendOrder) ? 'Buat Perpanjangan Sewa & Lanjut Pembayaran' : 'Buat Penyewaan & Lanjut Pembayaran' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@vite('resources/js/frontend/orders.js')
@endsection
