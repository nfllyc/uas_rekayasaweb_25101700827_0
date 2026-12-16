
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PerawatanController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Register dan Login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {
    // Peminjaman untuk Admin dan Peminjam

Route::middleware('role:admin,peminjam')->group(function () {
    Route::resource('/peminjaman', PeminjamanController::class)
        ->names('peminjaman');
});

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Khusus Admin
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('/kategori', KategoriAsetController::class)
            ->parameters(['kategori' => 'kategori'])
            ->names('admin.kategori');

        Route::resource('/lokasi', LokasiController::class)
            ->parameters(['lokasi' => 'lokasi'])
            ->names('admin.lokasi');

                Route::resource('/aset', AsetController::class)
    ->parameters(['aset' => 'aset'])
    ->names('admin.aset');

    Route::resource('/perawatan', PerawatanController::class)
    ->names('admin.perawatan');

    });


    // Khusus Peminjam
    Route::middleware('role:peminjam')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

    });
});
