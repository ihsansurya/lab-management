@extends('layouts.app')

@section('title', 'Dashboard Laboran')
@section('page-title', 'Dashboard Laboran')

@section('content')
<div class="page-heading">
    <h4>Selamat Datang, {{ auth()->user()->name }}</h4>
    <p>Kelola inventaris, jadwal laboratorium, dan permintaan peminjaman.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eaf0ff;color:#4361ee"><i class="bi bi-box-seam"></i></div>
            <h6>Total Barang</h6>
            <h2>{{ $totalItems }}</h2>
            <small>Barang terdaftar</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e5f8ef;color:#18a66a"><i class="bi bi-check-circle"></i></div>
            <h6>Barang Tersedia</h6>
            <h2>{{ $availableItems }}</h2>
            <small>Jenis barang yang dapat dipinjam</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff2e5;color:#ed9636"><i class="bi bi-hourglass-split"></i></div>
            <h6>Menunggu Persetujuan</h6>
            <h2>{{ $pendingLoans }}</h2>
            <small>Permintaan peminjaman</small>
        </div>
    </div>
</div>

<div class="panel">
    <h5 class="panel-title">Menu Pengelolaan</h5>
    <div class="row g-3">
        <div class="col-md-4">
            <a href="{{ route('laboran.items.index') }}" class="text-decoration-none">
                <div class="p-4 rounded-3 h-100" style="background:#f1f4ff">
                    <i class="bi bi-box-seam fs-2 text-primary"></i>
                    <h6 class="fw-bold text-dark mt-3">Inventaris Barang</h6>
                    <p class="small text-secondary mb-0">Tambah, edit, dan kelola perangkat laboratorium.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('laboran.schedules.index') }}" class="text-decoration-none">
                <div class="p-4 rounded-3 h-100" style="background:#effaf5">
                    <i class="bi bi-calendar-week fs-2 text-success"></i>
                    <h6 class="fw-bold text-dark mt-3">Jadwal Laboratorium</h6>
                    <p class="small text-secondary mb-0">Atur jadwal kegiatan dan penggunaan ruang.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('laboran.loans.index') }}" class="text-decoration-none">
                <div class="p-4 rounded-3 h-100" style="background:#fff7ed">
                    <i class="bi bi-clipboard-check fs-2 text-warning"></i>
                    <h6 class="fw-bold text-dark mt-3">Data Peminjaman</h6>
                    <p class="small text-secondary mb-0">Periksa dan proses permintaan peminjaman.</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
