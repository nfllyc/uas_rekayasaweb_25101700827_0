
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Peminjaman</h3>
            <p class="text-muted mb-0">
                Kelola pengajuan dan pengembalian aset kampus.
            </p>
        </div>

        @if(auth()->user()->role === 'peminjam')
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                + Ajukan Peminjaman
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Aset</th>

                            @if(auth()->user()->role === 'admin')
                                <th>Peminjam</th>
                            @endif

                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peminjamans as $index => $peminjaman)
                            <tr>
                                <td>
                                    {{ $peminjamans->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $peminjaman->aset->nama_aset ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $peminjaman->aset->kode_aset ?? '-' }}
                                    </small>
                                </td>

                                @if(auth()->user()->role === 'admin')
                                    <td>
                                        {{ $peminjaman->user->name ?? '-' }}
                                    </td>
                                @endif

                                <td>
                                    {{ $peminjaman->tanggal_pinjam?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $peminjaman->tanggal_kembali?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td>
                                    @if($peminjaman->status === 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($peminjaman->status === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($peminjaman->status === 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @elseif($peminjaman->status === 'dikembalikan')
                                        <span class="badge bg-secondary">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-light text-dark">
                                            {{ ucfirst($peminjaman->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('peminjaman.show', $peminjaman->id) }}"
                                       class="btn btn-sm btn-outline-primary mb-1">
                                        Detail
                                    </a>

                                    @if(auth()->user()->role === 'admin' && $peminjaman->status === 'menunggu')
                                        <form action="{{ route('peminjaman.update', $peminjaman->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="disetujui">

                                            <button type="submit" class="btn btn-sm btn-success mb-1">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('peminjaman.update', $peminjaman->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="ditolak">

                                            <button type="submit" class="btn btn-sm btn-danger mb-1">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    @if(auth()->user()->role === 'admin' && $peminjaman->status === 'disetujui')
                                        <form action="{{ route('peminjaman.update', $peminjaman->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="dikembalikan">

                                            <button type="submit"
                                                    class="btn btn-sm btn-secondary mb-1"
                                                    onclick="return confirm('Konfirmasi pengembalian aset ini?')">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                    class="text-center text-muted py-4">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $peminjamans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
