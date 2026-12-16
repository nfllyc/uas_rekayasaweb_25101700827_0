
@extends('admin.layouts.app')

@section('title', 'Edit Aset')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Edit Data Aset</h3>
        <p class="text-muted">Perbarui informasi inventaris aset kampus.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
    <div id="editAsetAlert"></div>

    <form id="formEditAset"
        action="{{ route('admin.aset.update', $aset->id) }}"
        method="POST"
        enctype="multipart/form-data"></form>
            <form action="{{ route('admin.aset.update', $aset->id) }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Aset</label>
                        <select name="kategori_aset_id" class="form-select" required>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    @selected(old('kategori_aset_id', $aset->kategori_aset_id) == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_aset_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <select name="lokasi_id" class="form-select" required>
                            @foreach($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}"
                                    @selected(old('lokasi_id', $aset->lokasi_id) == $lokasi->id)>
                                    {{ $lokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Aset</label>
                        <input type="text" name="kode_aset"
                            class="form-control"
                            value="{{ old('kode_aset', $aset->kode_aset) }}" required>
                        @error('kode_aset')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Aset</label>
                        <input type="text" name="nama_aset"
                            class="form-control"
                            value="{{ old('nama_aset', $aset->nama_aset) }}" required>
                        @error('nama_aset')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text" name="merek" class="form-control"
                        value="{{ old('merek', $aset->merek) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        class="form-control">{{ old('deskripsi', $aset->deskripsi) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            @foreach(['baik', 'rusak ringan', 'rusak berat'] as $kondisi)
                                <option value="{{ $kondisi }}"
                                    @selected(old('kondisi', $aset->kondisi) == $kondisi)>
                                    {{ ucfirst($kondisi) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach(['tersedia', 'dipinjam', 'tidak tersedia'] as $status)
                                <option value="{{ $status }}"
                                    @selected(old('status', $aset->status) == $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Aset</label>

                    @if($aset->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$aset->foto) }}"
                                width="120" class="rounded">
                        </div>
                    @endif

                    <input type="file" name="foto"
                        class="form-control" accept=".jpg,.jpeg,.png">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Format JPG, JPEG, PNG maksimal 2 MB.</small>

                    @error('foto')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" id="btnUpdateAset">
    Simpan Perubahan
</button>
                    <a href="{{ route('admin.aset.index') }}"
                        class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formEditAset');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const button = document.getElementById('btnUpdateAset');
        const alertBox = document.getElementById('editAsetAlert');

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        const formData = new FormData(form);
        formData.set('_method', 'PUT');

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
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
            } else {
                alertBox.innerHTML = `
                    <div class="alert alert-danger">
                        ${data.message || 'Gagal memperbarui data aset.'}
                    </div>
                `;
            }
        })
        .catch(() => {
            alertBox.innerHTML = `
                <div class="alert alert-danger">
                    Terjadi kesalahan saat memperbarui data.
                </div>
            `;
        })
        .finally(() => {
            button.disabled = false;
            button.textContent = 'Simpan Perubahan';
        });
    });
});
</script>
@endpush