
@extends('admin.layouts.app')

@section('title', 'Detail Aset')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Detail Data Aset</h3>
        <p class="text-muted">Informasi lengkap inventaris aset kampus.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($aset->foto)
                <div class="mb-4">
                    <img src="{{ asset('storage/'.$aset->foto) }}"
                        alt="{{ $aset->nama_aset }}"
                        width="200" class="rounded shadow-sm">
                </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted">Kode Aset</label>
                    <h5>{{ $aset->kode_aset }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Nama Aset</label>
                    <h5>{{ $aset->nama_aset }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Kategori</label>
                    <h5>{{ $aset->kategori->nama_kategori }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Lokasi</label>
                    <h5>{{ $aset->lokasi->nama_lokasi }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Merek</label>
                    <h5>{{ $aset->merek ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Kondisi</label>
                    <h5>{{ ucfirst($aset->kondisi) }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status</label>
                    <h5>{{ ucfirst($aset->status) }}</h5>
                </div>

                <div class="col-12 mb-4">
                    <label class="text-muted">Deskripsi</label>
                    <p>{{ $aset->deskripsi ?? '-' }}</p>
                </div>
            </div>

            <a href="{{ route('admin.aset.edit', $aset->id) }}"
                class="btn btn-warning">Edit</a>

            <a href="{{ route('admin.aset.index') }}"
                class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
