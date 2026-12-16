
@extends('admin.layouts.app')

@section('title', 'Tambah Aset')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Data Aset</h3>
        <p class="text-muted">Masukkan informasi inventaris aset kampus.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div id="formAsetAlert"></div>
            <form id="formTambahAset"
    action="{{ route('admin.aset.store') }}"
    method="POST"
    enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Aset</label>
                        <select name="kategori_aset_id" class="form-select @error('kategori_aset_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_aset_id') == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_aset_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <select name="lokasi_id" class="form-select @error('lokasi_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" @selected(old('lokasi_id') == $lokasi->id)>
                                    {{ $lokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Aset</label>
                        <input type="text" name="kode_aset" value="{{ old('kode_aset') }}"
                            class="form-control @error('kode_aset') is-invalid @enderror"
                            placeholder="Contoh: AST011" required>
                        @error('kode_aset')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Aset</label>
                        <input type="text" name="nama_aset" value="{{ old('nama_aset') }}"
                            class="form-control @error('nama_aset') is-invalid @enderror"
                            placeholder="Masukkan nama aset" required>
                        @error('nama_aset')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text" name="merek" value="{{ old('merek') }}"
                        class="form-control @error('merek') is-invalid @enderror"
                        placeholder="Contoh: Lenovo, Epson, Canon">
                    @error('merek')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Deskripsi aset">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="baik" @selected(old('kondisi', 'baik') == 'baik')>Baik</option>
                            <option value="rusak ringan" @selected(old('kondisi') == 'rusak ringan')>Rusak Ringan</option>
                            <option value="rusak berat" @selected(old('kondisi') == 'rusak berat')>Rusak Berat</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="tersedia" @selected(old('status', 'tersedia') == 'tersedia')>Tersedia</option>
                            <option value="dipinjam" @selected(old('status') == 'dipinjam')>Dipinjam</option>
                            <option value="tidak tersedia" @selected(old('status') == 'tidak tersedia')>Tidak Tersedia</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Aset</label>
                    <input type="file" name="foto"
                        class="form-control @error('foto') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png">
                    <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" id="btnSimpanAset"> Simpan Aset </button>
                    <a href="{{ route('admin.aset.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    console.log();
const form = document.getElementById('formTambahAset');
alert(form ? '');
form.addEventListener('invalid', function (e) {
    console.log('INPUT TIDAK VALID:', e.target.name);
}, true);

    form.addEventListener('submit', function (e) {
        console.log('TOMBOL SIMPAN DIKLIK');
        e.preventDefault();

        const button = document.getElementById('btnSimpanAset');
        const alertBox = document.getElementById('formAsetAlert');

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(form)
        })
        .then(async response => {
            const data = await response.json();
            return { response, data };
        })
        .then(({ response, data }) => {
            if (response.ok && data.success) {
                alertBox.innerHTML = `
                    <div class="alert alert-success">${data.message}</div>
                `;

                form.reset();
            } else {
                alertBox.innerHTML = `
                    <div class="alert alert-danger">
                        ${data.message || 'Gagal menambahkan aset.'}
                    </div>
                `;
            }
        })
        .catch(() => {
            alertBox.innerHTML = `
                <div class="alert alert-danger">
                    Terjadi kesalahan saat menyimpan data.
                </div>
            `;
        })
        .finally(() => {
            button.disabled = false;
            button.textContent = 'Simpan Aset';
        });
    });
</script>
@endpush