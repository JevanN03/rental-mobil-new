@extends('layouts.admin')

@section('title', 'Detail Denda')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Denda</h1>
            <a href="{{ route('admin.fines.index') }}" class="btn btn-secondary shadow-sm text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Denda
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-permanent" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show alert-permanent" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            {{-- Detail Denda --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow rounded-3 h-100">
                    <div class="card-header py-3 bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-info-circle me-2"></i>Informasi Denda</h6>
                        <a href="{{ route('admin.fines.edit', $fine) }}" class="btn btn-primary btn-sm text-nowrap">
                            <i class="bi bi-pencil me-1"></i> Edit Denda
                        </a>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <th style="width: 38%;" class="text-muted">ID Penyewaan</th>
                                <td class="fw-bold text-break">#ORD-{{ str_pad($fine->order->id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Nama Penyewa</th>
                                <td class="text-break">{{ $fine->order->user->name ?? '-' }} ({{ $fine->order->user->phone ?? '-' }})</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Kendaraan</th>
                                <td class="text-break">{{ $fine->order->car->name ?? '-' }} ({{ $fine->order->car->plate_number ?? '-' }})</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Jenis Denda</th>
                                <td><span class="badge bg-info text-dark text-wrap text-start">{{ $fine->type_label }}</span></td>
                            </tr>
                            @if($fine->type === 'keterlambatan' && $fine->delay_hours)
                            <tr>
                                <th class="text-muted">Jam Keterlambatan</th>
                                <td><strong>{{ $fine->delay_hours }} Jam</strong></td>
                            </tr>
                            @endif
                            <tr>
                                <th class="text-muted">Nominal Denda</th>
                                <td><h5 class="fw-bold text-danger mb-0">Rp {{ number_format($fine->amount, 0, ',', '.') }}</h5></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Status Pembayaran</th>
                                <td>
                                    @if($fine->status === 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($fine->status === 'payment_uploaded')
                                        <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                                    @elseif($fine->status === 'payment_rejected')
                                        <span class="badge bg-danger">Bukti Ditolak</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar</span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <hr class="my-3">

                        <div class="mb-3">
                            <label class="text-muted small fw-bold d-block mb-1">Catatan / Deskripsi Penyebab Denda:</label>
                            <div class="p-3 bg-light rounded-3 text-dark border-start border-3 border-primary">
                                {{ $fine->description ?? 'Tidak ada deskripsi.' }}
                            </div>
                        </div>

                        @if($fine->proof_image_url)
                        <div>
                            <label class="text-muted small fw-bold d-block mb-1">Foto Bukti Kerusakan / Interior / Surat (Physical Proof):</label>
                            <a href="{{ $fine->proof_image_url }}" target="_blank">
                                <img src="{{ $fine->proof_image_url }}" alt="Foto Bukti Denda" class="img-thumbnail rounded shadow-sm" style="max-height: 150px;">
                            </a>
                            <small class="text-muted d-block mt-1"><i class="bi bi-box-arrow-up-right me-1"></i>Klik gambar untuk melihat ukuran penuh</small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kartu bukti transfer --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow rounded-3 h-100 border-start border-4 border-info">
                    <div class="card-header py-3 bg-info text-white">
                        <h6 class="m-0 font-weight-bold"><i class="bi bi-bank me-2"></i>Bukti Transfer Diupload oleh Penyewa:</h6>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        @if($fine->payment_proof)
                            <div class="text-center bg-light p-3 rounded-3 border">
                                <a href="{{ route('fine-payment-proof.show', $fine->id) }}" target="_blank">
                                    <img src="{{ route('fine-payment-proof.show', $fine->id) }}" alt="Bukti Transfer" class="img-fluid rounded shadow-sm" style="max-height: 280px;">
                                </a>
                                <small class="text-muted d-block mt-2"><i class="bi bi-box-arrow-up-right me-1"></i>Klik gambar untuk melihat ukuran penuh di tab baru</small>
                            </div>
                        @else
                            <div class="text-center py-5 my-auto text-muted">
                                <i class="bi bi-receipt-cutoff text-secondary mb-3" style="font-size: 3.5rem;"></i>
                                <h5>Belum Ada Bukti Transfer</h5>
                                <p class="small mb-0">Penyewa belum mengupload bukti transfer pembayaran denda untuk transaksi ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
