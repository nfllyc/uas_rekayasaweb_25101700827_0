
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam - AsetKampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F3F5F9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #101B35;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #C8D2E3;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #29466D;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            border: none;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .info-card h5 {
            color: #192B4D;
            font-weight: 700;
        }

        .logout-btn {
            border: 1px solid #C8D2E3;
            color: #192B4D;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <div class="brand">ASETKAMPUS</div>

            <a href="{{ route('dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="#">Daftar Aset</a>
            <a href="{{ route('peminjaman.index') }}">Riwayat Peminjaman</a>
        </aside>

        <main class="col-md-10 main-content">

            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Dashboard Peminjam</h4>
                    <small class="text-muted">
                        Selamat datang, {{ Auth::user()->name }}!
                    </small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn logout-btn">
                        Logout
                    </button>
                </form>
            </div>

            <div class="mb-4">
                <h5 class="fw-bold">Selamat Datang di AsetKampus</h5>
                <p class="text-muted">
                    Sistem Informasi Inventaris dan Peminjaman Aset Kampus.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-card">
                        <h5>Daftar Aset</h5>
                        <p class="text-muted">
                            Lihat berbagai aset kampus yang tersedia
                            untuk dipinjam.
                        </p>
                        <a href="#" class="btn btn-primary"
                            style="background:#192B4D;border:none;">
                            Lihat Aset
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-card">
                        <h5>Riwayat Peminjaman</h5>
                        <p class="text-muted">
                            Pantau status pengajuan dan riwayat
                            peminjaman aset Anda.
                        </p>
                        <a href="#" class="btn btn-primary"
                            style="background:#192B4D;border:none;">
                            Lihat Riwayat
                        </a>
                    </div>
                </div>
            </div>

            <div class="info-card mt-4">
                <h5>Informasi Pengguna</h5>
                <p class="text-muted mb-1">
                    Nama: {{ Auth::user()->name }}
                </p>
                <p class="text-muted mb-0">
                    Email: {{ Auth::user()->email }}
                </p>
            </div>

        </main>
    </div>
</div>

</body>
</html>
