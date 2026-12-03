<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title') @yield('title') - Admin {{ config('app.name', 'Bali Sentosa Rent Car') }} @else {{ config('app.name', 'Bali Sentosa Rent Car') }} - Admin @endif</title>

    <!-- Ikon situs -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo_sentosa.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_sentosa.png') }}">
    <!-- Jenis huruf -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- Skrip halaman -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Ikon Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm" style="background-color: var(--bs-primary);">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center me-2" href="{{ url('/admin') }}" style="font-size: clamp(0.92rem, 3.6vw, 1.25rem);">
                    <img src="{{ asset('images/logo_sentosa.png') }}" alt="Bali Sentosa Rent Car" class="me-2 flex-shrink-0" style="height: 32px; width: auto;">
                    <span class="fw-semibold">Bali Sentosa Rent Car - Admin</span>
                </a>
                <button class="navbar-toggler border-white border-opacity-50 px-2 py-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Menu navigasi admin pada layar kecil -->
                    @auth
                    @if(Auth::user()->role === 'admin')
                    <ul class="navbar-nav me-auto d-md-none mt-2 pt-2 mb-2 pb-2 border-top border-bottom border-white border-opacity-25">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin') }}">
                                <i class="bi bi-speedometer2 me-2"></i>Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/orders*') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin/orders') }}">
                                <i class="bi bi-bag-check me-2"></i>Penyewaan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/cars*') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin/cars') }}">
                                <i class="bi bi-car-front me-2"></i>Data Mobil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/drivers*') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin/drivers') }}">
                                <i class="bi bi-person-vcard me-2"></i>Data Sopir
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/customers*') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin/customers') }}">
                                <i class="bi bi-people me-2"></i>Data Penyewa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/fines*') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin/fines') }}">
                                <i class="bi bi-exclamation-triangle me-2"></i>Denda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/testimonials*') ? 'active fw-bold text-white' : '' }}" href="{{ route('admin.testimonials.index') }}">
                                <i class="bi bi-chat-quote me-2"></i>Testimoni
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/reports*') ? 'active fw-bold text-white' : '' }}" href="{{ route('admin.reports.index') }}">
                                <i class="bi bi-file-earmark-text me-2"></i>Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/admins*') ? 'active fw-bold text-white' : '' }}" href="{{ url('/admin/admins') }}">
                                <i class="bi bi-shield-lock me-2"></i>Akun Admin
                            </a>
                        </li>
                    </ul>
                    @endif
                    @endauth

                    <!-- Navigasi sebelah kanan -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Tautan masuk, pendaftaran, dan akun -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Masuk') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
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

        <main class="container-fluid">
            <div class="row">
                <!-- Panel navigasi samping -->
                @auth
                @if(Auth::user()->role === 'admin')
                <div class="col-md-3 col-lg-2 p-0 admin-sidebar d-none d-md-block">
                    <div class="p-3">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">
                                    <i class="bi bi-speedometer2"></i> Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}" href="{{ url('/admin/orders') }}">
                                    <i class="bi bi-bag-check"></i> Penyewaan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/cars*') ? 'active' : '' }}" href="{{ url('/admin/cars') }}">
                                    <i class="bi bi-car-front"></i> Data Mobil
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/drivers*') ? 'active' : '' }}" href="{{ url('/admin/drivers') }}">
                                    <i class="bi bi-person-vcard"></i> Data Sopir
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/customers*') ? 'active' : '' }}" href="{{ url('/admin/customers') }}">
                                    <i class="bi bi-people"></i> Data Penyewa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/fines*') ? 'active' : '' }}" href="{{ url('/admin/fines') }}">
                                    <i class="bi bi-exclamation-triangle"></i> Denda
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}">
                                    <i class="bi bi-chat-quote"></i> Testimoni
                                </a>
                            </li>
                            <li class="nav-item mt-3 border-top pt-3">
                                <a class="nav-link {{ request()->is('admin/reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                                    <i class="bi bi-file-earmark-text"></i> Laporan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/admins*') ? 'active' : '' }}" href="{{ url('/admin/admins') }}">
                                    <i class="bi bi-shield-lock"></i> Akun Admin
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Konten utama -->
                <div class="col-md-9 col-lg-10 p-3 p-md-4">
                    @yield('content')
                </div>
                @else
                <div class="col-md-12 p-3 p-md-4">
                    @yield('content')
                </div>
                @endif
                @else
                <div class="col-md-12 p-3 p-md-4">
                    @yield('content')
                </div>
                @endauth
            </div>
        </main>
    </div>
</body>
</html>
