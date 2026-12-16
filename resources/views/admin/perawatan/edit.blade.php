
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Data Perawatan</h3>
        <p class="text-muted mb-0">Perbarui informasi perawatan aset.</p>
    </div>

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
            <form action="{{ route('admin.perawatan.update', $perawatan->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Aset</label>
                    <input type="text" class="form-control"
                           value="{{ $perawatan->aset->nama_aset ?? '-' }}"
                           disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Perawatan</label>
                    <input type="date" name="tanggal_perawatan"
                           class="form-control"
                           value="{{ old('tanggal_perawatan', $perawatan->tanggal_perawatan->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Perawatan</label>
                    <input type="text" name="jenis_perawatan"
                           class="form-control"
                           value="{{ old('jenis_perawatan', $perawatan->jenis_perawatan) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4" required>{{ old('deskripsi', $perawatan->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Biaya Perawatan (Rp)</label>
                    <input type="number" name="biaya"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('biaya', $perawatan->biaya) }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.perawatan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
