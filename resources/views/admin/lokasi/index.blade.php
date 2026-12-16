
@extends('admin.layouts.app')

@section('title', 'Data Lokasi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Lokasi</h3>
            <p class="text-muted">Kelola lokasi penyimpanan aset kampus.</p>
        </div>

        <a href="{{ route('admin.lokasi.create') }}" class="btn btn-primary">
            + Tambah Lokasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Lokasi</th>
                            <th>Gedung</th>
                            <th>Ruangan</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lokasis as $lokasi)
                            <tr>
                                <td>{{ $loop->iteration + ($lokasis->currentPage() - 1) * $lokasis->perPage() }}</td>
                                <td>{{ $lokasi->nama_lokasi }}</td>
                                <td>{{ $lokasi->gedung ?? '-' }}</td>
                                <td>{{ $lokasi->ruangan ?? '-' }}</td>
                                <td>{{ $lokasi->keterangan ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.lokasi.show', $lokasi->id) }}"
                                       class="btn btn-sm btn-info text-white">Detail</a>

                                    <a href="{{ route('admin.lokasi.edit', $lokasi->id) }}"
                                       class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.lokasi.destroy', $lokasi->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada data lokasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $lokasis->links() }}
        </div>
    </div>
</div>
@endsection
