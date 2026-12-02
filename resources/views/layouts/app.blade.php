<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Manajemen Laboratorium')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #172554;
            --navy-light: #243b75;
            --primary: #4361ee;
            --background: #f4f6fb;
            --text: #26324b;
            --muted: #8791a5;
            --border: #edf0f5;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 14px;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            inset: 0 auto 0 0;
            background: var(--navy);
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 27px;
            border-bottom: 1px solid rgba(255,255,255,.13);
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #4361ee;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        .brand strong { font-size: 15px; display: block; }
        .brand small { color: #aab8dc; font-size: 11px; }

        .menu-label {
            color: #8799c4;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin: 10px 0;
            text-transform: uppercase;
        }

        .sidebar .nav-link {
            color: #c4cee6;
            padding: 12px 13px;
            border-radius: 9px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar .nav-link i { font-size: 17px; }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--navy-light);
            color: white;
        }

        .sidebar .nav-link.active {
            box-shadow: inset 3px 0 #7892ff;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 17px;
        }

        .user-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 8px 17px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbe5ff;
            color: #2949b8;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .user-mini strong { display: block; font-size: 12px; }
        .user-mini small { color: #aab8dc; font-size: 11px; }

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar h6 { margin: 0; font-weight: 700; }
        .topbar small { color: var(--muted); }

        .content { padding: 30px 32px; max-width: 1600px; margin: auto; }

        .page-heading { margin-bottom: 25px; }
        .page-heading h4 { font-size: 22px; font-weight: 750; margin-bottom: 7px; }
        .page-heading p { color: var(--muted); margin: 0; }

        .stat-card, .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 18px rgba(30,50,90,.035);
        }

        .stat-card { height: 100%; }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .stat-card h6 { color: var(--muted); font-size: 12px; font-weight: 600; }
        .stat-card h2 { font-size: 27px; font-weight: 750; margin: 5px 0; }
        .stat-card small { color: var(--muted); }

        .panel-title { font-size: 16px; font-weight: 700; margin-bottom: 18px; }

        .table { vertical-align: middle; margin-bottom: 0; }
        .table thead th {
            color: #7b8498;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
            padding: 13px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 12px;
            border-color: var(--border);
            font-size: 13px;
        }

        .table tbody tr:hover { background: #f8faff; }

        .form-label { font-weight: 600; font-size: 13px; }
        .form-control, .form-select {
            border-color: #e3e8f1;
            border-radius: 9px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #8da3ff;
            box-shadow: 0 0 0 3px rgba(67,97,238,.10);
        }

        .btn { border-radius: 9px; font-size: 13px; font-weight: 600; padding: 9px 15px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #304bd0; border-color: #304bd0; }

        .badge { padding: 7px 10px; border-radius: 7px; font-weight: 600; }
        .empty-state { padding: 45px 15px; text-align: center; color: var(--muted); }
        .empty-state i { display: block; font-size: 35px; margin-bottom: 12px; }

        .alert { border: 0; border-radius: 10px; }

        .mobile-menu { display: none; }

        @media(max-width: 900px) {
            .sidebar { width: 220px; }
            .main { margin-left: 220px; }
            .content { padding: 24px 18px; }
            .topbar { padding: 0 18px; }
        }

        @media(max-width: 700px) {
            .sidebar {
                transform: translateX(-100%);
                transition: .25s;
                width: 255px;
            }

            .sidebar.show { transform: translateX(0); }
            .main { margin-left: 0; }
            .topbar { height: 62px; }
            .mobile-menu { display: inline-flex; }
            .content { padding: 22px 14px; }
            .page-heading h4 { font-size: 19px; }
        }
    </style>

    @stack('styles')
</head>
<body>

@auth
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-motherboard"></i></div>
        <div>
            <strong>Laboratorium</strong>
            <small>Management System</small>
        </div>
    </div>

   @if(auth()->user()->role === 'admin')
    <div class="menu-label">Menu Administrator</div>

    <a href="{{ route('admin.dashboard') }}"
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2"></i> Dashboard
    </a>

    <a href="{{ route('admin.users.index') }}"
       class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Kelola Akun
    </a>
    @elseif(auth()->user()->role === 'laboran')
        <div class="menu-label">Menu Laboran</div>
        <a href="{{ route('laboran.dashboard') }}" class="nav-link {{ request()->routeIs('laboran.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('laboran.items.index') }}" class="nav-link {{ request()->routeIs('laboran.items.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Inventaris Barang
        </a>
        <a href="{{ route('laboran.schedules.index') }}" class="nav-link {{ request()->routeIs('laboran.schedules.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-week"></i> Jadwal Laboratorium
        </a>
        <a href="{{ route('laboran.loans.index') }}" class="nav-link {{ request()->routeIs('laboran.loans.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Data Peminjaman
        </a>
    @else
        <div class="menu-label">Menu Pengguna</div>
        <a href="{{ route('pengguna.dashboard') }}" class="nav-link {{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('pengguna.catalog') }}" class="nav-link {{ request()->routeIs('pengguna.catalog') ? 'active' : '' }}">
            <i class="bi bi-search"></i> Katalog Barang
        </a>
        <a href="{{ route('pengguna.loans') }}" class="nav-link {{ request()->routeIs('pengguna.loans') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Peminjaman Saya
        </a>
        <a href="{{ route('pengguna.schedules') }}" class="nav-link {{ request()->routeIs('pengguna.schedules') ? 'active' : '' }}">
            <i class="bi bi-calendar-week"></i> Jadwal Laboratorium
        </a>
    @endif

    <div class="sidebar-bottom">
        <div class="user-mini">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>
</aside>
@endauth

<div class="main">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            @auth
            <button class="btn btn-light mobile-menu" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            @endauth
            <div>
                <h6>@yield('page-title', 'Sistem Manajemen Laboratorium')</h6>
                <small>Politeknik / Sistem Informasi Laboratorium</small>
            </div>
        </div>

        @auth
        <div class="d-flex align-items-center gap-2">
            <div class="text-end d-none d-sm-block">
                <strong class="d-block small">{{ auth()->user()->name }}</strong>
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </div>
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        </div>
        @endauth
    </header>

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali input kamu:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
