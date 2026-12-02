@extends('layouts.app')

@section('title', 'Peminjaman Saya')
@section('page-title', 'Peminjaman Saya')

@section('content')
<div class="page-heading">
    <h4>Riwayat Peminjaman Saya</h4>
    <p>Pantau status pengajuan dan riwayat peminjaman perangkat laboratorium.</p>
</div>

<div class="panel">
    <h5 class="panel-title">Daftar Peminjaman</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>No</th><th>Nama Barang</th><th>Jumlah</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Keperluan</th><th>Status</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $loan->item?->name ?? '-' }}</td>
                    <td>{{ $loan->quantity }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->return_date)->format('d-m-Y') }}</td>
                    <td>{{ $loan->purpose }}</td>
                    <td>
                        @php
                            $statusClass = ['pending'=>'warning','approved'=>'primary','rejected'=>'danger','returned'=>'success'][$loan->status] ?? 'secondary';
                        @endphp
                        <span class="badge text-bg-{{ $statusClass }}">{{ ucfirst($loan->status) }}</span>
                    </td>
                    <td>{{ $loan->notes ?: '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="8"><div class="empty-state"><i class="bi bi-clipboard-x"></i>Belum ada riwayat peminjaman.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
