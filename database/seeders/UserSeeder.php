<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@asetkampus.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'peminjam@asetkampus.com'],
            [
                'name' => 'Pengguna Peminjam',
                'password' => Hash::make('peminjam12345'),
                'role' => 'peminjam',
            ]
        );
    }
}