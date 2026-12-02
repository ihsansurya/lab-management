<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Sistem Manajemen Laboratorium</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #172554, #304c91);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 38px;
            border-radius: 20px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .2);
        }

        .login-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            margin: auto;
            background: #eaf0ff;
            color: #4361ee;
            font-size: 29px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
        }

        .btn-primary {
            padding: 12px;
            border-radius: 10px;
            background: #4361ee;
            border: 0;
        }

        .btn-primary:hover {
            background: #304cce;
        }

        .muted {
            color: #8993a7;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="login-icon mb-3">
            <i class="bi bi-motherboard"></i>
        </div>

        <h4 class="fw-bold">Selamat Datang</h4>

        <p class="muted mb-0">
            Sistem Manajemen Laboratorium
        </p>
    </div>

    {{-- Pesan berhasil --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Form Login --}}
    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Alamat Email
            </label>

            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-envelope"></i>
                </span>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Password
            </label>

            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-lock"></i>
                </span>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >

                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    onclick="
                        let p = document.getElementById('password');
                        p.type = p.type === 'password' ? 'text' : 'password';
                    "
                >
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button
            type="submit"
            class="btn btn-primary w-100 text-white"
        >
            Masuk ke Sistem
            <i class="bi bi-arrow-right ms-2"></i>
        </button>

    </form>

    <div class="text-center mt-4 muted small">
        Sistem Manajemen Laboratorium
        &copy; {{ date('Y') }}
    </div>

</div>

</body>
</html>
