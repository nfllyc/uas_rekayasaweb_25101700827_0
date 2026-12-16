<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AsetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_aset' => $this->kode_aset,
            'nama_aset' => $this->nama_aset,
            'deskripsi' => $this->deskripsi,
            'merek' => $this->merek,
            'kondisi' => $this->kondisi,
            'status' => $this->status,
            'foto' => $this->foto,

            'kategori' => [
                'id' => $this->kategori?->id,
                'nama_kategori' => $this->kategori?->nama_kategori,
            ],

            'lokasi' => [
                'id' => $this->lokasi?->id,
                'nama_lokasi' => $this->lokasi?->nama_lokasi,
                'gedung' => $this->lokasi?->gedung,
                'ruangan' => $this->lokasi?->ruangan,
            ],
        ];
    }
}
