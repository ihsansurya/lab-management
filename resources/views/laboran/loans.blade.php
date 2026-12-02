@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')
<div class="page-heading">
    <h4>Data Peminjaman Barang</h4>
    <p>Periksa permintaan, berikan persetujuan, dan catat pengembalian barang.</p>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="panel-title mb-0">Daftar Transaksi Peminjaman</h5>
        <span class="badge text-bg-primary">{{ $loans->count() }} Transaksi</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th><th>Peminjam</th><th>Barang</th><th>Jumlah</th>
                    <th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Keperluan</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $loan->user?->name ?? '-' }}</td>
                    <td>{{ $loan->item?->name ?? '-' }}</td>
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
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @if($loan->status === 'pending')
                                <form action="{{ route('laboran.loans.approve',$loan) }}" method="POST" onsubmit="return confirm('Setujui peminjaman ini?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success" title="Setujui"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <form action="{{ route('laboran.loans.reject',$loan) }}" method="POST" onsubmit="return confirm('Tolak peminjaman ini?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                </form>
                            @elseif($loan->status === 'approved')
                                <form action="{{ route('laboran.loans.return',$loan) }}" method="POST" onsubmit="return confirm('Tandai barang sudah dikembalikan?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-primary"><i class="bi bi-box-arrow-in-left me-1"></i> Dikembalikan</button>
                                </form>
                            @else
                                <span class="text-secondary small">Tidak ada aksi</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9"><div class="empty-state"><i class="bi bi-clipboard-x"></i>Belum ada transaksi peminjaman.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
