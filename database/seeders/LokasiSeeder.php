<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = [
            [
                'nama_lokasi' => 'Laboratorium Komputer',
                'gedung' => 'Gedung A',
                'ruangan' => 'A101',
                'keterangan' => 'Laboratorium komputer utama.'
            ],
            [
                'nama_lokasi' => 'Perpustakaan',
                'gedung' => 'Gedung B',
                'ruangan' => 'B201',
                'keterangan' => 'Area perpustakaan kampus.'
            ],
            [
                'nama_lokasi' => 'Ruang Administrasi',
                'gedung' => 'Gedung C',
                'ruangan' => 'C102',
                'keterangan' => 'Ruang administrasi kampus.'
            ],
            [
                'nama_lokasi' => 'Ruang Dosen',
                'gedung' => 'Gedung C',
                'ruangan' => 'C201',
                'keterangan' => 'Ruang kerja dosen.'
            ],
            [
                'nama_lokasi' => 'Aula Kampus',
                'gedung' => 'Gedung D',
                'ruangan' => 'D001',
                'keterangan' => 'Aula kegiatan kampus.'
            ],
        ];

        foreach ($lokasi as $data) {
            Lokasi::firstOrCreate(
                ['nama_lokasi' => $data['nama_lokasi']],
                $data
            );
        }
    }
}