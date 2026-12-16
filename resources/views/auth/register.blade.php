
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AsetKampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101B35;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .brand {
            color: #192B4D;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #7b8495;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-register {
            background: #192B4D;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #29466D;
            color: white;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="text-center mb-4">
            <h2 class="brand">ASETKAMPUS</h2>
            <p class="subtitle">Buat Akun Peminjam Baru</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required>
            </div>

            <button type="submit" class="btn btn-register w-100">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </div>

</body>
</html>
