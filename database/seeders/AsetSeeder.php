<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsetSeeder extends Seeder
{
    public function run(): void
    {
        $aset = [
            ['AST001', 'Laptop Lenovo ThinkPad', 'Elektronik', 'Laboratorium Komputer', 'Lenovo', 'baik', 'tersedia'],
            ['AST002', 'Proyektor Epson', 'Elektronik', 'Ruang Dosen', 'Epson', 'baik', 'tersedia'],
            ['AST003', 'Printer Canon', 'Elektronik', 'Ruang Administrasi', 'Canon', 'baik', 'tersedia'],
            ['AST004', 'Komputer Desktop', 'Elektronik', 'Laboratorium Komputer', 'Dell', 'baik', 'tersedia'],
            ['AST005', 'Meja Kerja', 'Furniture', 'Ruang Administrasi', 'Olympic', 'baik', 'tersedia'],
            ['AST006', 'Kursi Dosen', 'Furniture', 'Ruang Dosen', 'Chitose', 'baik', 'tersedia'],
            ['AST007', 'Mikroskop Digital', 'Peralatan Laboratorium', 'Laboratorium Komputer', 'Olympus', 'baik', 'tersedia'],
            ['AST008', 'Speaker Aktif', 'Peralatan Multimedia', 'Aula Kampus', 'JBL', 'baik', 'tersedia'],
            ['AST009', 'Kamera Digital', 'Peralatan Multimedia', 'Aula Kampus', 'Canon', 'baik', 'tersedia'],
            ['AST010', 'Motor Operasional', 'Kendaraan', 'Ruang Administrasi', 'Honda', 'baik', 'tersedia'],
        ];

        foreach ($aset as $data) {
            $kategoriId = DB::table('kategori_asets')
                ->where('nama_kategori', $data[2])
                ->value('id');

            $lokasiId = DB::table('lokasis')
                ->where('nama_lokasi', $data[3])
                ->value('id');

            DB::table('asets')->updateOrInsert(
                ['kode_aset' => $data[0]],
                [
                    'kategori_aset_id' => $kategoriId,
                    'lokasi_id' => $lokasiId,
                    'nama_aset' => $data[1],
                    'merek' => $data[4],
                    'kondisi' => $data[5],
                    'status' => $data[6],
                    'deskripsi' => 'Aset inventaris kampus.',
                    'foto' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}