<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeminjamanRequest;
use App\Models\Peminjaman;
use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $peminjamans = Peminjaman::with(['user', 'aset'])
                ->latest()
                ->paginate(10);
        } else {
            $peminjamans = Peminjaman::with(['user', 'aset'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);
        }

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $asets = Aset::where('kondisi', 'baik')
            ->where('status', 'tersedia')
            ->get();

        return view('peminjaman.create', compact('asets'));
    }

    public function store(PeminjamanRequest $request)
    {
        $data = $request->validated();

        $peminjaman = DB::transaction(function () use ($data) {
            $aset = Aset::whereKey($data['aset_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($aset->kondisi !== 'baik' || $aset->status !== 'tersedia') {
                return null;
            }

            $sedangDipinjam = Peminjaman::where('aset_id', $aset->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists();

            if ($sedangDipinjam) {
                return null;
            }

            return Peminjaman::create([
                'user_id' => auth()->id(),
                'aset_id' => $aset->id,
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'keperluan' => $data['keperluan'] ?? null,
                'status' => 'menunggu',
            ]);
        });

        if (!$peminjaman) {
            return back()->withInput()->with(
                'error',
                'Aset tidak tersedia atau sedang memiliki pengajuan peminjaman aktif.'
            );
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function show(Peminjaman $peminjaman)
    {
        abort_unless(
            auth()->user()->role === 'admin' ||
            $peminjaman->user_id === auth()->id(),
            403
        );

        $peminjaman->load(['user', 'aset']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('peminjaman.edit', compact('peminjaman'));
    }


public function update(Request $request, Peminjaman $peminjaman)
{
    abort_unless(auth()->user()->role === 'admin', 403);

    $data = $request->validate([
        'status' => 'required|in:disetujui,ditolak,dikembalikan',
        'catatan_admin' => 'nullable|string|max:500',
    ]);

    DB::transaction(function () use ($data, $peminjaman) {
        $peminjaman = Peminjaman::whereKey($peminjaman->id)
            ->lockForUpdate()
            ->firstOrFail();

        $aset = Aset::whereKey($peminjaman->aset_id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($data['status'] === 'disetujui') {
            if ($peminjaman->status !== 'menunggu') {
                abort(422, 'Pengajuan ini sudah diproses.');
            }

            if ($aset->kondisi !== 'baik' || $aset->status !== 'tersedia') {
                abort(422, 'Aset tidak tersedia untuk dipinjam.');
            }

            $aset->status = 'dipinjam';
            $aset->save();

        } elseif ($data['status'] === 'ditolak') {
            if ($peminjaman->status !== 'menunggu') {
                abort(422, 'Pengajuan ini sudah diproses.');
            }

        } elseif ($data['status'] === 'dikembalikan') {
            if ($peminjaman->status !== 'disetujui') {
                abort(422, 'Hanya peminjaman yang disetujui yang dapat dikembalikan.');
            }

            $aset->status = 'tersedia';
            $aset->save();

            $peminjaman->tanggal_pengembalian = now()->toDateString();
        }

        $peminjaman->status = $data['status'];
        $peminjaman->catatan_admin = $data['catatan_admin'] ?? null;
        $peminjaman->save();
    });

    return redirect()->route('peminjaman.index')
        ->with('success', 'Status peminjaman berhasil diperbarui.');
}


    public function destroy(Peminjaman $peminjaman)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($peminjaman->status === 'disetujui') {
            return back()->with('error', 'Peminjaman yang disetujui tidak dapat dihapus.');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
