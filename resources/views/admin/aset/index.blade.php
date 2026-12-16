
@extends('admin.layouts.app')

@section('title', 'Data Aset')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Aset</h3>
            <p class="text-muted">Kelola inventaris aset kampus.</p>
        </div>

        <a href="{{ route('admin.aset.create') }}" class="btn btn-primary">
            + Tambah Aset
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div id="asetAlert"></div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="asetTable">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody  id="asetTableBody">
                        @forelse($asets as $aset)
                            <tr id="aset-row-{{ $aset->id }}">
                                <td>{{ $loop->iteration + ($asets->currentPage() - 1) * $asets->perPage() }}</td>
                                <td>
                                    @if($aset->foto)
                                        <img src="{{ asset('storage/'.$aset->foto) }}"
                                            width="55" height="55"
                                            style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td>{{ $aset->kode_aset }}</td>
                                <td>{{ $aset->nama_aset }}</td>
                                <td>{{ $aset->kategori->nama_kategori }}</td>
                                <td>{{ $aset->lokasi->nama_lokasi }}</td>
                                <td>{{ ucfirst($aset->kondisi) }}</td>
                                <td>{{ ucfirst($aset->status) }}</td>
                                <td>
                                    <a href="{{ route('admin.aset.show', $aset->id) }}"
                                        class="btn btn-sm btn-info text-white">Detail</a>

                                    <a href="{{ route('admin.aset.edit', $aset->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <button type="button"
    class="btn btn-sm btn-danger btn-hapus-aset"
    data-id="{{ $aset->id }}">
    Hapus
</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    Belum ada data aset.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $asets->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-hapus-aset').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;

            if (!confirm('Yakin ingin menghapus aset ini?')) {
                return;
            }

            fetch(`/admin/aset/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json().then(data => ({
                status: response.status,
                data: data
            })))
            .then(result => {
                const alertBox = document.getElementById('asetAlert');

                alertBox.innerHTML = `
                    <div class="alert alert-${result.data.success ? 'success' : 'danger'}">
                        ${result.data.message}
                    </div>
                `;

                if (result.data.success) {
                    document.getElementById(`aset-row-${id}`)?.remove();
                }
            })
            .catch(error => {
                document.getElementById('asetAlert').innerHTML = `
                    <div class="alert alert-danger">
                        Terjadi kesalahan saat menghapus aset.
                    </div>
                `;
            });
        });
    });
});
</script>
@endpush