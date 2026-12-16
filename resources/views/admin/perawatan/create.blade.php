
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Perawatan Aset</h3>
        <p class="text-muted mb-0">
            Catat kegiatan perawatan dan perubahan kondisi aset.
        </p>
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
            <form action="{{ route('admin.perawatan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Aset</label>
                    <select name="aset_id" class="form-select" required>
                        <option value="">-- Pilih Aset --</option>
                        @foreach($asets as $aset)
                            <option value="{{ $aset->id }}"
                                {{ old('aset_id') == $aset->id ? 'selected' : '' }}>
                                {{ $aset->kode_aset }} - {{ $aset->nama_aset }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Perawatan</label>
                    <input type="date" name="tanggal_perawatan"
                           class="form-control"
                           value="{{ old('tanggal_perawatan', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Perawatan</label>
                    <input type="text" name="jenis_perawatan"
                           class="form-control"
                           value="{{ old('jenis_perawatan') }}"
                           placeholder="Contoh: Perbaikan, Pembersihan, Pemeliharaan"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Perawatan</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi Setelah Perawatan</label>
                    <select name="kondisi_sesudah" class="form-select" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="baik" {{ old('kondisi_sesudah') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak ringan" {{ old('kondisi_sesudah') == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak berat" {{ old('kondisi_sesudah') == 'rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Biaya Perawatan (Rp)</label>
                    <input type="number" name="biaya" class="form-control"
                           min="0" step="0.01"
                           value="{{ old('biaya', 0) }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perawatan
                    </button>

                    <a href="{{ route('admin.perawatan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
