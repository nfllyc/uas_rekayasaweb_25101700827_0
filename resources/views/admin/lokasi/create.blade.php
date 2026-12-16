
@extends('admin.layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Lokasi</h3>
        <p class="text-muted">Tambahkan lokasi penyimpanan aset kampus.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.lokasi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" name="nama_lokasi"
                        class="form-control @error('nama_lokasi') is-invalid @enderror"
                        value="{{ old('nama_lokasi') }}"
                        placeholder="Contoh: Laboratorium Komputer" required>
                    @error('nama_lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gedung</label>
                    <input type="text" name="gedung"
                        class="form-control @error('gedung') is-invalid @enderror"
                        value="{{ old('gedung') }}"
                        placeholder="Contoh: Gedung A">
                    @error('gedung')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ruangan</label>
                    <input type="text" name="ruangan"
                        class="form-control @error('ruangan') is-invalid @enderror"
                        value="{{ old('ruangan') }}"
                        placeholder="Contoh: Ruang 101">
                    @error('ruangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="form-control @error('keterangan') is-invalid @enderror"
                        placeholder="Masukkan keterangan lokasi">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Lokasi
                    </button>
                    <a href="{{ route('admin.lokasi.index') }}"
                        class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
