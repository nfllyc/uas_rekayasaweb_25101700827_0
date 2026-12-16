<?php

namespace App\Http\Controllers;

use App\Models\Perawatan;
use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerawatanController extends Controller
{
    public function index()
    {
        $perawatans = Perawatan::with(['aset', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.perawatan.index', compact('perawatans'));
    }

    public function create()
    {
        $asets = Aset::orderBy('nama_aset')->get();

        return view('admin.perawatan.create', compact('asets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'aset_id' => 'required|exists:asets,id',
            'tanggal_perawatan' => 'required|date',
            'jenis_perawatan' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:1000',
            'kondisi_sesudah' => 'required|string|max:50',
            'biaya' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($data) {
            $aset = Aset::whereKey($data['aset_id'])
                ->lockForUpdate()
                ->firstOrFail();

            Perawatan::create([
                'aset_id' => $aset->id,
                'user_id' => auth()->id(),
                'tanggal_perawatan' => $data['tanggal_perawatan'],
                'jenis_perawatan' => $data['jenis_perawatan'],
                'deskripsi' => $data['deskripsi'],
                'kondisi_sebelum' => $aset->kondisi,
                'kondisi_sesudah' => $data['kondisi_sesudah'],
                'biaya' => $data['biaya'] ?? 0,
            ]);

            $aset->kondisi = $data['kondisi_sesudah'];

            if ($aset->kondisi !== 'baik') {
                $aset->status = 'perawatan';
            } elseif ($aset->status === 'perawatan') {
                $aset->status = 'tersedia';
            }

            $aset->save();
        });

        return redirect()->route('admin.perawatan.index')
            ->with('success', 'Data perawatan berhasil disimpan.');
    }

    public function show(Perawatan $perawatan)
    {
        $perawatan->load(['aset', 'user']);

        return view('admin.perawatan.show', compact('perawatan'));
    }

    public function edit(Perawatan $perawatan)
    {
        return view('admin.perawatan.edit', compact('perawatan'));
    }

    public function update(Request $request, Perawatan $perawatan)
    {
        $data = $request->validate([
            'tanggal_perawatan' => 'required|date',
            'jenis_perawatan' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:1000',
            'biaya' => 'nullable|numeric|min:0',
        ]);

        $perawatan->update($data);

        return redirect()->route('admin.perawatan.index')
            ->with('success', 'Data perawatan berhasil diperbarui.');
    }

public function destroy(Perawatan $perawatan)
{
    return redirect()->route('admin.perawatan.index')
        ->with('error', 'Riwayat perawatan tidak dapat dihapus karena merupakan catatan perubahan kondisi aset.');
}
}