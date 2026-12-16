<?php

namespace App\Http\Controllers;

use App\Http\Requests\AsetRequest;
use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use Illuminate\Support\Facades\Storage;

class AsetController extends Controller
{
    public function index()
    {
        $asets = Aset::with(['kategori', 'lokasi'])
            ->latest()
            ->paginate(10);

        return view('admin.aset.index', compact('asets'));
    }

    public function create()
    {
        $kategoris = KategoriAset::all();
        $lokasis = Lokasi::all();

        return view('admin.aset.create', compact('kategoris', 'lokasis'));
    }

    public function store(AsetRequest $request)
{
    $data = $request->validated();

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('aset', 'public');
    }

    $aset = Aset::create($data);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Data aset berhasil ditambahkan.',
            'aset' => $aset->load(['kategori', 'lokasi'])
        ], 201);
    }

    return redirect()
        ->route('admin.aset.index')
        ->with('success', 'Data aset berhasil ditambahkan.');
}

    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'lokasi']);

        return view('admin.aset.show', compact('aset'));
    }

    public function edit(Aset $aset)
    {
        $kategoris = KategoriAset::all();
        $lokasis = Lokasi::all();

        return view('admin.aset.edit', compact('aset', 'kategoris', 'lokasis'));
    }

    public function update(AsetRequest $request, Aset $aset)
{
    $data = $request->validated();

    if ($request->hasFile('foto')) {
        if ($aset->foto) {
            Storage::disk('public')->delete($aset->foto);
        }

        $data['foto'] = $request->file('foto')->store('aset', 'public');
    }

    $aset->update($data);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Data aset berhasil diperbarui.',
            'aset' => $aset->load(['kategori', 'lokasi'])
        ]);
    }

    return redirect()
        ->route('admin.aset.index')
        ->with('success', 'Data aset berhasil diperbarui.');
}
public function destroy(Aset $aset)
{
    if ($aset->peminjamans()->whereIn('status', ['menunggu', 'disetujui'])->exists()) {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Aset tidak dapat dihapus karena masih memiliki peminjaman aktif.'
            ], 422);
        }

        return redirect()
            ->route('admin.aset.index')
            ->with('error', 'Aset tidak dapat dihapus karena masih memiliki peminjaman aktif.');
    }

    if ($aset->foto) {
        Storage::disk('public')->delete($aset->foto);
    }

    $aset->delete();

    if (request()->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Data aset berhasil dihapus.'
        ]);
    }

    return redirect()
        ->route('admin.aset.index')
        ->with('success', 'Data aset berhasil dihapus.');
}}