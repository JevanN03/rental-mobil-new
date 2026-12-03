@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Bagian pembuka beranda -->
<section class="position-relative d-flex align-items-center justify-content-center" style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.5) 80%, rgba(255, 255, 255, 0) 92%, rgba(255, 255, 255, 1) 100%), url('/images/hero_bg.png') no-repeat center center; background-size: cover; min-height: 80vh; padding-top: 100px; padding-bottom: 20px;">
    <div class="container position-relative z-1 mb-5 pb-4">
        <div class="row justify-content-center">
            <!-- Teks pengantar -->
            <div class="col-lg-10 text-center text-white">
                <h1 class="display-3 fw-bold mb-4" style="line-height: 1.2;">
                    Jelajahi Bali dengan<br>
                    <span class="text-primary" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">Mobil Pilihan Anda</span>
                </h1>
                <p class="lead mb-5 mx-auto" style="max-width: 700px; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">
                    Sewa mobil lepas kunci dan dengan sopir di Bali. Armada bersih, terawat, dan siap menemani perjalanan Anda.
                </p>
                <div class="d-flex gap-3 flex-wrap justify-content-center">
                    <a href="{{ route('cars.index') }}" class="btn btn-primary rounded-3 px-4 py-3 fw-bold shadow-sm btn-hero-primary" style="font-size: 1.05rem;">Lihat Mobil</a>
                    <a href="{{ url('/terms') }}" class="btn btn-outline-light rounded-3 px-4 py-3 fw-bold shadow-sm btn-hero-outline" style="font-size: 1.05rem;">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Alasan memilih layanan -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: #1a1d20;">Nikmati Pengalaman Terbaik di Bali</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">Pilihan sewa harian maupun per jam dengan proses cepat, tarif transparan, dan unit kendaraan yang selalu prima.</p>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="card h-100 border border-light-subtle p-4 rounded-3 shadow-sm bg-white">
                    <div class="text-primary mb-3">
                        <i class="bi bi-key fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #1a1d20;">Lepas Kunci / Dengan Sopir</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">Pilih kebebasan menyetir sendiri (Lepas Kunci) atau nikmati kenyamanan perjalanan dengan sopir berpengalaman + BBM dengan paket harga terbaik.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border border-light-subtle p-4 rounded-3 shadow-sm bg-white">
                    <div class="text-primary mb-3">
                        <i class="bi bi-clock fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #1a1d20;">Sewa Harian & Per Jam</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">Atur durasi sewa sesuai kebutuhan Anda. Kami menyediakan pilihan sewa harian untuk liburan panjang, maupun per jam untuk perjalanan singkat yang lebih hemat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border border-light-subtle p-4 rounded-3 shadow-sm bg-white">
                    <div class="text-primary mb-3">
                        <i class="bi bi-cash-coin fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #1a1d20;">Pembayaran Mudah</h5>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">Tentukan mobil pilihan Anda cukup dengan membayar uang muka (DP) 30% dan pelunasannya melalui transfer bank yang sudah tersedia pada sistem kami.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mobil unggulan -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-2" style="color: #1a1d20;">Kendaraan Pilihan</h2>
                <p class="text-muted mb-0">Pilih dari berbagai mobil kami yang siap disewakan kepada Anda.</p>
            </div>
            <a href="{{ route('cars.index') }}" class="btn btn-link text-primary text-decoration-none fw-bold p-0 d-none d-md-inline-flex align-items-center text-nowrap ms-3 flex-shrink-0">Lihat Semua Mobil <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @forelse($featuredCars as $car)
                <div class="col-md-6 col-lg-4 mb-4">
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
                                    <a href="{{ route('orders.create', ['car_id' => $car->id]) }}" class="btn btn-primary w-100 py-2 fw-bold text-white shadow-sm mt-2 rounded-3">Sewa Sekarang</a>
                                @else
                                    <button class="btn btn-secondary w-100 py-2 fw-bold text-white shadow-sm mt-2 rounded-3" disabled>Tidak Tersedia</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-car-front text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                    <h5 class="text-muted">Belum ada mobil yang tersedia.</h5>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-2 d-md-none">
            <a href="{{ route('cars.index') }}" class="btn btn-link text-primary text-decoration-none fw-bold p-0 d-inline-flex align-items-center text-nowrap">Lihat Semua Mobil <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<!-- Testimoni penyewa -->
<section class="py-5" style="background-color: #ffffff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: #1a1d20;">Apa Kata Pelanggan Kami</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">Ulasan jujur dari pelanggan yang telah menyewa mobil bersama Bali Sentosa Rent Car.</p>
        </div>

        <div class="row g-4 pb-4 mb-2">
            @forelse($testimonials as $testimonial)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border border-light-subtle p-4 rounded-3 shadow-sm bg-white">
                        <div class="text-warning mb-3">
                            @for($i=1; $i<=5; $i++)
                                @if($i <= $testimonial->rating)
                                    <i class="bi bi-star-fill me-1"></i>
                                @else
                                    <i class="bi bi-star me-1"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="text-muted fst-italic mb-4" style="line-height: 1.6;">"{{ $testimonial->content }}"</p>
                        <div class="d-flex align-items-center mt-auto pt-3 border-top">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3 text-white bg-primary shadow-sm" style="width: 42px; height: 42px; font-size: 1.1rem;">
                                {{ substr($testimonial->name, 0, 1) }}
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">{{ $testimonial->user->name ?? $testimonial->name }}</h6>
                                @if($testimonial->location)
                                    <small class="text-muted">{{ $testimonial->location }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="d-inline-flex border rounded-circle p-4 mb-3 bg-light">
                        <i class="bi bi-chat-quote text-muted" style="font-size: 2rem;"></i>
                    </div>
                    <h5 class="text-muted">Belum ada testimoni pelanggan saat ini.</h5>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Pertanyaan yang sering diajukan -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container" style="max-width: 900px;">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="color: #1a1d20;">Pertanyaan Umum</h2>
            <p class="text-muted mx-auto">Jawaban untuk pertanyaan yang sering diajukan pelanggan kami.</p>
        </div>

        <div class="accordion accordion-flush bg-transparent" id="faqAccordion">
            <!-- Pertanyaan pertama -->
            <div class="accordion-item border border-light-subtle mb-3 rounded-3 shadow-sm overflow-hidden bg-white">
                <h2 class="accordion-header" id="faqHeading1">
                    <button class="accordion-button collapsed fw-bold py-4 px-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false" aria-controls="faqCollapse1" style="font-size: 1.1rem; box-shadow: none;">
                        Bagaimana cara memesan mobil di website ini?
                    </button>
                </h2>
                <div id="faqCollapse1" class="accordion-collapse collapse bg-white" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                    <div class="accordion-body px-4 pb-4 pt-0 text-muted" style="line-height: 1.6;">
                        Anda cukup mendaftar atau masuk terlebih dahulu, lalu pilih mobil yang tersedia pada halaman daftar mobil. Setelah itu, tentukan jenis layanan (Lepas Kunci atau Dengan Sopir), pilih tanggal dan durasi sewa (harian atau per jam), lalu lengkapi data diri dan klik-buat penyewaan. Anda akan diarahkan ke halaman pembayaran untuk menyelesaikan transaksi. Pastikan data diri dan sewa sudah benar.
                    </div>
                </div>
            </div>

            <!-- Pertanyaan kedua -->
            <div class="accordion-item border border-light-subtle mb-3 rounded-3 shadow-sm overflow-hidden bg-white">
                <h2 class="accordion-header" id="faqHeading2">
                    <button class="accordion-button collapsed fw-bold py-4 px-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2" style="font-size: 1.1rem; box-shadow: none;">
                        Bagaimana sistem pembayarannya?
                    </button>
                </h2>
                <div id="faqCollapse2" class="accordion-collapse collapse bg-white" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                    <div class="accordion-body px-4 pb-4 pt-0 text-muted" style="line-height: 1.6;">
                        Pembayaran dilakukan melalui transfer bank (BNI) dengan sistem dua tahap. Pertama, Anda membayar <strong>DP sebesar 30%</strong> dari total biaya sewa, pembayaran DP dilakukan maksimal <strong>1 jam</strong> setelah membuat penyewaan, lalu mengunggah bukti transfer melalui website. Setelah DP diverifikasi oleh admin, sisa pembayaran 70% bisa dilunasi via transfer bank sebelum waktu penyewaan atau tunai pada saat pengambilan mobil (sewa lepas kunci) dan juga bisa melalui sopir yang sedang bertugas (sewa dengan sopir).
                    </div>
                </div>
            </div>

            <!-- Pertanyaan ketiga -->
            <div class="accordion-item border border-light-subtle mb-3 rounded-3 shadow-sm overflow-hidden bg-white">
                <h2 class="accordion-header" id="faqHeading3">
                    <button class="accordion-button collapsed fw-bold py-4 px-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3" style="font-size: 1.1rem; box-shadow: none;">
                        Apa saja persyaratan untuk menyewa mobil?
                    </button>
                </h2>
                <div id="faqCollapse3" class="accordion-collapse collapse bg-white" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                    <div class="accordion-body px-4 pb-4 pt-0 text-muted" style="line-height: 1.6;">
                        Untuk menyewa mobil di Bali Sentosa Rent Car, penyewa wajib mengunggah dokumen identitas asli (SIM A/KTP/Paspor/SIM Internasional) dalam format gambar dan berusia minimal 17 tahun. Untuk lepas kunci, wajib melampirkan surat ijin mengemudi, pengambilan/pengembalian dilakukan di lokasi Bali Sentosa Rent Car dengan pilihan sewa Harian atau Per Jam dan biaya tol/parkir/tiket wisata di luar harga sewa. Sedangkan untuk sewa dengan sopir, tersedia hanya paket Per Hari yang sudah mencakup mobil, sopir dan BBM. Namun belum termasuk biaya makan/akomodasi sopir serta tol/parkir/tiket wisata.
                    </div>
                </div>
            </div>

            <!-- Pertanyaan keempat -->
            <div class="accordion-item border border-light-subtle mb-3 rounded-3 shadow-sm overflow-hidden bg-white">
                <h2 class="accordion-header" id="faqHeading4">
                    <button class="accordion-button collapsed fw-bold py-4 px-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4" style="font-size: 1.1rem; box-shadow: none;">
                        Apa perbedaan layanan Lepas Kunci dan Dengan Sopir?
                    </button>
                </h2>
                <div id="faqCollapse4" class="accordion-collapse collapse bg-white" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                    <div class="accordion-body px-4 pb-4 pt-0 text-muted" style="line-height: 1.6;">
                        <strong>Lepas Kunci</strong> berarti Anda menyetir mobil sendiri, pengambilan dan pengembalian mobil dilakukan di kantor kami di Jl. Kusuma Bangsa No. 53 X, Denpasar, serta wajib mengunggah dokumen identitas. <strong>Dengan Sopir</strong> berarti kami menyediakan sopir yang akan menjemput Anda di lokasi yang telah Anda tentukan, ini tidak termasuk biaya akomodasi dan tambahan (tol, parkir dan tiket).
                    </div>
                </div>
            </div>

            <!-- Pertanyaan kelima -->
            <div class="accordion-item border border-light-subtle mb-3 rounded-3 shadow-sm overflow-hidden bg-white">
                <h2 class="accordion-header" id="faqHeading5">
                    <button class="accordion-button collapsed fw-bold py-4 px-4 bg-white text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5" style="font-size: 1.1rem; box-shadow: none;">
                        Bagaimana kebijakan pembatalan penyewaan?
                    </button>
                </h2>
                <div id="faqCollapse5" class="accordion-collapse collapse bg-white" aria-labelledby="faqHeading5" data-bs-parent="#faqAccordion">
                    <div class="accordion-body px-4 pb-4 pt-0 text-muted" style="line-height: 1.6;">
                        Pembatalan lebih dari <strong>48 jam</strong> sebelum jadwal keberangkatan akan mendapatkan pengembalian dana <strong>100%</strong>. Pembatalan <strong>24–48 jam</strong> sebelum keberangkatan mendapatkan pengembalian <strong>50%</strong> dari total biaya yang sudah dibayarkan. Sedangkan pembatalan <strong>kurang dari 24 jam</strong> atau no-show <strong>tidak ada pengembalian dana</strong>. Jika pembatalan dilakukan oleh pihak kami (Bali Sentosa Rent Car), penyewa berhak mendapatkan pengembalian dana 100% atau penggantian unit kendaraan yang setara.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
