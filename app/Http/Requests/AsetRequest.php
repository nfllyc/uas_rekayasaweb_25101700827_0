<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AsetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $aset = $this->route('aset');

        return [
            'kategori_aset_id' => 'required|exists:kategori_asets,id',
            'lokasi_id' => 'required|exists:lokasis,id',

            'kode_aset' => [
                'required',
                'string',
                'max:50',
                Rule::unique('asets', 'kode_aset')->ignore($aset?->id),
            ],

            'nama_aset' => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:1000',
            'merek' => 'nullable|string|max:100',
            'kondisi' => 'required|string|max:50',
            'status' => 'required|string|max:50',

            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_aset_id.required' => 'Kategori aset wajib dipilih.',
            'kategori_aset_id.exists' => 'Kategori aset tidak ditemukan.',
            'lokasi_id.required' => 'Lokasi aset wajib dipilih.',
            'lokasi_id.exists' => 'Lokasi tidak ditemukan.',
            'kode_aset.required' => 'Kode aset wajib diisi.',
            'kode_aset.unique' => 'Kode aset sudah digunakan.',
            'nama_aset.required' => 'Nama aset wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
