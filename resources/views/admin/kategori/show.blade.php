
@extends('admin.layouts.app')

@section('title', 'Detail Kategori Aset')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold">Detail Kategori Aset</h3>
        <p class="text-muted">Informasi kategori inventaris kampus.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="mb-4">
                <label class="text-muted mb-1">Nama Kategori</label>
                <h5 class="fw-bold">{{ $kategori->nama_kategori }}</h5>
            </div>

            <div class="mb-4">
                <label class="text-muted mb-1">Deskripsi</label>
                <p>{{ $kategori->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>

            <div class="mb-4">
                <label class="text-muted mb-1">Tanggal Dibuat</label>
                <p>{{ $kategori->created_at->format('d F Y, H:i') }}</p>
            </div>

            <div class="mb-4">
                <label class="text-muted mb-1">Terakhir Diperbarui</label>
                <p>{{ $kategori->updated_at->format('d F Y, H:i') }}</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                   class="btn btn-warning">
                    Edit Kategori
                </a>

                <a href="{{ route('admin.kategori.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
