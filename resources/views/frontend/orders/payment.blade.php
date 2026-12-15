@extends('layouts.app')

@section('title', 'Pembayaran Penyewaan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4 alert-permanent" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4 alert-permanent" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card border border-light-subtle shadow-sm rounded-3 overflow-hidden bg-white">
                <div class="row g-0">
                    {{-- Panel petunjuk pembayaran --}}
                    <div class="col-md-5 bg-light p-4 d-flex flex-column justify-content-start border-bottom border-md-bottom-0 border-end-md">
                        <div class="text-center">
                            <i class="bi bi-bank text-primary mb-3" style="font-size: 4rem;"></i>
                            <h4 class="fw-bold" style="color: var(--bs-primary);">Transfer Bank</h4>
                            <p class="text-muted small">Lakukan transfer ke rekening berikut, lalu upload bukti transfer Anda.</p>
                        </div>

                        {{-- Rekening tujuan transfer --}}
                        <div class="card border-primary rounded-3 mt-3">
                            <div class="card-body text-center py-4">
                                <img src="{{ asset('images/logo_bri.svg') }}" alt="BRI" style="height: 30px;" class="mb-3">
                                <h4 class="fw-bold text-primary mb-1 font-monospace">4640 0100 0590 538</h4>
                                <p class="mb-0 text-muted">a.n. <strong class="text-dark">I Ketut Kresna Andiana</strong></p>
                                <span class="badge bg-primary mt-2">Bank BRI</span>
                            </div>
                        </div>

                        {{-- Petunjuk pelunasan --}}
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 d-flex align-items-start mt-3 mb-0 rounded-3 alert-permanent">
                            <i class="bi bi-info-circle-fill fs-4 text-info me-3 mt-1" style="flex-shrink: 0;"></i>
                            <div class="small">
                                Pelunasan sisa 70% dapat diselesaikan via transfer atau tunai saat pengambilan unit kendaraan bagi sewa lepas kunci. Bagi sewa dengan sopir dapat diselesaikan juga via transfer atau tunai melalui sopir yang sedang bertugas.
                            </div>
                        </div>

                        {{-- Tenggat pembayaran --}}
                        @if($order->payment_deadline && in_array($order->payment_status, ['unpaid', 'dp_rejected']))
                        <div class="bg-primary bg-opacity-10 text-primary p-3 mt-3 text-center border-0 rounded-3 alert-permanent">
                            <i class="bi bi-clock-history me-1"></i>
                            <span class="small fw-semibold">Mohon lakukan pembayaran DP maksimal 1 jam setelah membuat penyewaan.</span>
                            @if(now()->gt($order->payment_deadline))
                                <span class="badge bg-danger mt-2 d-block mx-auto" style="width: fit-content;">Waktu habis</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    {{-- Panel rincian penyewaan --}}
                    <div class="col-md-7 p-4">
                        <div class="d-flex flex-column flex-sm-row flex-md-column flex-lg-row justify-content-between align-items-start align-items-sm-center align-items-md-start align-items-lg-center gap-2 mb-4">
                            <h5 class="fw-bold mb-0">Rincian Penyewaan</h5>
                            @if($order->payment_status === 'unpaid')
                                <span class="badge bg-primary px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start">Menunggu Upload DP (30%)</span>
                            @elseif($order->payment_status === 'dp_uploaded')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi DP</span>
                            @elseif($order->payment_status === 'dp_rejected')
                                <span class="badge bg-danger px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start"><i class="bi bi-x-circle me-1"></i>Bukti DP Ditolak</span>
                            @elseif($order->payment_status === 'partially_paid')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start">DP Lunas (Bayar Sisa)</span>
                            @elseif($order->payment_status === 'rest_uploaded')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi Pelunasan</span>
                            @elseif($order->payment_status === 'rest_rejected')
                                <span class="badge bg-danger px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start"><i class="bi bi-x-circle me-1"></i>Bukti Pelunasan Ditolak</span>
                            @else
                                <span class="badge bg-success px-3 py-2 rounded-2 d-inline-flex align-items-center text-wrap text-start"><i class="bi bi-check-circle me-1"></i>Lunas</span>
                            @endif
                        </div>

                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                                <span class="text-muted">ID Penyewaan</span>
                                <span class="fw-bold">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </li>
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                                <span class="text-muted">Tanggal Penyewaan</span>
                                <span class="fw-bold local-datetime" data-utc="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </li>
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                                <span class="text-muted">Mobil</span>
                                <span class="fw-bold text-end">{{ $order->car->name }}</span>
                            </li>
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                                <span class="text-muted">Jenis Layanan</span>
                                <span class="fw-bold text-primary">{{ $order->service_type == 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}</span>
                            </li>
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                                <span class="text-muted">Periode Sewa</span>
                                <div class="text-end">
                                    <span class="fw-bold d-block">{{ \Carbon\Carbon::parse($order->start_date)->format('d M Y') }}</span>
                                    <small class="text-muted">s/d</small>
                                    <span class="fw-bold d-block">{{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}</span>
                                </div>
                            </li>
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                                <span class="text-muted">Total Harga Keseluruhan</span>
                                <span class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </li>
                        </ul>

                        {{-- Nominal yang harus ditransfer --}}
                        <div class="bg-light p-3 rounded-3 mb-4 text-center border-primary border">
                            <span class="d-block text-muted mb-1">Total Yang Harus Ditransfer Saat Ini</span>
                            <h2 class="fw-bold text-success mb-0">Rp {{ number_format($amountToPay ?? 0, 0, ',', '.') }}</h2>
                            @if(in_array($order->payment_status, ['unpaid', 'dp_rejected']))
                                <small class="text-muted">(Uang Muka / DP 30%)</small>
                            @elseif(in_array($order->payment_status, ['partially_paid', 'rest_rejected']))
                                <small class="text-muted">(Sisa Pembayaran 70%)</small>
                            @endif
                        </div>

                        {{-- Alasan penolakan bukti --}}
                        @if($order->payment_rejected_reason && in_array($order->payment_status, ['dp_rejected', 'rest_rejected']))
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 d-flex align-items-start mb-4 rounded-3 alert-permanent">
                            <i class="bi bi-exclamation-triangle-fill fs-4 text-danger me-3 mt-1 flex-shrink-0"></i>
                            <div class="text-break">
                                <strong class="d-block mb-1">Bukti Transfer Ditolak</strong>
                                <span>{{ $order->payment_rejected_reason }}</span>
                                <br><small class="text-muted">Silakan upload ulang bukti transfer yang benar.</small>
                            </div>
                        </div>
                        @endif

                        {{-- Pratinjau bukti yang sudah diunggah --}}
                        @if($order->payment_status === 'dp_uploaded' && $order->payment_proof_dp)
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 d-flex align-items-start mb-4 rounded-3 alert-permanent">
                            <i class="bi bi-hourglass-split fs-4 text-info me-3 mt-1"></i>
                            <div class="w-100">
                                <strong class="d-block mb-2">Bukti Transfer DP Telah Diupload</strong>
                                <span class="text-muted small">Menunggu verifikasi admin. Anda akan diberitahu setelah admin mengonfirmasi.</span>
                                <div class="mt-2">
                                    <a href="{{ route('payment-proof.show', [$order->id, 'dp']) }}" target="_blank" class="btn btn-sm btn-info text-dark rounded-2">
                                        <i class="bi bi-image me-1"></i> Lihat Bukti DP
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($order->payment_status === 'rest_uploaded' && $order->payment_proof_rest)
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 d-flex align-items-start mb-4 rounded-3 alert-permanent">
                            <i class="bi bi-hourglass-split fs-4 text-info me-3 mt-1"></i>
                            <div class="w-100">
                                <strong class="d-block mb-2">Bukti Transfer Pelunasan Telah Diupload</strong>
                                <span class="text-muted small">Menunggu verifikasi admin.</span>
                                <div class="mt-2">
                                    <a href="{{ route('payment-proof.show', [$order->id, 'rest']) }}" target="_blank" class="btn btn-sm btn-info text-dark rounded-2">
                                        <i class="bi bi-image me-1"></i> Lihat Bukti Pelunasan
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Formulir unggah bukti pembayaran --}}
                        @if(in_array($order->payment_status, ['unpaid', 'dp_rejected']))
                        <form action="{{ route('orders.uploadPaymentProof', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" value="dp">
                            <div class="mb-3">
                                <label for="payment_proof" class="form-label fw-bold"><i class="bi bi-upload me-1"></i> Upload Bukti Transfer DP</label>
                                <input class="form-control @error('payment_proof') is-invalid @enderror" type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png,image/jpg" required>
                                @error('payment_proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Format: jpeg, png, jpg. Max: 5MB.</div>
                            </div>
                            <div id="preview-container" class="mb-3 text-center d-none">
                                <img id="preview-image" src="" alt="Preview" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                            </div>
                            <button type="submit" class="btn btn-primary py-2 px-3 w-100 rounded-3 shadow-sm fw-bold">
                                <i class="bi bi-cloud-upload me-2"></i> Upload Bukti Transfer DP
                            </button>
                        </form>
                        @elseif(in_array($order->payment_status, ['partially_paid', 'rest_rejected']))
                        <form action="{{ route('orders.uploadPaymentProof', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" value="rest">
                            <div class="mb-3">
                                <label for="payment_proof" class="form-label fw-bold"><i class="bi bi-upload me-1"></i> Upload Bukti Transfer Pelunasan</label>
                                <input class="form-control @error('payment_proof') is-invalid @enderror" type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png,image/jpg" required>
                                @error('payment_proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Format: jpeg, png, jpg. Max: 5MB.</div>
                            </div>
                            <div id="preview-container" class="mb-3 text-center d-none">
                                <img id="preview-image" src="" alt="Preview" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                            </div>
                            <button type="submit" class="btn btn-primary py-2 px-3 w-100 rounded-3 shadow-sm fw-bold">
                                <i class="bi bi-cloud-upload me-2"></i> Upload Bukti Transfer Pelunasan
                            </button>
                        </form>


                        @elseif($order->payment_status === 'paid')
                        <div class="alert alert-success border-0 d-flex align-items-center mb-0 rounded-3 alert-permanent">
                            <i class="bi bi-check-circle-fill fs-3 text-success me-3"></i>
                            <div>
                                <strong>Pembayaran Lunas!</strong><br>
                                <small>Terima kasih, seluruh pembayaran telah lunas.</small>
                            </div>
                        </div>
                        @endif

                        <hr class="my-4 text-muted opacity-25">

                        {{-- Navigasi kembali --}}
                        <div>
                            @if(!$order->payment_proof_dp && !$order->payment_proof_rest && in_array($order->payment_status, ['unpaid', 'dp_rejected']))
                                @if($order->extended_from_order_id)
                                    <a href="{{ route('orders.create', ['car_id' => $order->car_id, 'from_order' => $order->id, 'extend_from_id' => $order->extended_from_order_id]) }}" class="btn btn-primary rounded-3 w-100 mb-2">
                                        <i class="bi bi-clock-history me-2"></i> Kembali ke Formulir Perpanjangan
                                    </a>
                                @else
                                    <a href="{{ route('orders.create', ['car_id' => $order->car_id, 'from_order' => $order->id]) }}" class="btn btn-primary rounded-3 w-100 mb-2">
                                        <i class="bi bi-clipboard-check me-2"></i> Kembali ke Formulir Penyewaan
                                    </a>
                                @endif
                            @endif
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary text-white rounded-3 w-100">
                                <i class="bi bi-arrow-left me-2"></i> Ke Riwayat Penyewaan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
    // Pratinjau gambar sebelum dikirim
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('payment_proof');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const previewContainer = document.getElementById('preview-container');
                const previewImage = document.getElementById('preview-image');
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        previewImage.src = ev.target.result;
                        previewContainer.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewContainer.classList.add('d-none');
                }
            });
        }

        // Tampilkan waktu UTC sesuai zona waktu pengguna.
        document.querySelectorAll('.local-datetime, .local-datetime-deadline').forEach(function(el) {
            const utcStr = el.getAttribute('data-utc');
            if (utcStr) {
                const date = new Date(utcStr);
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
                const day = String(date.getDate()).padStart(2, '0');
                const month = months[date.getMonth()];
                const year = date.getFullYear();
                const hours = String(date.getHours()).padStart(2, '0');
                const minutes = String(date.getMinutes()).padStart(2, '0');
                
                let formatted = `${day} ${month} ${year}, ${hours}:${minutes}`;
                
                // Sertakan singkatan zona waktu pada tenggat pembayaran.
                if (el.classList.contains('local-datetime-deadline')) {
                    const offset = -date.getTimezoneOffset() / 60;
                    let tz = '';
                    if (offset === 7) tz = 'WIB';
                    else if (offset === 8) tz = 'WITA';
                    else if (offset === 9) tz = 'WIT';
                    else {
                        const matches = date.toString().match(/\((.+)\)$/);
                        tz = matches ? matches[1] : `GMT${offset >= 0 ? '+' : ''}${offset}`;
                    }
                    formatted += ` ${tz}`;
                }
                
                el.textContent = formatted;
            }
        });
    });
</script>
@endsection
