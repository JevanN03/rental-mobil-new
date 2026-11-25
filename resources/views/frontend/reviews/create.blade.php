@extends('layouts.app')

@section('title', 'Beri Ulasan')

@section('content')
<div class="container py-5 mt-4" id="review-container" data-success-message="{{ session('success_review', '') }}">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border border-light-subtle rounded-3 overflow-hidden">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">Beri Ulasan & Penilaian</h5>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    <p class="text-muted mb-4 text-center">Bagaimana pengalaman Anda menyewa mobil di <strong>Bali Sentosa Rent Car</strong>? Ulasan Anda sangat berarti bagi kami untuk terus meningkatkan pelayanan kami.</p>

                    @if(!$canReview)
                        <div class="alert alert-info alert-permanent">Ulasan hanya dapat diberikan setelah menyelesaikan penyewaan.</div>
                    @else
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold d-block mb-3">Penilaian Anda</label>
                            <div class="rating-stars fs-2 text-warning d-flex justify-content-center gap-2" style="cursor: pointer;">
                                <i class="bi bi-star flex-fill star-item" data-value="1"></i>
                                <i class="bi bi-star flex-fill star-item" data-value="2"></i>
                                <i class="bi bi-star flex-fill star-item" data-value="3"></i>
                                <i class="bi bi-star flex-fill star-item" data-value="4"></i>
                                <i class="bi bi-star flex-fill star-item" data-value="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', '') }}">
                            <div id="rating-error" class="text-danger mt-2 small" style="display: none;">Silakan berikan penilaian bintang terlebih dahulu.</div>
                            @error('rating')
                                <div class="text-danger mt-2 small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label fw-bold">Ulasan Anda</label>
                            <textarea name="content" id="content" rows="5" class="form-control @error('content') is-invalid @enderror" placeholder="Ceritakan pengalaman Anda di sini...">{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary py-3 rounded-3 fw-bold shadow-sm">
                                <i class="bi bi-send me-1"></i> Kirim Ulasan
                            </button>
                        </div>
                    </form>
                    @endif

                </div>
            </div>
            

        </div>
    </div>
</div>

@vite('resources/js/frontend/reviews.js')
@endsection
