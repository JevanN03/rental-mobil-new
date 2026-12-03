@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Judul halaman -->
<div class="bg-light py-5">
    <div class="container text-center py-4">
        <h1 class="fw-bold mb-3" style="color: #1a1d20;">Tentang Kami</h1>
        <p class="text-muted mx-auto" style="max-width: 650px;">
            Mengenal lebih dekat Bali Sentosa Rent Car, penyedia layanan sewa mobil terpercaya dan profesional di Bali.
        </p>
    </div>
</div>

<div class="container pt-2 pb-5">
    <!-- Tentang perusahaan -->
    <div class="row justify-content-center mb-5" style="margin-top: -3.5rem; position: relative; z-index: 2;">
        <div class="col-lg-10">
            <div class="card border border-light-subtle shadow-sm rounded-3 p-4 p-md-5 bg-white">
                <div class="row align-items-center g-4">
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('images/logo_sentosa.png') }}" alt="Logo Bali Sentosa Rent Car" class="img-fluid rounded-circle shadow-sm border border-2 border-light" style="max-width: 180px; height: auto;">
                    </div>
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-3" style="color: #1a1d20;">Bali Sentosa Rent Car</h3>
                        <p class="text-muted leading-relaxed mb-3">
                            Bali Sentosa Rent Car adalah usaha penyewaan mobil yang berdiri sejak November 2025 dan berlokasi di Jl. Kusuma Bangsa No. 53 X, Denpasar, Bali. Kami menyediakan layanan sewa mobil dengan sopir maupun lepas kunci (tanpa sopir), didukung oleh 15 unit mobil yang siap menemani perjalanan anda di Bali, baik untuk kebutuhan pribadi ataupun keluarga.
                        </p>
                        <p class="text-muted leading-relaxed mb-3">
                            Berkomitmen memberikan pelayanan yang cepat, transparan dan terpercaya, Bali Sentosa Rent Car terus berupaya menghadirkan pengalaman menyewa mobil yang mudah dan nyaman bagi seluruh pelanggan kami. Kepuasan dan kepercayaan pelanggan adalah prioritas utama kami. Oleh karena itu, kami senantiasa berkomitmen untuk menjaga kualitas armada, transparansi harga, serta pelayanan yang ramah dan profesional di setiap transaksi.
                        </p>
                        <p class="text-muted leading-relaxed mb-0">
                            Kami juga terbuka terhadap masukan dan penilaian dari pelanggan sebagai bahan evaluasi untuk terus meningkatkan mutu layanan kami ke depannya. Bersama Bali Sentosa Rent Car, jelajahi keindahan Pulau Dewata dengan lebih mudah, aman dan nyaman.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemisah bagian -->
    <hr class="my-5 opacity-25">

    <!-- Informasi kontak -->
    <div class="row justify-content-center text-center mb-4">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-2" style="color: #1a1d20;">Hubungi Kami</h3>
            <p class="text-muted">Jangan ragu untuk menghubungi kami untuk pertanyaan mengenai layanan yang disediakan oleh kami.</p>
        </div>
    </div>

    <div class="row justify-content-center g-4 mb-3">
        <!-- Telepon dan WhatsApp -->
        <div class="col-md-6 col-lg-3">
            <div class="card border border-light-subtle shadow-sm rounded-3 h-100 text-center py-4 bg-white">
                <div class="card-body">
                    <div class="text-primary mb-2">
                        <i class="bi bi-telephone fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Telepon / WhatsApp</h6>
                    <p class="text-muted mb-0 small">+6281246916677</p>
                </div>
            </div>
        </div>

        <!-- Alamat email -->
        <div class="col-md-6 col-lg-3">
            <div class="card border border-light-subtle shadow-sm rounded-3 h-100 text-center py-4 bg-white">
                <div class="card-body">
                    <div class="text-primary mb-2">
                        <i class="bi bi-envelope fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Email</h6>
                    <p class="text-muted mb-0 small">balisentosarentcar@gmail.com</p>
                </div>
            </div>
        </div>

        <!-- Alamat kantor -->
        <div class="col-md-6 col-lg-3">
            <div class="card border border-light-subtle shadow-sm rounded-3 h-100 text-center py-4 bg-white">
                <div class="card-body">
                    <div class="text-primary mb-2">
                        <i class="bi bi-geo-alt fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Alamat</h6>
                    <p class="text-muted mb-0 small mx-auto" style="max-width: 200px;">Jl. Kusuma Bangsa No. 53 X,<br>Denpasar, Bali</p>
                </div>
            </div>
        </div>

        <!-- Jam operasional -->
        <div class="col-md-6 col-lg-3">
            <div class="card border border-light-subtle shadow-sm rounded-3 h-100 text-center py-4 bg-white">
                <div class="card-body">
                    <div class="text-primary mb-2">
                        <i class="bi bi-clock fs-3"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Jam Operasional</h6>
                    <p class="text-muted mb-0 small">Senin - Minggu<br>07:00 - 21:00 WITA</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
