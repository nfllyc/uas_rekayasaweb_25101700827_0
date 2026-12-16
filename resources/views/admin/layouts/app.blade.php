
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin AsetKampus')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f4f6fb;
        font-family: Arial, sans-serif;
    }

    .sidebar {
        width: 250px;
        min-height: 100vh;
        background: #101b35;
        position: fixed;
        top: 0;
        left: 0;
        padding: 25px 15px;
    }

    .sidebar h4 {
        color: white;
        font-weight: bold;
        margin-bottom: 35px;
    }

    .sidebar a {
        display: block;
        color: #cbd5e1;
        text-decoration: none;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #26385d;
        color: white;
    }

    .main-content {
        margin-left: 250px;
        padding: 30px;
    }

    .topbar {
        background: white;
        padding: 15px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    @media (max-width: 768px) {
        .sidebar {
            position: relative;
            width: 100%;
            min-height: auto;
        }

        .main-content {
            margin-left: 0;
            padding: 15px;
        }
    }

    /* Pagination */
    .pagination {
        justify-content: end;
        gap: 4px;
    }

    .pagination .page-link {
        font-size: 12px;
        padding: 5px 10px;
        min-width: 30px;
        text-align: center;
    }

    .pagination .page-item {
        margin: 0;
    }
</style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">
        <h4>ASETKAMPUS</h4>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.kategori.index') }}">Kategori Aset</a>
        <a href="{{ route('admin.aset.index') }}">Data Aset</a>
        <a href="{{ route('admin.lokasi.index') }}">Lokasi</a>
        <a href="{{ route('peminjaman.index') }}">Peminjaman</a>
        <a href="{{ route('admin.perawatan.index') }}">Perawatan</a>

        <hr class="border-secondary">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                Logout
            </button>
        </form>
    </aside>

    <main class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <strong>Panel Administrator</strong>
            <span>{{ auth()->user()->name }}</span>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
