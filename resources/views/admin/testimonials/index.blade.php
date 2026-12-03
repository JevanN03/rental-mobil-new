@extends('layouts.admin')

@section('title', 'Manajemen Testimoni')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Testimoni</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show alert-permanent" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show alert-permanent" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-dark">Daftar Testimoni</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-nowrap">No</th>
                            <th width="20%" class="text-nowrap">Nama Penyewa</th>
                            <th width="10%" class="text-nowrap">Rating</th>
                            <th width="40%" class="text-nowrap">Isi Testimoni</th>
                            <th width="10%" class="text-nowrap">Status</th>
                            <th width="15%" class="text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($testimonials as $testimonial)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $testimonial->user->name ?? $testimonial->name }}</strong>
                                </td>
                                <td>
                                    <div class="text-warning">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= $testimonial->rating)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </td>
                                <td>{{ Str::limit($testimonial->content, 80) }}</td>
                                <td>
                                    @if ($testimonial->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <form action="{{ route('admin.testimonials.toggle-active', $testimonial) }}" method="POST" class="d-inline me-1">
                                            @csrf
                                            @if ($testimonial->is_active)
                                                <button type="submit" class="btn btn-sm btn-warning text-white" title="Sembunyikan dari Beranda">
                                                    <i class="bi bi-eye-slash-fill"></i>
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-success" title="Tampilkan di Beranda">
                                                    <i class="bi bi-eye-fill"></i>
                                                </button>
                                            @endif
                                        </form>
                                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data testimoni.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $testimonials->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
