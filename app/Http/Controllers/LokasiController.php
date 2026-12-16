<?php

namespace App\Http\Controllers;

use App\Http\Requests\LokasiRequest;
use App\Models\Lokasi;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::latest()->paginate(10);

        return view('admin.lokasi.index', compact('lokasis'));
    }

    public function create()
    {
        return view('admin.lokasi.create');
    }

    public function store(LokasiRequest $request)
    {
        Lokasi::create($request->validated());

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function show(Lokasi $lokasi)
    {
        return view('admin.lokasi.show', compact('lokasi'));
    }

    public function edit(Lokasi $lokasi)
    {
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    public function update(LokasiRequest $request, Lokasi $lokasi)
    {
        $lokasi->update($request->validated());

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->asets()->exists()) {
            return redirect()
                ->route('admin.lokasi.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh aset.');
        }

        $lokasi->delete();

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
