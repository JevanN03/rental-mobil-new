@extends('layouts.admin')

@section('title', 'Detail Penyewaan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Penyewaan</h1>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary text-nowrap"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show alert-permanent">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($order->status === 'cancelled' && $order->cancelled_by === 'user')
            @php
                $hasPaidDp = in_array($order->payment_status, ['dp_uploaded', 'partially_paid', 'rest_uploaded', 'paid']) || !empty($order->payment_proof_dp);
            @endphp
            @if($hasPaidDp)
                <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 p-3 alert-permanent">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-warning"></i>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Penyewaan Dibatalkan oleh Penyewa</h6>
                            <p class="mb-0 text-dark small">Penyewaan ini telah dibatalkan oleh penyewa. Karena penyewa sudah melakukan pembayaran DP, <strong>mohon segera hubungi penyewa melalui email atau no. telepon yang ada pada data penyewa</strong> untuk proses pengembalian dana (refund).</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4 p-3 alert-permanent">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill fs-3 me-3 text-info"></i>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Penyewaan Dibatalkan oleh Penyewa</h6>
                            <p class="mb-0 text-dark small">Penyewaan ini telah dibatalkan oleh penyewa sebelum melakukan pembayaran DP.</p>
                        </div>
                    </div>
                </div>
            @endif
        @elseif($order->status === 'cancelled' && $order->cancelled_by === 'system')
            <div class="alert alert-secondary border-0 shadow-sm rounded-3 mb-4 p-3 alert-permanent">
                <div class="d-flex align-items-center">
                    <i class="bi bi-clock-history fs-3 me-3 text-secondary"></i>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Penyewaan Dibatalkan Otomatis oleh Sistem</h6>
                        <p class="mb-0 text-dark small">Penyewaan ini dibatalkan secara otomatis oleh sistem karena penyewa tidak melakukan pembayaran DP dalam batas waktu 1 jam.</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h6 class="m-0 font-weight-bold text-dark">
                            Informasi Penyewaan #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @if($order->extended_from_order_id)
                                <a href="{{ route('admin.orders.edit', $order->extended_from_order_id) }}" class="badge bg-info text-dark text-decoration-none shadow-sm px-3 py-2 rounded-2 text-wrap text-start"><i class="bi bi-clock-history me-1"></i> Perpanjangan dari #ORD-{{ str_pad($order->extended_from_order_id, 4, '0', STR_PAD_LEFT) }}</a>
                            @endif
                            @if($order->status === 'completed_extended' && $order->extensions->isNotEmpty())
                                @php $extOrder = $order->extensions->first(); @endphp
                                <a href="{{ route('admin.orders.edit', $extOrder->id) }}" class="badge bg-secondary text-white text-decoration-none shadow-sm px-3 py-2 rounded-2 text-wrap text-start"><i class="bi bi-arrow-right-short me-1"></i> Diperpanjang ke #ORD-{{ str_pad($extOrder->id, 4, '0', STR_PAD_LEFT) }}</a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Data Penyewa -->
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-fill me-1"></i> Data Penyewa</h6>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Nama Lengkap</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $order->user->name }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">No. Telepon / WhatsApp</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $order->user->phone ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Email</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $order->user->email }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Tanggal Lahir</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $order->birth_date ? \Carbon\Carbon::parse($order->birth_date)->format('d M Y') . ' (' . ($order->age ?? \Carbon\Carbon::parse($order->birth_date)->age) . ' Tahun)' : ($order->age ? $order->age . ' Tahun' : '-') }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-bold">Alamat Lengkap</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $order->address ?? '-' }}</div>
                        </div>

                        <hr class="my-3">

                        <!-- Detail Kendaraan & Layanan -->
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-car-front-fill me-1"></i> Detail Kendaraan & Layanan</h6>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Mobil</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span><strong>{{ $order->car->name }}</strong> ({{ $order->car->plate_number }})</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Spesifikasi Mobil</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ strtoupper($order->car->transmission) }} | {{ ucfirst($order->car->fuel_type) }} | {{ $order->car->capacity }} Kursi</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Jenis Layanan</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $order->service_type == 'dengan_sopir' ? 'Dengan Sopir (Termasuk BBM)' : 'Lepas Kunci (Tanpa Sopir)' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Tipe Sewa</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $order->rent_type == 'jam' ? 'Sewa Per Jam' : 'Sewa Per Hari' }}</div>
                        </div>
                        @if($order->driver)
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Sopir Ditugaskan</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $order->driver->name }} ({{ $order->driver->phone }})</div>
                        </div>
                        @endif
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-bold">Lokasi Penjemputan / Serah Terima</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $order->service_type == 'dengan_sopir' ? ($order->pickup_location ?? '-') : 'Kantor Bali Sentosa Rent Car (Jl. Kusuma Bangsa No. 53 X, Denpasar)' }}</div>
                        </div>

                        <hr class="my-3">

                        <!-- Waktu & Durasi Sewa -->
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-event-fill me-1"></i> Waktu & Durasi Sewa</h6>
                        @php
                            $startDate = \Carbon\Carbon::parse($order->start_date);
                            $endDate = \Carbon\Carbon::parse($order->end_date);
                            if ($order->rent_type === 'jam') {
                                $diffHours = ceil($startDate->diffInMinutes($endDate) / 60);
                                $durationText = $diffHours . ' Jam';
                            } else {
                                $diffDays = ceil($startDate->diffInMinutes($endDate) / 1440);
                                $durationText = max(1, $diffDays) . ' Hari';
                            }
                        @endphp
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Waktu Mulai</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $startDate->format('d M Y, H:i') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted fw-bold">Waktu Selesai</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span>{{ $endDate->format('d M Y, H:i') }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-bold">Total Durasi</div>
                            <div class="col-sm-8"><span class="d-none d-sm-inline">: </span><span class="badge bg-primary px-2 py-1 fs-6">{{ $durationText }}</span></div>
                        </div>

                        <hr class="my-3">

                        <!-- Dokumen & Catatan -->
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-file-earmark-text-fill me-1"></i> Dokumen & Catatan</h6>
                        @if($order->identity_doc_path)
                        <div class="row mb-2 align-items-center">
                            <div class="col-sm-4 text-muted fw-bold mb-1 mb-sm-0">Dokumen Identitas</div>
                            <div class="col-sm-8">
                                <span class="d-none d-sm-inline">: </span><a href="{{ route('admin.identity-doc.show', $order->id) }}" target="_blank" class="btn btn-sm btn-primary ms-sm-1">
                                    <i class="bi bi-file-earmark-image"></i> Lihat Dokumen Identitas
                                </a>
                            </div>
                        </div>
                        @endif
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted fw-bold">Catatan Tambahan</div>
                            <div class="col-sm-8 text-break"><span class="d-none d-sm-inline">: </span>{{ $order->notes ?: '-' }}</div>
                        </div>

                        <hr class="my-4">
                        
                        <h6 class="fw-bold mb-3 mt-4">Rincian Biaya Pembayaran</h6>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Biaya Mobil</div>
                            <div class="col-sm-8 text-muted"><span class="d-none d-sm-inline">: </span>Rp {{ number_format($order->car_cost ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Biaya Sopir</div>
                            <div class="col-sm-8 text-muted"><span class="d-none d-sm-inline">: </span>Rp {{ number_format($order->driver_cost ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4 fw-bold text-dark fs-5">Total Biaya</div>
                            <div class="col-sm-8 fw-bold text-dark fs-5"><span class="d-none d-sm-inline">: </span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <div class="col-sm-4">Down Payment (DP)</div>
                            <div class="col-sm-8 d-flex flex-wrap align-items-center gap-2">
                                <strong><span class="d-none d-sm-inline">: </span>Rp {{ number_format($order->down_payment ?? 0, 0, ',', '.') }}</strong>
                                @if(in_array($order->payment_status, ['paid', 'partially_paid', 'rest_uploaded', 'rest_rejected']))
                                    <span class="badge bg-success px-2 py-1"><i class="bi bi-check-circle me-1"></i>Terverifikasi</span>
                                @elseif($order->payment_status == 'dp_uploaded')
                                    <span class="badge bg-info text-dark px-2 py-1"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi</span>
                                @elseif($order->payment_status == 'dp_rejected')
                                    <span class="badge bg-danger px-2 py-1"><i class="bi bi-x-circle me-1"></i>Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark px-2 py-1">Menunggu Upload</span>
                                @endif
                            </div>
                        </div>
                        <div class="row mb-2 align-items-center">
                            <div class="col-sm-4">Sisa Pembayaran</div>
                            <div class="col-sm-8 d-flex flex-wrap align-items-center gap-2">
                                <strong><span class="d-none d-sm-inline">: </span>Rp {{ number_format($order->remaining_payment ?? 0, 0, ',', '.') }}</strong>
                                @if($order->payment_status == 'paid')
                                    <span class="badge bg-success px-2 py-1"><i class="bi bi-check-circle me-1"></i>Terverifikasi</span>
                                @elseif($order->payment_status == 'rest_uploaded')
                                    <span class="badge bg-info text-dark px-2 py-1"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi</span>
                                @elseif($order->payment_status == 'rest_rejected')
                                    <span class="badge bg-danger px-2 py-1"><i class="bi bi-x-circle me-1"></i>Ditolak</span>
                                @else
                                    <span class="badge bg-warning text-dark px-2 py-1">Belum Dibayar</span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Bukti pembayaran sewa --}}
                @if($order->payment_proof_dp || $order->payment_proof_rest || in_array($order->payment_status, ['dp_uploaded', 'rest_uploaded', 'dp_rejected', 'rest_rejected']))
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-dark">Bukti Transfer Pembayaran</h6>
                    </div>
                    <div class="card-body">
                        {{-- Bukti transfer uang muka --}}
                        @if($order->payment_proof_dp)
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Bukti Transfer DP (30%)</h6>
                            <div class="text-center mb-3">
                                <a href="{{ route('payment-proof.show', [$order->id, 'dp']) }}" target="_blank">
                                    <img src="{{ route('payment-proof.show', [$order->id, 'dp']) }}" class="img-fluid rounded shadow-sm" alt="Bukti DP" style="max-height: 300px;">
                                </a>
                            </div>

                            @if($order->payment_status === 'dp_rejected')
                            <div class="alert alert-danger alert-permanent mb-0">
                                <i class="bi bi-x-circle me-1"></i> <strong>Bukti DP Ditolak</strong>
                                @if($order->payment_rejected_reason)
                                    <br><small>Alasan: {{ $order->payment_rejected_reason }}</small>
                                @endif
                            </div>
                            @endif
                        </div>
                        @endif

                        {{-- Bukti transfer pelunasan --}}
                        @if($order->payment_proof_rest)
                        <hr>
                        <div class="mt-3">
                            <h6 class="fw-bold mb-3">Bukti Transfer Pelunasan (70%)</h6>
                            <div class="text-center mb-3">
                                <a href="{{ route('payment-proof.show', [$order->id, 'rest']) }}" target="_blank">
                                    <img src="{{ route('payment-proof.show', [$order->id, 'rest']) }}" class="img-fluid rounded shadow-sm" alt="Bukti Pelunasan" style="max-height: 300px;">
                                </a>
                            </div>

                            @if($order->payment_status === 'rest_rejected')
                            <div class="alert alert-danger alert-permanent mb-0">
                                <i class="bi bi-x-circle me-1"></i> <strong>Bukti Pelunasan Ditolak</strong>
                                @if($order->payment_rejected_reason)
                                    <br><small>Alasan: {{ $order->payment_rejected_reason }}</small>
                                @endif
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-light">
                        <h6 class="m-0 font-weight-bold text-dark">Pembaruan Status</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="payment_status" class="form-label fw-bold small text-muted text-uppercase mb-2">Status Pembayaran</label>
                                <select class="form-select form-select-lg shadow-sm" id="payment_status" name="payment_status">
                                    <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Menunggu Upload DP (Unpaid)</option>
                                    <option value="dp_uploaded" {{ $order->payment_status == 'dp_uploaded' ? 'selected' : '' }}>Bukti DP Diupload (Menunggu Verifikasi)</option>
                                    <option value="dp_rejected" {{ $order->payment_status == 'dp_rejected' ? 'selected' : '' }}>Bukti DP Ditolak</option>
                                    <option value="partially_paid" {{ $order->payment_status == 'partially_paid' ? 'selected' : '' }}>DP Terverifikasi (Partially Paid)</option>
                                    <option value="rest_uploaded" {{ $order->payment_status == 'rest_uploaded' ? 'selected' : '' }}>Bukti Pelunasan Diupload (Menunggu Verifikasi)</option>
                                    <option value="rest_rejected" {{ $order->payment_status == 'rest_rejected' ? 'selected' : '' }}>Bukti Pelunasan Ditolak</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Lunas Total (Paid)</option>
                                </select>
                            </div>

                            <div class="mb-4" id="rejectedReasonWrapper" style="display: {{ in_array($order->payment_status, ['dp_rejected', 'rest_rejected']) ? 'block' : 'none' }};">
                                <label for="payment_rejected_reason" class="form-label fw-bold small text-muted text-uppercase mb-2">Alasan Penolakan (Opsional)</label>
                                <textarea class="form-control shadow-sm" id="payment_rejected_reason" name="payment_rejected_reason" rows="2" placeholder="Tuliskan alasan penolakan jika bukti transfer ditolak...">{{ old('payment_rejected_reason', $order->payment_rejected_reason) }}</textarea>
                                <small class="text-muted d-block mt-1">Alasan ini akan dikirimkan dalam email notifikasi kepada penyewa.</small>
                            </div>

                            <div class="mb-4">
                                <label for="status" class="form-label fw-bold small text-muted text-uppercase mb-2">Tahapan Sewa</label>
                                <select class="form-select shadow-sm" id="status" name="status">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu Kepastian (Pending)</option>
                                    <option value="active" {{ $order->status == 'active' ? 'selected' : '' }}>Sedang Disewa (Active)</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai / Kembali (Completed)</option>
                                    <option value="completed_extended" {{ $order->status == 'completed_extended' ? 'selected' : '' }}>Selesai (Diperpanjang) (Completed Extended)</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary d-block w-100 py-2 fw-bold shadow-sm"><i class="bi bi-save me-2"></i> Simpan Perubahan</button>
                        </form>
                    </div>
                </div>

                {{-- Ringkasan kondisi mobil --}}
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-light">
                        <h6 class="m-0 font-weight-bold text-dark">Kondisi Awal Mobil</h6>
                    </div>
                    <div class="card-body text-center">
                        @if($order->carCondition)
                            <div class="mb-3">
                                @if($order->car_condition_confirmed)
                                    <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle me-1"></i> Dikonfirmasi Penyewa</span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-hourglass-split me-1"></i> Belum Dikonfirmasi</span>
                                @endif
                            </div>
                            @if($order->car_condition_confirmed_at)
                            <p class="small text-muted mb-2">Dikonfirmasi pada: {{ $order->car_condition_confirmed_at->format('d M Y, H:i') }}</p>
                            @endif
                            <a href="{{ route('admin.car-conditions.show', $order->carCondition->id) }}" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i> Lihat Detail Kondisi
                            </a>
                        @else
                            <div class="text-muted small py-3">
                                <i class="bi bi-info-circle me-1"></i> Penyewa belum mengonfirmasi kondisi awal mobil.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var paymentSelect = document.getElementById('payment_status');
    var reasonWrapper = document.getElementById('rejectedReasonWrapper');
    if (paymentSelect && reasonWrapper) {
        paymentSelect.addEventListener('change', function() {
            if (this.value === 'dp_rejected' || this.value === 'rest_rejected') {
                reasonWrapper.style.display = 'block';
            } else {
                reasonWrapper.style.display = 'none';
            }
        });
    }
});
</script>
@endsection
