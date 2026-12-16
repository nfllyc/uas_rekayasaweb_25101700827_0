
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Ajukan Peminjaman Aset</h3>
        <p class="text-muted">Lengkapi formulir untuk mengajukan peminjaman aset kampus.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($asets->isEmpty())
                <div class="alert alert-warning">
                    Belum ada aset yang tersedia untuk dipinjam.
                </div>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            @else
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Aset</label>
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

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Pinjam</label>
                            <input type="date"
                                   name="tanggal_pinjam"
                                   class="form-control"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('tanggal_pinjam') }}"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Kembali</label>
                            <input type="date"
                                   name="tanggal_kembali"
                                   class="form-control"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('tanggal_kembali') }}"
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keperluan Peminjaman</label>
                        <textarea name="keperluan"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Jelaskan keperluan peminjaman aset...">{{ old('keperluan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Kirim Pengajuan
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            @endif

        </div>
    </div>
</div>
@endsection
