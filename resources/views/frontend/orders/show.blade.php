@extends('layouts.app')

@section('title', 'Detail Penyewaan')

@section('content')
<div class="container py-5">
    <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="fw-bold mb-0" style="color: var(--bs-primary);">Detail Penyewaan</h3>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary text-white btn-sm rounded-3 text-nowrap"><i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat</a>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="text-muted small">ID Penyewaan: <strong class="text-dark">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong></span>
                        <span class="text-muted small text-nowrap"><i class="bi bi-calendar3 me-1"></i> <span class="local-datetime" data-utc="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->format('d M Y, H:i') }}</span></span>
                    </div>
                    
                    @php
                        $normalNotes = $order->notes;
                        if ($normalNotes && preg_match('/^(Perpanjangan sewa dari ID Pesanan #ORD-\d+\.)\s*(.*)$/si', $normalNotes, $matches)) {
                            $normalNotes = trim($matches[2]);
                        }
                    @endphp

                    @if($order->extended_from_order_id)
                    <div class="mt-2 text-start">
                        <a href="{{ route('orders.show', $order->extended_from_order_id) }}" class="badge bg-info text-dark px-3 py-2 rounded-2 text-decoration-none shadow-sm text-wrap text-start mw-100"><i class="bi bi-clock-history me-1"></i> Perpanjangan dari #ORD-{{ str_pad($order->extended_from_order_id, 4, '0', STR_PAD_LEFT) }}</a>
                    </div>
                    @endif

                    @if($order->status === 'completed_extended' && $order->extensions->isNotEmpty())
                        @php $extOrder = $order->extensions->first(); @endphp
                        <div class="mt-2 text-start">
                            <a href="{{ route('orders.show', $extOrder->id) }}" class="badge bg-info text-dark px-3 py-2 rounded-2 text-decoration-none shadow-sm text-wrap text-start mw-100"><i class="bi bi-arrow-right-short me-1"></i> Diperpanjang ke #ORD-{{ str_pad($extOrder->id, 4, '0', STR_PAD_LEFT) }}</a>
                        </div>
                    @endif

                    <hr class="mt-3 mb-0 border-light">
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-5 text-center text-md-start mb-3 mb-md-0">
                            @if ($order->car->image_path)
                                <img src="{{ asset($order->car->image_path) }}" class="img-fluid rounded-3" alt="{{ $order->car->brand }}" style="width: 100%; height: 180px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center w-100" style="height: 180px;">
                                    <i class="bi bi-car-front text-muted" style="font-size: 5rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <h4 class="fw-bold mb-2">{{ $order->car->name }}</h4>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-light text-dark border"><i class="bi bi-people me-1"></i> {{ $order->car->capacity }} Kursi</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-gear me-1"></i> {{ $order->car->transmission == 'AT' ? 'Otomatis' : 'Manual' }}</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-fuel-pump me-1"></i> {{ $order->car->fuel_type }}</span>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <span class="d-block text-muted small">Plat Nomor</span>
                                    <strong class="text-dark fw-bold">{{ $order->car->plate_number }}</strong>
                                </div>
                                <div class="col-6">
                                    <span class="d-block text-muted small">Layanan</span>
                                    <strong class="text-dark fw-bold">{{ $order->service_type == 'dengan_sopir' ? 'Dengan Sopir' : 'Lepas Kunci' }}</strong>
                                </div>
                            </div>
                            @if($order->driver)
                            <div class="bg-light p-3 rounded-3 mt-3">
                                <span class="d-block text-muted small mb-1">Informasi Sopir</span>
                                <div class="d-flex align-items-center">
                                    @if($order->driver->image_path)
                                        <img src="{{ asset($order->driver->image_path) }}" alt="{{ $order->driver->name }}" class="rounded-circle me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                    @else
                                        <i class="bi bi-person-badge fs-3 text-secondary me-3"></i>
                                    @endif
                                    <div>
                                        <strong class="d-block">{{ $order->driver->name }}</strong>
                                        <span class="text-muted small"><i class="bi bi-telephone me-1"></i> {{ $order->driver->phone }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-2 mb-3">Jadwal Sewa</h6>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="bg-light p-3 rounded-3 border-start border-4 border-success h-100">
                                <span class="d-block text-muted small"><i class="bi bi-calendar-event me-1"></i> Waktu Mulai</span>
                                <strong class="d-block mt-1">{{ \Carbon\Carbon::parse($order->start_date)->format('l, d M Y') }}</strong>
                                <span class="text-primary fw-bold">{{ \Carbon\Carbon::parse($order->start_date)->format('H:i') }} WITA</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light p-3 rounded-3 border-start border-4 border-danger h-100">
                                <span class="d-block text-muted small"><i class="bi bi-calendar-check me-1"></i> Waktu Selesai</span>
                                <strong class="d-block mt-1">{{ \Carbon\Carbon::parse($order->end_date)->format('l, d M Y') }}</strong>
                                <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($order->end_date)->format('H:i') }} WITA</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-2 mb-3">Detail Tambahan</h6>
                    
                    {{-- Data Penyewa --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Nama Lengkap Penyewa</span>
                            <strong>{{ $order->user->name }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Email</span>
                            <strong class="text-break">{{ $order->user->email }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">No. Telepon / WhatsApp</span>
                            <strong class="text-break">{{ $order->user->phone ?? '-' }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Tanggal Lahir / Usia</span>
                            <strong>
                                {{ $order->birth_date ? \Carbon\Carbon::parse($order->birth_date)->format('d M Y') : '-' }} 
                                ({{ $order->age ?? \Carbon\Carbon::parse($order->birth_date)->age }} Tahun)
                            </strong>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Alamat Lengkap</span>
                            <strong class="text-break">{{ $order->address ?? $order->user->address ?? '-' }}</strong>
                        </div>
                        @if($order->identity_doc_path)
                        <div class="col-12">
                            <span class="text-muted small d-block">Dokumen Identitas</span>
                            <a href="{{ route('identity-doc.show', $order->id) }}" target="_blank" class="btn btn-sm btn-primary mt-1 px-3">
                                <i class="bi bi-file-earmark-person-fill me-1"></i> Lihat Dokumen Identitas
                            </a>
                        </div>
                        @endif
                    </div>

                    @if($order->pickup_location || $normalNotes)
                        <hr class="border-light my-3">
                        <ul class="list-group list-group-flush mb-0">
                            @if($order->pickup_location)
                            <li class="list-group-item px-0 py-2 border-0">
                                <span class="text-muted small d-block">Titik Jemput (Sopir)</span>
                                <strong>{{ $order->pickup_location }}</strong>
                            </li>
                            @endif
                            @if($normalNotes)
                            <li class="list-group-item px-0 py-2 border-0">
                                <span class="text-muted small d-block">Catatan Khusus</span>
                                <strong class="text-dark">{{ $normalNotes }}</strong>
                            </li>
                            @endif
                        </ul>
                    @endif
                </div>
            </div>

            {{-- Kondisi mobil --}}
            @if($order->carCondition)
            <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-2">
                        <h5 class="fw-bold mb-0 d-flex align-items-center"><i class="bi bi-clipboard-check me-2 text-primary"></i><span>Kondisi Awal Mobil</span></h5>
                        @if($order->car_condition_confirmed)
                            <span class="badge bg-success px-3 py-2 rounded-2 d-inline-flex align-items-center flex-shrink-0"><i class="bi bi-check-circle me-1"></i> Dikonfirmasi</span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-2 d-inline-flex align-items-center flex-shrink-0"><i class="bi bi-hourglass-split me-1"></i> Belum Dikonfirmasi</span>
                        @endif
                    </div>
                    <hr class="mt-3 mb-0 border-light">
                </div>
                <div class="card-body p-4">
                    @php
                        $categories = [
                            'eksterior' => ['label' => 'Eksterior', 'icon' => 'bi-car-front', 'badge' => 'bg-primary'],
                            'interior' => ['label' => 'Interior', 'icon' => 'bi-ev-front', 'badge' => 'bg-info text-dark'],
                            'ban' => ['label' => 'Ban & Velg', 'icon' => 'bi-circle', 'badge' => 'bg-warning text-dark'],
                            'mesin' => ['label' => 'Mesin', 'icon' => 'bi-gear', 'badge' => 'bg-danger'],
                        ];
                    @endphp

                    <div class="row g-3 mb-4">
                        @foreach($categories as $catKey => $catData)
                        @php
                            $catPhotos = $order->carCondition->photosByCategory($catKey);
                        @endphp
                        <div class="col-md-6">
                            <div class="card border rounded-3 bg-light h-100">
                                <div class="card-header bg-white py-2">
                                    <span class="fw-bold small text-dark"><i class="bi {{ $catData['icon'] }} me-1 text-primary"></i> {{ $catData['label'] }}</span>
                                </div>
                                <div class="card-body p-3">
                                    @if($catPhotos->count() > 0)
                                        <div class="row g-2">
                                            @foreach($catPhotos as $photo)
                                            <div class="col-12">
                                                <div class="bg-white p-2 rounded border shadow-sm">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <a href="{{ route('car-condition-photo.show', $photo->id) }}" target="_blank" style="flex-shrink: 0;">
                                                            <img src="{{ route('car-condition-photo.show', $photo->id) }}" class="rounded" alt="{{ $photo->caption ?? 'Foto' }}" style="width: 80px; height: 65px; object-fit: cover;">
                                                        </a>
                                                        <div class="flex-grow-1 overflow-hidden">
                                                            <span class="d-block small text-muted fw-bold" style="font-size: 0.75rem;"><i class="bi bi-pencil-square me-1"></i>Catatan Admin:</span>
                                                            <p class="small mb-0 text-dark" style="word-break: break-word;">{{ $photo->caption ?: 'Tidak ada catatan khusus.' }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-muted small py-2 text-center">
                                            <i class="bi bi-info-circle text-warning me-1"></i> Belum didokumentasikan
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($order->car_condition_confirmed)
                    <div class="alert alert-success alert-permanent mb-0 d-flex align-items-start rounded-3">
                        <i class="bi bi-check-circle-fill fs-4 me-3 mt-1"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Kondisi Awal Telah Dikonfirmasi</h6>
                            <small>Dikonfirmasi pada: {{ $order->car_condition_confirmed_at ? $order->car_condition_confirmed_at->format('d M Y, H:i') : '-' }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 bg-white">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Rincian Pembayaran</h5>
                    
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Biaya Sewa Mobil</span>
                        <span>Rp {{ number_format($order->car_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted small">
                        <span>Biaya Sopir</span>
                        <span>Rp {{ number_format($order->driver_cost, 0, ',', '.') }}</span>
                    </div>
                    <hr class="border-light my-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-dark fs-6" style="font-size: 1.1rem !important;">Total Tagihan</span>
                        <span class="fw-bold text-primary" style="font-size: 1.25rem;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>

                    @if($order->payment_status == 'paid')
                        <div class="alert alert-success alert-permanent mt-4 mb-0 border-0 d-flex align-items-center rounded-3">
                            <i class="bi bi-check-circle-fill fs-3 me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Pembayaran Lunas</h6>
                                <small>Terima kasih atas pembayaran Anda.</small>
                            </div>
                        </div>
                    @elseif(in_array($order->payment_status, ['partially_paid', 'rest_uploaded', 'rest_rejected']))
                        <div class="d-flex justify-content-between mb-2 text-success small">
                            <span>Total Terbayar (DP)</span>
                            <span class="fw-bold">- Rp {{ number_format($order->down_payment, 0, ',', '.') }}</span>
                        </div>
                        <hr class="border-light my-2">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-danger fw-semibold">Sisa Tagihan</span>
                            <span class="fw-bold text-danger fs-6">Rp {{ number_format($order->remaining_payment, 0, ',', '.') }}</span>
                        </div>
                        @if($order->payment_status === 'rest_uploaded')
                            <span class="btn btn-info text-dark w-100 fw-bold py-2 disabled rounded-3"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi Pelunasan</span>
                        @elseif($order->status != 'cancelled')
                            <a href="{{ route('orders.payment', $order->id) }}" class="btn btn-primary w-100 fw-bold shadow-sm py-2 rounded-3"><i class="bi bi-upload me-1"></i>Upload Bukti Pelunasan</a>
                        @endif
                    @else
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Uang Muka (DP 30%)</span>
                            <span class="fw-bold text-primary">Rp {{ number_format($order->down_payment, 0, ',', '.') }}</span>
                        </div>
                        <hr class="border-light my-3">
                        @if($order->payment_status === 'dp_uploaded')
                            <span class="btn btn-info text-dark w-100 fw-bold py-2 disabled rounded-3"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi DP</span>
                        @elseif($order->status != 'cancelled')
                            <a href="{{ route('orders.payment', $order->id) }}" class="btn btn-primary w-100 fw-bold shadow-sm py-2 rounded-3"><i class="bi bi-upload me-1"></i>Upload Bukti DP</a>
                        @endif
                    @endif
                </div>
            </div>

            @if($order->fines->isNotEmpty())
            <!-- Rincian denda -->
            <div class="card border border-light-subtle shadow-sm rounded-3 mb-4 border-start border-4 border-danger bg-white">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-sm-row flex-lg-column flex-xl-row justify-content-between align-items-start align-items-sm-center align-items-lg-start align-items-xl-center gap-2 mb-3">
                        <h6 class="fw-bold text-danger mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Denda Penyewaan</h6>
                        <a href="{{ route('fines.index') }}" class="btn btn-danger btn-sm rounded-3 px-3 text-nowrap">Lihat Halaman Denda</a>
                    </div>
                    @foreach($order->fines as $fine)
                        <div class="p-3 bg-light rounded-3 mb-2">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                <span class="badge bg-info text-dark rounded-2 text-wrap text-start mw-100">{{ $fine->type_label }}</span>
                                <span class="fw-bold text-danger text-nowrap">Rp {{ number_format($fine->amount, 0, ',', '.') }}</span>
                            </div>
                            @if($fine->description)
                                <div class="small text-muted mb-2 text-break">{{ $fine->description }}</div>
                            @endif
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 small border-top pt-2">
                                <span class="text-muted">Status Pembayaran: <strong class="{{ $fine->status === 'paid' ? 'text-success' : 'text-danger' }}">{{ $fine->status === 'paid' ? 'Lunas' : 'Belum Dibayar' }}</strong></span>
                                @if($fine->proof_image_url)
                                    <a href="{{ $fine->proof_image_url }}" target="_blank" class="text-primary text-decoration-none fw-semibold text-nowrap"><i class="bi bi-image me-1"></i>Foto Bukti</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Status penyewaan -->
            <div class="card border border-light-subtle shadow-sm rounded-3 bg-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Status Penyewaan</h6>
                    <div class="d-flex flex-column flex-sm-row flex-lg-column flex-xl-row align-items-start align-items-sm-center align-items-lg-start align-items-xl-center justify-content-between gap-2 mb-3 border-bottom pb-3">
                        <span class="text-muted small">Status Pembayaran</span>
                        @if($order->payment_status == 'paid')
                            <span class="badge bg-success px-3 py-2 rounded-2 d-inline-flex align-items-center"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                        @elseif($order->payment_status == 'partially_paid')
                            <span class="badge bg-info text-dark px-3 py-2 rounded-2 d-inline-flex align-items-center"><i class="bi bi-wallet me-1"></i> DP Terverifikasi</span>
                        @elseif(in_array($order->payment_status, ['dp_uploaded', 'rest_uploaded']))
                            <span class="badge bg-info text-dark px-3 py-2 rounded-2 d-inline-flex align-items-center"><i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi</span>
                        @elseif(in_array($order->payment_status, ['dp_rejected', 'rest_rejected']))
                            <span class="badge bg-danger px-3 py-2 rounded-2 d-inline-flex align-items-center"><i class="bi bi-x-circle me-1"></i> Bukti Ditolak</span>
                        @else
                            <span class="badge bg-primary px-3 py-2 rounded-2 d-inline-flex align-items-center"><i class="bi bi-clock me-1"></i> Menunggu Upload DP</span>
                        @endif
                    </div>
                    <div class="d-flex flex-column flex-sm-row flex-lg-column flex-xl-row align-items-start align-items-sm-center align-items-lg-start align-items-xl-center justify-content-between gap-2">
                        <span class="text-muted small">Status Sewa</span>
                        @if($order->status == 'completed')
                            <span class="badge bg-success text-white px-3 py-2 rounded-2 fw-bold d-inline-flex align-items-center">Selesai</span>
                        @elseif($order->status == 'completed_extended')
                            <span class="badge bg-info text-dark px-3 py-2 rounded-2 fw-bold d-inline-flex align-items-center">Selesai (Diperpanjang)</span>
                        @elseif($order->status == 'active')
                            <span class="badge bg-info text-dark px-3 py-2 rounded-2 fw-bold d-inline-flex align-items-center">Sedang Disewa</span>
                        @elseif($order->status == 'cancelled')
                            <span class="badge bg-danger text-white px-3 py-2 rounded-2 fw-bold d-inline-flex align-items-center">Batal</span>
                        @else
                            <span class="badge bg-primary text-white px-3 py-2 rounded-2 fw-bold d-inline-flex align-items-center">Menunggu</span>
                        @endif
                    </div>
                    @if($order->status == 'active' && $order->extensions->isEmpty())
                    <hr class="border-light my-3">
                    <a href="{{ route('orders.extend', $order->id) }}" class="btn btn-primary text-white w-100 fw-bold shadow-sm py-2 mb-2 rounded-3"><i class="bi bi-clock-history me-2"></i>Perpanjang Sewa</a>
                    @endif

                    @if(in_array($order->status, ['pending', 'active']))
                    <hr class="border-light my-3">
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan penyewaan ini?');">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 fw-bold shadow-sm py-2 rounded-3">
                            <i class="bi bi-x-circle me-1"></i> Batalkan Penyewaan
                        </button>
                    </form>
                    @endif

                    @if($order->status === 'cancelled' && $order->cancelled_by === 'admin')
                    <hr class="border-light my-3">
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-3 mb-0 alert-permanent" style="color: #664d03; background-color: #fff3cd;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-warning"></i>
                            <div class="small">
                                Penyewaan ini telah dibatalkan oleh pihak <strong>Bali Sentosa Rent Car</strong>. Jika Anda ingin mengetahui informasi lebih lanjut mengenai pembatalan penyewaan atau pengembalian dana. Mohon hubungi admin melalui <strong>Email: balisentosarentcar@gmail.com</strong> atau <strong>WhatsApp: +6281246916677</strong>.
                            </div>
                        </div>
                    </div>
                    @elseif($order->status === 'cancelled' && $order->cancelled_by === 'system')
                    <hr class="border-light my-3">
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-3 mb-0 alert-permanent" style="color: #664d03; background-color: #fff3cd;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-clock-history me-2 fs-5 text-warning"></i>
                            <div class="small">
                                Penyewaan ini telah <strong>dibatalkan secara otomatis oleh sistem</strong> karena pembayaran DP tidak diselesaikan dalam batas waktu 1 jam.
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tampilkan waktu UTC sesuai zona waktu pengguna.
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
