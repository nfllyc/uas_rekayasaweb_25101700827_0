
@extends('admin.layouts.app')

@section('title', 'Detail Lokasi')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Detail Lokasi</h3>
        <p class="text-muted">Informasi lengkap lokasi penyimpanan aset.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="text-muted">Nama Lokasi</label>
                <h5>{{ $lokasi->nama_lokasi }}</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Gedung</label>
                <h5>{{ $lokasi->gedung ?? '-' }}</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Ruangan</label>
                <h5>{{ $lokasi->ruangan ?? '-' }}</h5>
            </div>

            <hr>

            <div class="mb-4">
                <label class="text-muted">Keterangan</label>
                <p>{{ $lokasi->keterangan ?? '-' }}</p>
            </div>

            <a href="{{ route('admin.lokasi.edit', $lokasi->id) }}"
                class="btn btn-warning">Edit</a>

            <a href="{{ route('admin.lokasi.index') }}"
                class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
