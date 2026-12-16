<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriAset;

class KategoriAsetSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            [
                'nama_kategori' => 'Elektronik',
                'deskripsi' => 'Peralatan elektronik kampus.'
            ],
            [
                'nama_kategori' => 'Furniture',
                'deskripsi' => 'Perabot dan perlengkapan ruangan.'
            ],
            [
                'nama_kategori' => 'Peralatan Laboratorium',
                'deskripsi' => 'Peralatan untuk kegiatan praktikum.'
            ],
            [
                'nama_kategori' => 'Peralatan Multimedia',
                'deskripsi' => 'Peralatan audio dan visual.'
            ],
            [
                'nama_kategori' => 'Kendaraan',
                'deskripsi' => 'Kendaraan operasional kampus.'
            ],
        ];

        foreach ($kategori as $data) {
            KategoriAset::firstOrCreate(
                ['nama_kategori' => $data['nama_kategori']],
                $data
            );
        }
    }
}