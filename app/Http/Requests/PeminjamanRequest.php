<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'peminjam']);
    }

    public function rules(): array
    {
        return [
            'aset_id' => 'required|exists:asets,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'keperluan' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'aset_id.required' => 'Aset wajib dipilih.',
            'aset_id.exists' => 'Aset tidak ditemukan.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after' => 'Tanggal kembali harus setelah tanggal pinjam.',
            'keperluan.max' => 'Keperluan maksimal 500 karakter.',
        ];
    }
}
