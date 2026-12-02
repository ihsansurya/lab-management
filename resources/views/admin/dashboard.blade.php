@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Administrator')

@section('content')
<div class="page-heading">
    <h4>Dashboard Administrator</h4>
    <p>Ringkasan informasi dan aktivitas Sistem Manajemen Laboratorium.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eaf0ff;color:#4361ee"><i class="bi bi-people"></i></div>
            <h6>Total Pengguna</h6>
            <h2>{{ $totalUsers }}</h2>
            <small>Pengguna terdaftar</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e5f8ef;color:#18a66a"><i class="bi bi-box-seam"></i></div>
            <h6>Total Barang</h6>
            <h2>{{ $totalItems }}</h2>
            <small>Perangkat laboratorium</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff2e5;color:#ed9636"><i class="bi bi-clipboard-data"></i></div>
            <h6>Total Peminjaman</h6>
            <h2>{{ $totalLoans }}</h2>
            <small>Seluruh transaksi</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ffecee;color:#e34d59"><i class="bi bi-hourglass-split"></i></div>
            <h6>Menunggu Persetujuan</h6>
            <h2>{{ $pendingLoans }}</h2>
            <small>Permintaan belum diproses</small>
        </div>
    </div>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="panel-title mb-1">Aktivitas Terbaru</h5>
            <small class="text-secondary">Catatan aktivitas pengguna di dalam sistem.</small>
        </div>
        <span class="badge text-bg-primary">10 Aktivitas</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th><th>Pengguna</th><th>Role</th><th>Aktivitas</th>
                    <th>Deskripsi</th><th>IP Address</th><th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $activity->user?->name ?? 'Sistem' }}</td>
                    <td>{{ $activity->role ?? '-' }}</td>
                    <td><span class="badge text-bg-light">{{ $activity->action }}</span></td>
                    <td>{{ $activity->description }}</td>
                    <td>{{ $activity->ip_address ?? '-' }}</td>
                    <td>{{ $activity->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state"><i class="bi bi-journal-text"></i>Belum ada aktivitas.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
