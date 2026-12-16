<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LokasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $lokasiId = $this->route('lokasi')?->id;

        return [
            'nama_lokasi' => 'required|string|max:100|unique:lokasis,nama_lokasi,' . ($lokasiId ?? 'NULL'),
            'gedung' => 'nullable|string|max:100',
            'ruangan' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
            'nama_lokasi.unique' => 'Nama lokasi sudah digunakan.',
            'nama_lokasi.max' => 'Nama lokasi maksimal 100 karakter.',
            'gedung.max' => 'Nama gedung maksimal 100 karakter.',
            'ruangan.max' => 'Nama ruangan maksimal 100 karakter.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
