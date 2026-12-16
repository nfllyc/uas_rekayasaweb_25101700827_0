
@extends('admin.layouts.app')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Dashboard Admin</h4>
    <p class="text-muted">
        Selamat datang, {{ Auth::user()->name }}!
    </p>
</div>

<div class="mb-4">
    <h5 class="fw-bold">Ringkasan Sistem</h5>
    <p class="text-muted">
        Informasi inventaris dan peminjaman aset kampus.
    </p>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Total Aset</h6>
            <h3 class="fw-bold text-primary">
                {{ \App\Models\Aset::count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Kategori Aset</h6>
            <h3 class="fw-bold text-primary">
                {{ \App\Models\KategoriAset::count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Lokasi</h6>
            <h3 class="fw-bold text-primary">
                {{ \App\Models\Lokasi::count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="text-muted">Total Pengguna</h6>
            <h3 class="fw-bold text-primary">
                {{ \App\Models\User::count() }}
            </h3>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4 p-4">
    <h5 class="fw-bold">Informasi Admin</h5>
    <p class="text-muted mb-1">
        Anda login sebagai Administrator.
    </p>
    <p class="text-muted mb-0">
        Kelola inventaris, peminjaman, dan perawatan aset kampus
        melalui menu navigasi.
    </p>
</div>

@endsection
