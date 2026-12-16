<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Aset;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AsetTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_diakses(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
    public function test_admin_dapat_mengakses_dashboard(): void
{
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/dashboard');

    $response->assertStatus(200);
}

public function test_peminjam_tidak_dapat_mengakses_dashboard_admin(): void
{
    $peminjam = User::factory()->create([
        'role' => 'peminjam',
    ]);

    $response = $this->actingAs($peminjam)
        ->get('/admin/dashboard');

    $response->assertStatus(403);
}

public function test_daftar_aset_memerlukan_login(): void
{
    $response = $this->get('/admin/aset');

    $response->assertRedirect('/login');
}

public function test_admin_dapat_melihat_daftar_aset(): void
{
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->actingAs($admin)
        ->get('/admin/aset');

    $response->assertStatus(200);
}



}

