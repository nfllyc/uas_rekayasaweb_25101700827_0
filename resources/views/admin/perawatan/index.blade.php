
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Riwayat Perawatan Aset</h3>
            <p class="text-muted mb-0">
                Catatan pemeliharaan dan perubahan kondisi aset kampus.
            </p>
        </div>

        <a href="{{ route('admin.perawatan.create') }}" class="btn btn-primary">
            + Tambah Perawatan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Aset</th>
                            <th>Tanggal</th>
                            <th>Jenis Perawatan</th>
                            <th>Kondisi Sebelum</th>
                            <th>Kondisi Sesudah</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($perawatans as $index => $perawatan)
                            <tr>
                                <td>
                                    {{ $perawatans->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $perawatan->aset->nama_aset ?? '-' }}
                                </td>

                                <td>
                                    {{ $perawatan->tanggal_perawatan->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $perawatan->jenis_perawatan }}
                                </td>

                                <td>
                                    {{ ucfirst($perawatan->kondisi_sebelum) }}
                                </td>

                                <td>
                                    {{ ucfirst($perawatan->kondisi_sesudah) }}
                                </td>

                                <td>
                                    {{ $perawatan->user->name ?? '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.perawatan.show', $perawatan->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.perawatan.edit', $perawatan->id) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada riwayat perawatan aset.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $perawatans->links() }}
        </div>
    </div>
</div>
@endsection
