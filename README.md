# AsetKampus – Sistem Inventaris dan Peminjaman Aset Kampus

AsetKampus merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel untuk membantu pengelolaan inventaris aset kampus, peminjaman aset, serta pencatatan perawatan aset secara terstruktur.

## Teknologi yang Digunakan

- PHP 8.4
- Laravel 13
- MySQL
- Bootstrap
- JavaScript (AJAX Fetch)
- Laravel Sanctum
- Postman

## Fitur Aplikasi

### 1. Autentikasi dan Hak Akses
- Login dan registrasi pengguna.
- Dua jenis role: Admin dan Peminjam.
- Pembatasan akses berdasarkan role pengguna.

### 2. Dashboard Admin
- Menampilkan ringkasan informasi pengelolaan aset kampus.

### 3. Manajemen Kategori Aset
- Menambah kategori aset.
- Melihat daftar kategori.
- Mengubah kategori.
- Menghapus kategori.

### 4. Manajemen Lokasi
- Menambah lokasi penyimpanan aset.
- Melihat daftar lokasi.
- Mengubah lokasi.
- Menghapus lokasi.

### 5. Manajemen Data Aset
- Menambah, melihat, mengubah, dan menghapus data aset.
- Mengunggah foto aset.
- Validasi data dan file gambar.
- Pengelolaan data menggunakan AJAX untuk tambah, ubah, dan hapus tanpa memuat ulang halaman.

### 6. Peminjaman Aset
- Peminjam mengajukan peminjaman aset.
- Admin menyetujui atau menolak pengajuan.
- Status aset diperbarui berdasarkan proses peminjaman dan pengembalian.

### 7. Perawatan Aset
- Mencatat riwayat perawatan aset.
- Memperbarui kondisi aset.
- Menyimpan riwayat perubahan kondisi aset.

### 8. REST API
- API menggunakan prefix `/api/v1`.
- Autentikasi menggunakan Laravel Sanctum.
- Mendukung operasi CRUD data aset.
- Pengujian API menggunakan Postman.

## Struktur Database
Struktur database dirancang untuk menghubungkan data pengguna, kategori aset, lokasi, inventaris aset, transaksi peminjaman, dan riwayat perawatan melalui relasi antartabel.

Database menggunakan MySQL dengan tabel utama:

1. `users`
2. `kategori_asets`
3. `lokasis`
4. `asets`
5. `peminjamans`
6. `perawatans`
7. `personal_access_tokens`

## Persyaratan Sistem

- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL.
- Laragon atau lingkungan server lokal lainnya.

## Cara Instalasi

1. Clone atau salin repository proyek.
2. Masuk ke direktori proyek:

   ```bash
   cd uas_rekayasaweb_25101700827
   ```

3. Install dependency PHP:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Pada Windows, file `.env.example` juga dapat disalin secara manual menjadi `.env`.

5. Buat database MySQL dengan nama:

   ```text
   db_uas_rekayasaweb_25101700827
   ```

6. Sesuaikan konfigurasi database pada file `.env`.

7. Generate application key:

   ```bash
   php artisan key:generate
   ```

8. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

9. Buat symbolic link untuk penyimpanan file:

   ```bash
   php artisan storage:link
   ```

10. Install dependency frontend:

    ```bash
    npm install
    ```

11. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

12. Buka aplikasi melalui browser:

    ```text
    http://127.0.0.1:8000
    ```

## Akun Demo
Aplikasi menyediakan dua jenis pengguna dengan hak akses yang berbeda, yaitu Admin untuk mengelola data inventaris dan Peminjam untuk mengajukan peminjaman aset.

Akun berikut merupakan akun pengujian yang dibuat melalui database seeder.

| Role | Email | Password |
|---|---|---|
| Admin | admin@asetkampus.com | admin12345 |
| Peminjam | peminjam@asetkampus.com | peminjam12345 |

## Dokumentasi API

Base URL API:

```text
http://127.0.0.1:8000/api/v1
```

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/login` | Login API |
| POST | `/logout` | Logout API |
| GET | `/asets` | Menampilkan daftar aset |
| GET | `/asets/{id}` | Menampilkan detail aset |
| POST | `/asets` | Menambahkan aset |
| PUT | `/asets/{id}` | Mengubah aset |
| DELETE | `/asets/{id}` | Menghapus aset |

Endpoint aset memerlukan autentikasi menggunakan Bearer Token dari Laravel Sanctum.

### Hasil Pengujian Otomatis

Pengujian fitur yang telah dilakukan mencakup:

1. Halaman login dapat diakses.
2. Admin dapat mengakses dashboard.
3. Peminjam tidak dapat mengakses dashboard admin.
4. Halaman daftar aset memerlukan login.
5. Admin dapat melihat daftar aset.

Hasil pengujian terakhir: 5 tests passed (6 assertions).

Pengujian aplikasi dilakukan menggunakan:

- Pengujian fitur melalui browser.
- Pengujian REST API menggunakan Postman.
- Pengujian otomatis menggunakan PHPUnit.

Menjalankan pengujian otomatis:

```bash
php artisan test
```

## Pengembang

Proyek ini dibuat untuk memenuhi tugas Ujian Akhir Semester (UAS) mata kuliah Rekayasa Web.

