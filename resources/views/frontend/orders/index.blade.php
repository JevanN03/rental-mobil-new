@extends('layouts.app')

@section('title', 'Riwayat Penyewaan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card border border-light-subtle shadow-sm rounded-3 bg-white">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle text-muted" style="font-size: 5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ Auth::user()->name }}</h5>
                    <p class="text-muted small mb-3 text-break">{{ Auth::user()->email }}</p>
                    <span class="badge bg-primary px-3 py-2 rounded-2">Penyewa</span>
                </div>
                <div class="list-group list-group-flush border-top border-light">
                    <a href="#" class="list-group-item list-group-item-action py-3 border-0 active bg-primary text-white text-decoration-none">
                        <i class="bi bi-clock-history me-2"></i> Riwayat Penyewaan
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <h3 class="fw-bold mb-4" style="color: var(--bs-primary);">Riwayat Penyewaan</h3>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm alert-permanent mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm alert-permanent mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm alert-permanent mb-4" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @forelse($orders as $order)
                <div class="card order-history-card border border-light-subtle shadow-sm rounded-3 mb-4 overflow-hidden bg-white">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <span class="order-history-reference text-muted small">
                                ID Penyewaan: <strong class="text-dark">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                @if($order->extended_from_order_id)
                                    <span class="badge bg-info text-dark ms-1 small rounded-2" style="font-size: 0.75rem;"><i class="bi bi-clock-history me-1"></i>Perpanjangan dari #ORD-{{ str_pad($order->extended_from_order_id, 4, '0', STR_PAD_LEFT) }}</span>
                                @endif
                                @if($order->status === 'completed_extended' && $order->extensions->isNotEmpty())
                                    @php $extOrder = $order->extensions->first(); @endphp
                                    <span class="badge bg-info text-dark ms-1 small rounded-2" style="font-size: 0.75rem;"><i class="bi bi-arrow-right-short me-1"></i>Diperpanjang ke #ORD-{{ str_pad($extOrder->id, 4, '0', STR_PAD_LEFT) }}</span>
                                @endif
                            </span>
                            <span class="text-muted small text-nowrap"><i class="bi bi-calendar3 me-1"></i> {{ $order->created_at->format('d M Y') }}</span>
                        </div>
                        <hr class="mt-2 mb-0 border-light">
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-center gy-4">
                            <div class="col-md-3 col-xl-2 text-center text-md-start">
                                @if ($order->car->image_path)
                                    <img src="{{ asset($order->car->image_path) }}" class="img-fluid rounded" alt="{{ $order->car->brand }}" style="width: 100px; height: 70px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto mx-md-0" style="width: 100px; height: 70px;">
                                        <i class="bi bi-car-front text-muted fs-3"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9 col-xl-4 text-center text-md-start">
                                <h5 class="fw-bold mb-1">{{ $order->car->name }}</h5>
                                <div class="text-muted small mt-2">
                                    <span class="d-block"><i class="bi bi-calendar-event me-1"></i> Mulai: {{ \Carbon\Carbon::parse($order->start_date)->format('d M Y') }}</span>
                                    <span class="d-block"><i class="bi bi-calendar-check me-1"></i> Selesai: {{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-3 text-center">
                                <span class="d-block text-muted small mb-1">Status Pembayaran</span>
                                @if($order->payment_status == 'paid')
                                    <span class="badge bg-success px-3 py-2 rounded-2"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                                @elseif($order->payment_status == 'partially_paid')
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-2"><i class="bi bi-wallet me-1"></i> DP Terverifikasi</span>
                                @elseif($order->payment_status == 'dp_uploaded')
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-2"><i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi DP</span>
                                @elseif($order->payment_status == 'rest_uploaded')
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-2"><i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi Pelunasan</span>
                                @elseif($order->payment_status == 'dp_rejected')
                                    <span class="badge bg-danger px-3 py-2 rounded-2"><i class="bi bi-x-circle me-1"></i> Bukti DP Ditolak</span>
                                @elseif($order->payment_status == 'rest_rejected')
                                    <span class="badge bg-danger px-3 py-2 rounded-2"><i class="bi bi-x-circle me-1"></i> Bukti Pelunasan Ditolak</span>
                                @else
                                    <span class="badge bg-primary px-3 py-2 rounded-2"><i class="bi bi-clock me-1"></i> Menunggu Upload DP</span>
                                @endif
                                
                                <span class="d-block text-muted small mt-2 mb-1">Status Sewa</span>
                                @if($order->status == 'completed')
                                    <span class="badge bg-success rounded-2">Selesai</span>
                                @elseif($order->status == 'completed_extended')
                                    <span class="badge bg-info text-dark rounded-2">Selesai (Diperpanjang)</span>
                                @elseif($order->status == 'active')
                                    <span class="badge bg-info text-dark rounded-2">Sedang Disewa</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="badge bg-danger rounded-2">Batal</span>
                                @else
                                    <span class="badge bg-primary rounded-2">Menunggu</span>
                                @endif
                            </div>
                            <div class="col-md-6 col-xl-3 text-center text-md-end">
                                <span class="d-block text-muted small mb-1">Total Tagihan</span>
                                <h5 class="fw-bold text-primary mb-3">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                                
                                @if(in_array($order->payment_status, ['unpaid', 'dp_rejected']) && $order->status != 'cancelled')
                                    <a href="{{ route('orders.payment', $order->id) }}" class="btn btn-sm btn-primary mb-2 fw-bold shadow-sm w-100 rounded-3"><i class="bi bi-upload me-1"></i>Upload Bukti DP</a>
                                @elseif($order->payment_status == 'dp_uploaded' && $order->status != 'cancelled')
                                    <span class="btn btn-sm btn-info text-dark mb-2 w-100 disabled rounded-3"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi</span>
                                @elseif(in_array($order->payment_status, ['partially_paid', 'rest_rejected']) && $order->status != 'cancelled')
                                    <a href="{{ route('orders.payment', $order->id) }}" class="btn btn-sm btn-primary mb-2 fw-bold shadow-sm w-100 rounded-3"><i class="bi bi-upload me-1"></i>Upload Bukti Pelunasan</a>
                                @elseif($order->payment_status == 'rest_uploaded' && $order->status != 'cancelled')
                                    <span class="btn btn-sm btn-info text-dark mb-2 w-100 disabled rounded-3"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi</span>
                                @endif

                                @if($order->status == 'active' && $order->extensions->isEmpty())
                                    <a href="{{ route('orders.extend', $order->id) }}" class="btn btn-sm btn-primary mb-2 w-100 fw-semibold rounded-3"><i class="bi bi-clock-history me-1"></i> Perpanjang Sewa</a>
                                @endif

                                @if(in_array($order->status, ['pending', 'active']))
                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan penyewaan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger mb-2 w-100 fw-semibold rounded-3">
                                            <i class="bi bi-x-circle me-1"></i> Batalkan Penyewaan
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-secondary text-white w-100 rounded-3">Lihat Detail</a>
                            </div>
                        </div>
                        @if($order->status === 'cancelled' && $order->cancelled_by === 'admin')
                            <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-3 mt-3 mb-0 alert-permanent" style="color: #664d03; background-color: #fff3cd;">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-warning"></i>
                                    <span class="small">
                                        Penyewaan ini telah dibatalkan oleh pihak <strong>Bali Sentosa Rent Car</strong>. Jika Anda ingin mengetahui informasi lebih lanjut mengenai pembatalan penyewaan atau pengembalian dana. Mohon hubungi admin melalui <strong>Email: balisentosarentcar@gmail.com</strong> atau <strong>WhatsApp: +62 813-3936-4877</strong>.
                                    </span>
                                </div>
                            </div>
                        @elseif($order->status === 'cancelled' && $order->cancelled_by === 'system')
                            <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-3 mt-3 mb-0 alert-permanent" style="color: #664d03; background-color: #fff3cd;">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock-history me-2 fs-5 text-warning"></i>
                                    <span class="small">
                                        Penyewaan ini telah <strong>dibatalkan secara otomatis oleh sistem</strong> karena pembayaran DP tidak diselesaikan dalam batas waktu 1 jam.
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5 bg-white rounded-3 shadow-sm border border-light-subtle">
                    <i class="bi bi-bag-x text-muted mb-3 d-block" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mb-2">Belum Ada Penyewaan</h5>
                    <p class="text-muted mb-4">Anda belum pernah melakukan transaksi penyewaan mobil di Bali Sentosa Rent Car.</p>
                    <a href="{{ route('cars.index') }}" class="btn btn-primary fw-bold shadow-sm px-4 rounded-3">Sewa Mobil Sekarang</a>
                </div>
            @endforelse

            <!-- Navigasi halaman. -->
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection
