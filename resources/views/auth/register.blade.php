@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border border-light-subtle shadow-sm rounded-3 p-4 p-md-5 bg-white">
                
                <!-- Ikon dan judul halaman -->
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-2" style="color: #1a1d20;">Daftar Akun Baru</h3>
                    <p class="text-muted">Bergabunglah dengan Bali Sentosa Rent Car untuk sewa mobil yang mudah.</p>
                </div>

                <div class="card-body p-0">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium text-dark small">{{ __('Nama Lengkap') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person-badge"></i></span>
                                <input id="name" type="text" class="form-control border-start-0 ps-0 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autocomplete="name" autofocus>
                                
                                @error('name')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-medium text-dark small">{{ __('Email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                    <input id="email" type="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="nama@contoh.com" required autocomplete="email">
                                    
                                    @error('email')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-medium text-dark small">Nomor Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-telephone"></i></span>
                                    <input id="phone" type="text" class="form-control border-start-0 ps-0 @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="+62 812 3456 7890" required autocomplete="tel">
                                    
                                    @error('phone')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label for="address" class="form-label fw-medium text-dark small">Alamat</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                                <input id="address" type="text" class="form-control border-start-0 ps-0 @error('address') is-invalid @enderror" name="address" value="{{ old('address') }}" placeholder="Masukkan alamat lengkap Anda" required autocomplete="street-address">
                                
                                @error('address')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Kata Sandi -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-medium text-dark small">{{ __('Kata Sandi') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input id="password" type="password" class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror" name="password" placeholder="Buat kata sandi" required autocomplete="new-password">
                                <button type="button" class="btn bg-white border border-start-0 text-muted toggle-password" data-target="password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Konfirmasi Kata Sandi -->
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-medium text-dark small">{{ __('Konfirmasi Kata Sandi') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-arrow-clockwise"></i></span>
                                <input id="password-confirm" type="password" class="form-control border-start-0 border-end-0 ps-0" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                                <button type="button" class="btn bg-white border border-start-0 text-muted toggle-password" data-target="password-confirm" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Syarat & Ketentuan -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" id="terms" name="terms" required>
                            <label class="form-check-label text-muted small" for="terms">
                                Setuju dengan <a href="{{ route('terms') }}" class="text-decoration-none fw-medium">Syarat & Ketentuan</a>
                            </label>
                            @error('terms')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Tombol kirim -->
                        <div class="mb-4">
                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold shadow-sm">
                                Daftar
                            </button>
                        </div>
                        
                        <!-- Tautan masuk -->
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Masuk Sekarang <i class="bi bi-arrow-right"></i></a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-password').forEach(function(button) {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            }
        });
    });
});
</script>
@endsection
