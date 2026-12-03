@extends('layouts.admin')

@section('title', 'Manajemen Akun Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manajemen Akun Admin</h1>
            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary shadow-sm text-nowrap">
                <i class="bi bi-plus-circle me-1"></i> Tambah Admin Baru
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Daftar Akun Admin</h6>
            </div>
            <div class="card-body">
                <div class="text-muted small mb-3">
                    <i class="bi bi-shield-check text-success me-1"></i> Seluruh akun admin memiliki wewenang penuh dalam operasional dan pengelolaan rental.
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">No</th>
                                <th class="text-nowrap">Nama</th>
                                <th class="text-nowrap">Email</th>
                                <th class="text-nowrap">No. HP</th>
                                <th class="text-nowrap">Alamat</th>
                                <th class="text-nowrap">Terdaftar</th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($admins as $index => $admin)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">
                                    {{ $admin->name }}
                                    @if($admin->id === auth()->id())
                                        <span class="badge bg-light text-primary border border-primary-subtle ms-1">Anda</span>
                                    @endif
                                </td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->phone ?: '-' }}</td>
                                <td>{{ $admin->address ?: '-' }}</td>
                                <td>{{ $admin->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <a href="{{ route('admin.admins.edit', $admin) }}"
                                           class="btn btn-sm btn-warning text-dark fw-bold" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if($admin->id !== auth()->id())
                                            <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun admin \'{{ $admin->name }}\'? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled title="Tidak dapat menghapus akun sendiri">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Belum ada data admin.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
