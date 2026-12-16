<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriAsetRequest;
use App\Models\KategoriAset;

class KategoriAsetController extends Controller
{
    public function index()
    {
        $kategoris = KategoriAset::latest()->paginate(10);

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(KategoriAsetRequest $request)
    {
        KategoriAset::create($request->validated());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori aset berhasil ditambahkan.');
    }

    public function show(KategoriAset $kategori)
    {
        return view('admin.kategori.show', compact('kategori'));
    }

    public function edit(KategoriAset $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(KategoriAsetRequest $request, KategoriAset $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori aset berhasil diperbarui.');
    }

    public function destroy(KategoriAset $kategori)
    {
        if ($kategori->asets()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh aset.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori aset berhasil dihapus.');
    }
}
