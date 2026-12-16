<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AsetResource;
use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsetApiController extends Controller
{
    public function index()
    {
        $asets = Aset::with(['kategori', 'lokasi'])
            ->latest()
            ->paginate(10);

        return AsetResource::collection($asets)
            ->additional([
                'success' => true,
                'message' => 'Data aset berhasil diambil.',
            ]);
    }

    public function show($id)
    {
        $aset = Aset::with(['kategori', 'lokasi'])->find($id);

        if (!$aset) {
            return response()->json([
                'success' => false,
                'message' => 'Data aset tidak ditemukan.',
            ], 404);
        }

        return (new AsetResource($aset))->additional([
            'success' => true,
            'message' => 'Detail aset berhasil diambil.',
        ]);
    }
    public function store(Request $request)
{
    if ($request->user()->role !== 'admin') {
        return response()->json([
            'success' => false,
            'message' => 'Hanya admin yang dapat menambahkan aset.',
        ], 403);
    }

    $data = $request->validate([
        'kategori_aset_id' => 'required|exists:kategori_asets,id',
        'lokasi_id' => 'required|exists:lokasis,id',
        'kode_aset' => 'required|string|max:50|unique:asets,kode_aset',
        'nama_aset' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'merek' => 'nullable|string|max:100',
        'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
        'status' => 'required|in:tersedia,dipinjam,perawatan',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('aset', 'public');
    }

    $aset = Aset::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Aset berhasil ditambahkan.',
        'data' => new AsetResource($aset->load(['kategori', 'lokasi'])),
    ], 201);
}
public function update(Request $request, $id)
{
    if ($request->user()->role !== 'admin') {
        return response()->json([
            'success' => false,
            'message' => 'Hanya admin yang dapat mengubah aset.',
        ], 403);
    }

    $aset = Aset::findOrFail($id);

    $data = $request->validate([
        'kategori_aset_id' => 'sometimes|required|exists:kategori_asets,id',
        'lokasi_id' => 'sometimes|required|exists:lokasis,id',
        'kode_aset' => 'sometimes|required|string|max:50|unique:asets,kode_aset,' . $aset->id,
        'nama_aset' => 'sometimes|required|string|max:255',
        'deskripsi' => 'nullable|string',
        'merek' => 'nullable|string|max:100',
        'kondisi' => 'sometimes|required|in:baik,rusak ringan,rusak berat',
        'status' => 'sometimes|required|in:tersedia,dipinjam,perawatan',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        if ($aset->foto) {
            Storage::disk('public')->delete($aset->foto);
        }

        $data['foto'] = $request->file('foto')->store('aset', 'public');
    }

    $aset->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Aset berhasil diperbarui.',
        'data' => new AsetResource($aset->fresh()->load(['kategori', 'lokasi'])),
    ]);
}

public function destroy(Request $request, $id)
{
    if ($request->user()->role !== 'admin') {
        return response()->json([
            'success' => false,
            'message' => 'Hanya admin yang dapat menghapus aset.',
        ], 403);
    }

    $aset = Aset::findOrFail($id);

    if ($aset->peminjamans()
        ->whereIn('status', ['menunggu', 'disetujui'])
        ->exists()) {
        return response()->json([
            'success' => false,
            'message' => 'Aset masih memiliki peminjaman aktif.',
        ], 422);
    }

    if ($aset->foto) {
        Storage::disk('public')->delete($aset->foto);
    }

    $aset->delete();

    return response()->json([
        'success' => true,
        'message' => 'Aset berhasil dihapus.',
    ]);
}
}