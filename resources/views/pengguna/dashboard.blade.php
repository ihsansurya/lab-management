@extends('layouts.app')

@section('title', 'Dashboard Pengguna')
@section('page-title', 'Dashboard Pengguna')

@section('content')
<div class="page-heading">
    <h4>Halo, {{ auth()->user()->name }} 👋</h4>
    <p>Selamat datang di Sistem Manajemen Laboratorium. Apa yang ingin kamu lakukan hari ini?</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e5f8ef;color:#18a66a"><i class="bi bi-box-seam"></i></div>
            <h6>Barang Tersedia</h6>
            <h2>{{ $availableItems }}</h2>
            <small>Jenis barang siap dipinjam</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eaf0ff;color:#4361ee"><i class="bi bi-clipboard-data"></i></div>
            <h6>Total Peminjaman Saya</h6>
            <h2>{{ $myLoans }}</h2>
            <small>Seluruh riwayat pengajuan</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff2e5;color:#ed9636"><i class="bi bi-hourglass-split"></i></div>
            <h6>Menunggu Persetujuan</h6>
            <h2>{{ $pendingLoans }}</h2>
            <small>Pengajuan sedang diproses</small>
        </div>
    </div>
</div>

<div class="panel">
    <h5 class="panel-title">Akses Cepat</h5>
    <div class="row g-3">
        <div class="col-md-4">
            <a href="{{ route('pengguna.catalog') }}" class="text-decoration-none">
                <div class="p-4 rounded-3 h-100" style="background:#f1f4ff">
                    <i class="bi bi-search fs-2 text-primary"></i>
                    <h6 class="fw-bold text-dark mt-3">Cari Barang</h6>
                    <p class="text-secondary small mb-0">Lihat perangkat dan ajukan peminjaman.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('pengguna.loans') }}" class="text-decoration-none">
                <div class="p-4 rounded-3 h-100" style="background:#effaf5">
                    <i class="bi bi-clipboard-check fs-2 text-success"></i>
                    <h6 class="fw-bold text-dark mt-3">Peminjaman Saya</h6>
                    <p class="text-secondary small mb-0">Pantau status dan riwayat peminjaman.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('pengguna.schedules') }}" class="text-decoration-none">
                <div class="p-4 rounded-3 h-100" style="background:#fff7ed">
                    <i class="bi bi-calendar-week fs-2 text-warning"></i>
                    <h6 class="fw-bold text-dark mt-3">Jadwal Laboratorium</h6>
                    <p class="text-secondary small mb-0">Lihat jadwal penggunaan laboratorium.</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
