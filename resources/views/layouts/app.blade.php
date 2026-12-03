<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Token CSRF untuk memvalidasi permintaan -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'Bali Sentosa Rent Car') }}</title>

    <!-- Ikon situs -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo_sentosa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_sentosa.png') }}">

    <!-- Jenis huruf -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

    <!-- Ikon Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Skrip halaman -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-custom shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                    <img src="{{ asset('images/logo_sentosa.png') }}" alt="Bali Sentosa Rent Car" class="me-2" style="height: 45px; width: auto;">
                    <span>Bali Sentosa Rent Car</span>
                </a>
                <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Navigasi sebelah kiri -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cars.index') }}">Mobil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('terms') }}">Syarat & Ketentuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">Tentang Kami</a>
                        </li>
                    </ul>

                    <!-- Navigasi sebelah kanan -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Tautan masuk, pendaftaran, dan akun -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Masuk') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item mt-2 mt-lg-0">
                                    <a class="btn bg-white text-primary ms-lg-2 rounded-3" href="{{ route('register') }}">{{ __('Daftar') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown mt-2 mt-lg-0">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center bg-white text-primary rounded-3 px-3 py-2 ms-lg-2 fw-semibold shadow-sm" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="transition: all 0.3s ease;">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px; font-size: 14px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow-sm border border-light-subtle rounded-3 mt-2 p-2" aria-labelledby="navbarDropdown" style="min-width: 240px; animation: fadeIn 0.3s ease;">
                                    <div class="px-3 py-2 mb-2 bg-light rounded-3">
                                        <p class="mb-0 fw-bold text-dark">{{ Auth::user()->name }}</p>
                                        <p class="mb-0 text-muted small">{{ Auth::user()->email }}</p>
                                    </div>

                                    @if(Auth::user()->role === 'admin')
                                        <a class="dropdown-item py-2 px-3 fw-medium text-dark rounded-2 d-flex align-items-center mb-1" href="{{ url('/admin') }}">
                                            <i class="bi bi-speedometer2 text-primary me-2 fs-5"></i>
                                            Dashboard Admin
                                        </a>
                                    @else
                                        <a class="dropdown-item py-2 px-3 fw-medium text-dark rounded-2 d-flex align-items-center mb-1" href="{{ route('orders.index') }}">
                                            <i class="bi bi-receipt text-primary me-2 fs-5"></i>
                                            Riwayat Penyewaan
                                        </a>
                                        <a class="dropdown-item py-2 px-3 fw-medium text-dark rounded-2 d-flex align-items-center mb-1" href="{{ route('fines.index') }}">
                                            <i class="bi bi-exclamation-triangle text-danger me-2 fs-5"></i>
                                            Denda Penyewaan
                                        </a>
                                        <a class="dropdown-item py-2 px-3 fw-medium text-dark rounded-2 d-flex align-items-center mb-1" href="{{ route('reviews.create') }}">
                                            <i class="bi bi-star text-warning me-2 fs-5"></i>
                                            Ulasan & Penilaian
                                        </a>
                                    @endif
                                    
                                    <hr class="dropdown-divider my-2 opacity-50">

                                    <a class="dropdown-item py-2 px-3 fw-medium text-danger rounded-2 d-flex align-items-center" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right text-danger me-2 fs-5"></i>
                                        {{ __('Keluar') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-shrink-0">
            @yield('content')
        </main>
    </div>

    <!-- Kaki pesan -->
    <footer class="footer mt-auto" style="position: relative; z-index: 2;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5 class="text-white mb-3 d-flex align-items-center">
                        <img src="{{ asset('images/logo_sentosa.png') }}" alt="Bali Sentosa Rent Car" class="me-2" style="height: 35px; width: auto;">
                        <span>Bali Sentosa Rent Car</span>
                    </h5>
                    <p class="text-light opacity-75">
                        Penyedia jasa sewa mobil di Bali. Kami menawarkan berbagai jenis kendaraan dengan harga dan pelayanan terbaik
                    </p>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5 class="text-white mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('cars.index') }}">Mobil</a></li>
                        <li class="mb-2"><a href="{{ route('terms') }}">Syarat & Ketentuan</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}">Tentang Kami</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="text-white mb-3">Hubungi Kami</h5>
                    <ul class="list-unstyled text-light opacity-75">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Jl. Kusuma Bangsa No. 53 X, Denpasar, Bali</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +6281246916677</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> balisentosarentcar@gmail.com</li>
                    </ul>
                    <div class="mt-3">
                        <a href="https://wa.me/6281246916677" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-whatsapp"></i> Chat via WhatsApp</a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-light opacity-75">
                <small>&copy; {{ date('Y') }} Bali Sentosa Rent Car</small>
            </div>
        </div>
    </footer>
</body>
</html>
