
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Peminjaman</h3>
            <p class="text-muted mb-0">Informasi lengkap pengajuan peminjaman aset.</p>
        </div>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row">
                @if(auth()->user()->role === 'admin')
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Nama Peminjam</label>
                        <p class="fw-semibold">{{ $peminjaman->user->name }}</p>
                    </div>
                @endif

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Kode Aset</label>
                    <p class="fw-semibold">{{ $peminjaman->aset->kode_aset }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Nama Aset</label>
                    <p class="fw-semibold">{{ $peminjaman->aset->nama_aset }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Pinjam</label>
                    <p class="fw-semibold">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Kembali</label>
                    <p class="fw-semibold">{{ $peminjaman->tanggal_kembali->format('d/m/Y') }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status</label>
                    <p>
                        <span class="badge bg-warning text-dark">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    </p>
                </div>

                <div class="col-12 mb-3">
                    <label class="text-muted">Keperluan Peminjaman</label>
                    <p>{{ $peminjaman->keperluan ?: '-' }}</p>
                </div>

                <div class="col-12 mb-3">
                    <label class="text-muted">Catatan Admin</label>
                    <p>{{ $peminjaman->catatan_admin ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
