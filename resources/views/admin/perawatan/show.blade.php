
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Detail Perawatan Aset</h3>
            <p class="text-muted mb-0">Informasi lengkap riwayat perawatan aset.</p>
        </div>

        <a href="{{ route('admin.perawatan.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Informasi Aset</h5>

            <table class="table table-bordered">
                <tr>
                    <th width="30%">Kode Aset</th>
                    <td>{{ $perawatan->aset->kode_aset ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Aset</th>
                    <td>{{ $perawatan->aset->nama_aset ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Perawatan</th>
                    <td>{{ $perawatan->tanggal_perawatan->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th>Jenis Perawatan</th>
                    <td>{{ $perawatan->jenis_perawatan }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $perawatan->deskripsi }}</td>
                </tr>
                <tr>
                    <th>Kondisi Sebelum</th>
                    <td>{{ ucfirst($perawatan->kondisi_sebelum) }}</td>
                </tr>
                <tr>
                    <th>Kondisi Sesudah</th>
                    <td>{{ ucfirst($perawatan->kondisi_sesudah) }}</td>
                </tr>
                <tr>
                    <th>Biaya Perawatan</th>
                    <td>Rp {{ number_format($perawatan->biaya, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Petugas</th>
                    <td>{{ $perawatan->user->name ?? '-' }}</td>
                </tr>
            </table>

        </div>
    </div>
</div>
@endsection
