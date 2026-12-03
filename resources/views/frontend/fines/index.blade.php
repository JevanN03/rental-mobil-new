@extends('layouts.app')

@section('title', 'Denda Penyewaan')

@section('content')
<div class="container py-5">
    {{-- Judul halaman --}}
    <div class="mb-4 pb-2 border-bottom">
        <h3 class="fw-bold mb-0" style="color: var(--bs-primary);">
            Denda Penyewaan
        </h3>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4 alert-permanent" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif



    {{-- Daftar denda penyewa --}}
    @forelse ($fines as $fine)
        <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 overflow-hidden bg-white">
            <div class="card-header bg-light border-bottom-0 py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="fw-bold text-dark text-nowrap">
                        <i class="bi bi-receipt me-1 text-primary"></i>Penyewaan #ORD-{{ str_pad($fine->order->id ?? 0, 4, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-2 px-3 py-1 small">
                        <i class="bi bi-clock me-1"></i><span class="local-datetime" data-utc="{{ $fine->created_at->toIso8601String() }}">{{ $fine->created_at->format('d M Y, H:i') }}</span>
                    </span>
                </div>
                <div>
                    @if($fine->status === 'payment_rejected')
                        <span class="badge bg-danger text-white px-3 py-2 rounded-2"><i class="bi bi-x-circle me-1"></i> Bukti Ditolak</span>
                    @elseif($fine->status !== 'paid' && $fine->status !== 'payment_uploaded')
                        <span class="badge bg-danger text-white px-3 py-2 rounded-2"><i class="bi bi-exclamation-circle me-1"></i> Belum Dibayar</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    {{-- Mobil dan ringkasan penyewaan --}}
                    <div class="col-md-4 border-end-md">
                        <div class="d-flex align-items-center mb-3">
                            @if ($fine->order->car->image_path ?? false)
                                <img src="{{ asset($fine->order->car->image_path) }}" alt="{{ $fine->order->car->name }}" class="rounded-3 me-3" style="width: 70px; height: 50px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 70px; height: 50px;">
                                    <i class="bi bi-car-front text-muted fs-4"></i>
                                </div>
                            @endif
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">{{ $fine->order->car->name ?? 'Mobil Tidak Ditemukan' }}</h6>
                                <span class="badge bg-light text-dark border mt-1"><i class="bi bi-card-text me-1"></i> {{ $fine->order->car->plate_number ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="bg-light p-3 rounded-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Tanggal Sewa:</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($fine->order->start_date)->format('d M Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Layanan:</span>
                                <span class="fw-semibold">{{ ($fine->order->service_type ?? '') == 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}</span>
                            </div>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('orders.show', $fine->order_id) }}" class="btn btn-primary btn-sm w-100 rounded-3 shadow-sm">
                                <i class="bi bi-eye me-1"></i> Lihat Detail Penyewaan
                            </a>
                        </div>
                    </div>

                    {{-- Rincian denda --}}
                    <div class="col-md-5 border-end-md">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle me-1 text-primary"></i>Rincian Denda</h6>
                        
                        <div class="row g-2 mb-3">
                            <div class="{{ ($fine->type === 'keterlambatan' && $fine->delay_hours) ? 'col-12 col-sm-6 col-md-12 col-xl-6' : 'col-12' }}">
                                <span class="text-muted small d-block mb-1">Jenis Denda</span>
                                <span class="badge bg-info text-dark px-2 py-1 rounded-2 text-wrap text-start mw-100" style="line-height: 1.4;">{{ $fine->type_label }}</span>
                            </div>
                            @if($fine->type === 'keterlambatan' && $fine->delay_hours)
                            <div class="col-12 col-sm-6 col-md-12 col-xl-6">
                                <span class="text-muted small d-block mb-1">Durasi Keterlambatan</span>
                                <strong class="text-dark">{{ $fine->delay_hours }} jam</strong>
                            </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <span class="text-dark fw-semibold small d-block mb-1">Catatan / Deskripsi Penyebab Denda:</span>
                            <div class="p-3 bg-light rounded-3 border-start border-3 border-primary small text-dark fw-medium text-break">
                                {{ $fine->description ?? 'Tidak ada catatan deskripsi.' }}
                            </div>
                        </div>

                        {{-- Foto bukti jika tersedia --}}
                        @if($fine->proof_image_url)
                        <div>
                            <span class="text-muted small d-block mb-1">Foto Bukti Denda:</span>
                            <a href="{{ $fine->proof_image_url }}" target="_blank" class="d-inline-block" title="Buka Gambar Ukuran Penuh">
                                <img src="{{ $fine->proof_image_url }}" alt="Foto Bukti" class="img-thumbnail rounded-3 shadow-sm hover-zoom" style="height: 75px; width: 100px; object-fit: cover;">
                            </a>
                            <small class="text-muted d-block mt-1"><i class="bi bi-box-arrow-up-right me-1"></i>Klik gambar untuk membuka ukuran penuh</small>
                        </div>
                        @endif
                    </div>

                    {{-- Nominal dan pembayaran denda --}}
                    <div class="col-md-3 d-flex flex-column justify-content-between">
                        <div>
                            <span class="text-muted small d-block">Nominal Denda</span>
                            <h4 class="fw-bold text-danger mb-3">Rp {{ number_format($fine->amount, 0, ',', '.') }}</h4>

                            @if($fine->status === 'paid')
                                <div class="alert alert-success alert-permanent border-0 bg-success bg-opacity-10 text-success p-3 rounded-3 mb-3 small">
                                    <i class="bi bi-check-circle-fill me-1"></i> Pembayaran denda telah lunas dan diverifikasi oleh admin.
                                </div>
                            @elseif($fine->status === 'payment_uploaded')
                                <div class="alert alert-info alert-permanent border-0 bg-info bg-opacity-10 text-dark p-3 rounded-3 mb-3 small">
                                    <div class="fw-bold mb-1 text-info"><i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi:</div>
                                    <span>Bukti transfer denda telah diupload. Admin sedang memverifikasi pembayaran Anda.</span>
                                    @if($fine->payment_proof)
                                        <div class="mt-2">
                                            <a href="{{ route('fine-payment-proof.show', $fine->id) }}" target="_blank" class="btn btn-sm btn-info text-dark w-100 rounded-2">
                                                <i class="bi bi-image me-1"></i> Lihat Bukti Transfer
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @else
                                @if($fine->status === 'payment_rejected' && $fine->payment_rejected_reason)
                                    <div class="alert alert-danger alert-permanent border-0 bg-danger bg-opacity-10 text-danger p-3 rounded-3 mb-3 small">
                                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Bukti Transfer Ditolak:</div>
                                        <div>{{ $fine->payment_rejected_reason }}</div>
                                        <div class="mt-1 text-muted">Silakan upload ulang bukti transfer yang valid.</div>
                                    </div>
                                @endif

                                <div class="alert alert-warning alert-permanent border-0 bg-warning bg-opacity-10 text-dark p-3 rounded-3 mb-3 small">
                                    <div class="fw-bold mb-1"><i class="bi bi-bank me-1"></i> Rekening Transfer Denda:</div>
                                    <div class="font-monospace">Bank BRI</div>
                                    <div class="fw-bold text-primary">4640 0100 0590 538</div>
                                    <div class="text-muted">a.n I Ketut Kresna Andiana</div>
                                </div>

                                {{-- Formulir unggah bukti transfer --}}
                                <form action="{{ route('fines.uploadPaymentProof', $fine->id) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label small text-muted mb-1 fw-semibold">Upload Bukti Transfer</label>
                                        <input type="file" name="payment_proof" class="form-control form-control-sm @error('payment_proof') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg" required>
                                        <div class="form-text text-muted" style="font-size: 0.75rem;">Format: jpeg, png, jpg. Max: 5MB.</div>
                                        @error('payment_proof')
                                            <div class="invalid-feedback small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100 rounded-3 fw-bold py-2 shadow-sm">
                                        <i class="bi bi-upload me-1"></i> Upload Bukti Transfer
                                    </button>
                                </form>
                            @endif
                        </div>


                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border border-light-subtle shadow-sm rounded-3 p-5 text-center my-4 bg-white">
            <div class="py-4">
                <div class="bg-light rounded-circle d-inline-flex p-4 mb-3 text-secondary">
                    <i class="bi bi-check-circle fs-1"></i>
                </div>
                <h5 class="fw-bold mb-2">Tidak Ada Denda Penyewaan</h5>
                <p class="text-muted mb-4 small">Anda tidak memiliki catatan denda penyewaan saat ini. Terima kasih telah menjaga kendaraan dengan baik!</p>
                <a href="{{ route('orders.index') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
                    <i class="bi bi-bag-check me-1"></i> Lihat Riwayat Penyewaan
                </a>
            </div>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $fines->links() }}
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.local-datetime').forEach(function(el) {
            const utcStr = el.getAttribute('data-utc');
            if (utcStr) {
                const date = new Date(utcStr);
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
                const day = String(date.getDate()).padStart(2, '0');
                const month = months[date.getMonth()];
                const year = date.getFullYear();
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                
                el.textContent = `${day} ${month} ${year}, ${hours}:${minutes}`;
            }
        });
    });
</script>
@endsection
