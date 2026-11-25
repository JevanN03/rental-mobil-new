@extends('layouts.app')

@section('title', 'Daftar Mobil')

@section('content')
<div class="bg-light py-5 pb-0" style="background-color: #f8f9fa !important;">
    <div class="container pb-4">
        <!-- Judul halaman -->
        <div class="row align-items-center mb-4 pb-2">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <h2 class="fw-bold mb-2" style="color: #1a1d20;">Daftar Mobil</h2>
                <p class="text-muted mb-0">Pilih berbagai jenis kendaraan kami untuk perjalanan yang nyaman di Pulau Bali.</p>
            </div>
            <div class="col-lg-5">
                <form action="{{ route('cars.index') }}" method="GET">
                    <!-- Pertahankan penyaring lain saat mengirim pencarian. -->
                    @foreach(request()->except(['search', 'page']) as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $val)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $val }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach

                    <div class="input-group bg-white rounded-3 shadow-sm border overflow-hidden">
                        <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" id="searchInput" class="form-control border-0 bg-white py-2 px-2 shadow-none" placeholder="Cari nama atau model mobil" value="{{ request('search') }}">
                        <button type="button" id="clearSearch" class="btn btn-link text-muted border-0 pe-3 d-none" style="text-decoration: none; font-size: 1.1rem;" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <!-- Panel penyaring katalog -->
            <div class="col-lg-3 pe-lg-4">
                <!-- Tombol penyaring pada layar kecil -->
                <button class="btn btn-primary w-100 mb-4 d-lg-none fw-bold rounded-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                    <i class="bi bi-funnel-fill me-2"></i> Tampilkan Filter
                </button>

                <div class="collapse d-lg-block" id="filterCollapse">
                    <form action="{{ route('cars.index') }}" method="GET" id="filterForm">
                        <!-- Pertahankan kata kunci saat mengganti penyaring. -->
                        @if(request()->has('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif


                        <!-- Pilihan jenis mobil -->
                        <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-diagram-3-fill text-primary me-2"></i> Jenis Mobil</h6>
                                
                                @php $selectedTypes = request('types', []); @endphp
                                
                                <div class="form-check mb-3 custom-checkbox">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="SUV" id="type_suv" {{ in_array('SUV', $selectedTypes) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="type_suv">SUV</label>
                                </div>
                                <div class="form-check mb-3 custom-checkbox">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="MPV" id="type_mpv" {{ in_array('MPV', $selectedTypes) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="type_mpv">MPV</label>
                                </div>
                                <div class="form-check mb-3 custom-checkbox">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="Sedan" id="type_sedan" {{ in_array('Sedan', $selectedTypes) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="type_sedan">Sedan</label>
                                </div>
                                <div class="form-check mb-3 custom-checkbox">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="Crossover" id="type_crossover" {{ in_array('Crossover', $selectedTypes) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="type_crossover">Crossover</label>
                                </div>
                                <div class="form-check mb-3 custom-checkbox">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="Hatchback" id="type_hatchback" {{ in_array('Hatchback', $selectedTypes) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="type_hatchback">Hatchback</label>
                                </div>
                                <div class="form-check custom-checkbox">
                                    <input class="form-check-input filter-checkbox" type="checkbox" name="types[]" value="LCGC" id="type_lcgc" {{ in_array('LCGC', $selectedTypes) ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="type_lcgc">LCGC</label>
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan transmisi -->
                        <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-gear-fill text-primary me-2"></i> Transmisi</h6>
                                
                                <div class="form-check mb-3 custom-radio">
                                    <input class="form-check-input filter-radio" type="radio" name="transmission" id="trans_semua" value="" {{ request('transmission') == '' ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="trans_semua">Semua</label>
                                </div>
                                <div class="form-check mb-3 custom-radio">
                                    <input class="form-check-input filter-radio" type="radio" name="transmission" id="trans_otomatis" value="AT" {{ request('transmission') == 'AT' ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="trans_otomatis">Otomatis</label>
                                </div>
                                <div class="form-check custom-radio">
                                    <input class="form-check-input filter-radio" type="radio" name="transmission" id="trans_manual" value="MT" {{ request('transmission') == 'MT' ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted" for="trans_manual">Manual</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar mobil hasil pencarian -->
            <div class="col-lg-9 pb-5">
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                    @forelse($cars as $car)
                        <div class="col-12">
                            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 hover-effect overflow-hidden bg-white d-flex flex-column">
                                <div class="position-relative bg-light">
                                    @if ($car->image_path)
                                        <img src="{{ asset($car->image_path) }}" class="img-fluid w-100 rounded-top" alt="{{ $car->name }}" style="height: 180px; object-fit: cover;">
                                    @else
                                        <img src="https://placehold.co/600x400?text={{ urlencode($car->name) }}" class="img-fluid w-100 rounded-top" alt="{{ $car->name }}" style="height: 180px; object-fit: cover;">
                                    @endif
                                    
                                    <div class="position-absolute top-0 start-0 m-3">
                                        @if($car->isAvailable())
                                            <span class="badge bg-success text-white px-3 py-1 rounded-2" style="font-size: 0.85rem; font-weight: 600;">Tersedia</span>
                                        @elseif($car->status == 'available' || $car->status == 'rented')
                                            <span class="badge bg-info text-dark px-3 py-1 rounded-2" style="font-size: 0.85rem; font-weight: 600;">Disewakan</span>
                                        @elseif($car->status == 'maintenance')
                                            <span class="badge bg-danger text-white px-3 py-1 rounded-2" style="font-size: 0.85rem; font-weight: 600;">Perawatan</span>
                                        @else
                                            <span class="badge bg-secondary text-white px-3 py-1 rounded-2" style="font-size: 0.85rem; font-weight: 600;">Tidak Aktif</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body p-4 pt-3 d-flex flex-column flex-grow-1">
                                    <h5 class="fw-bold mb-1 text-dark">{{ $car->name }}</h5>
                                    <p class="small mb-4" style="color: #000;">
                                        {{ $car->brand }} &bull; {{ $car->type }} &bull; Warna: {{ $car->color ?? '-' }}
                                    </p>
                                    
                                    <div class="row g-3 mb-4 flex-grow-1">
                                        <div class="col-6 d-flex flex-nowrap align-items-center" style="font-size: 0.9rem; color: #000;">
                                            <i class="bi bi-people me-2 fs-5"></i> 
                                            <span class="text-truncate">{{ $car->capacity }} Kursi</span>
                                        </div>
                                        <div class="col-6 d-flex flex-nowrap align-items-center" style="font-size: 0.9rem; color: #000;">
                                            <i class="bi bi-gear me-2 fs-5"></i> 
                                            <span class="text-truncate">{{ $car->transmission == 'AT' ? 'Otomatis' : 'Manual' }}</span>
                                        </div>
                                        <div class="col-6 d-flex flex-nowrap align-items-center" style="font-size: 0.9rem; color: #000;">
                                            <i class="bi bi-fuel-pump me-2 fs-5"></i>
                                            <span class="text-truncate">{{ $car->fuel_type }}</span>
                                        </div>
                                        <div class="col-6 d-flex flex-nowrap align-items-center" style="font-size: 0.9rem; color: #000;">
                                            <i class="bi bi-card-text me-2 fs-5"></i>
                                            <span class="text-truncate" title="{{ $car->plate_number }}">{{ $car->plate_number }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="pt-3 border-top mt-auto">
                                        <div class="mb-3 mt-1">
                                            <h4 class="fw-bold text-dark mb-1 fs-4">Rp {{ $car->price_per_day >= 1000000 ? number_format($car->price_per_day / 1000000, 1, ',', '') . 'jt' : number_format($car->price_per_day / 1000, 0, ',', '') . 'rb' }} <span class="fw-normal" style="font-size: 0.85rem; color: #000;">/hari</span></h4>
                                            @if($car->price_per_hour)
                                                <h6 class="mb-0" style="font-size: 0.9rem; color: #000;">Rp {{ number_format($car->price_per_hour / 1000, 0, ',', '') }}rb <span class="fw-normal" style="font-size: 0.8rem;">/jam</span></h6>
                                            @endif
                                        </div>
                                        @if($car->isAvailable())
                                            <a href="{{ route('orders.create', array_filter(['car_id' => $car->id, 'start_date' => request('start_date'), 'end_date' => request('end_date')])) }}" class="btn btn-primary w-100 py-2 fw-bold text-white shadow-sm mt-2 rounded-3">Sewa Sekarang</a>
                                        @else
                                            <button class="btn btn-secondary w-100 py-2 fw-bold text-white shadow-sm mt-2 rounded-3" disabled>Tidak Tersedia</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 py-5 text-center bg-white rounded-3 shadow-sm h-100 flex-grow-1 d-flex flex-column justify-content-center align-items-center border border-light-subtle">
                            <i class="bi bi-search text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                            <h4 class="text-muted fw-bold">Tidak ada mobil ditemukan</h4>
                            <p class="text-muted mb-4">Coba ubah kriteria pencarian atau sesuaikan filter Anda.</p>
                            <a href="{{ route('cars.index') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">Tampilkan Semua</a>
                        </div>
                    @endforelse
                </div>

                <!-- Navigasi halaman. -->
                @if($cars->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $cars->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



@vite('resources/js/frontend/cars.js')
@endsection
