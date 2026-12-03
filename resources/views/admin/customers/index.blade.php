@extends('layouts.admin')

@section('title', 'Data Penyewa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">Data Penyewa</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-permanent" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-dark">Daftar Penyewa</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.customers.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, email, atau no. HP penyewa..." value="{{ $search ?? '' }}">
                        <button class="btn btn-primary text-white" type="submit"><i class="bi bi-search"></i> Cari</button>
                        @if($search ?? false)
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary text-white" title="Batal Cari"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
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
                            @forelse ($customers as $customer)
                            <tr>
                                <td>{{ $loop->iteration + $customers->firstItem() - 1 }}</td>
                                <td class="fw-bold">{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->phone ?: '-' }}</td>
                                <td>{{ $customer->address ?: '-' }}</td>
                                <td>{{ $customer->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-primary text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-warning text-dark fw-bold" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus penyewa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Belum ada data penyewa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
