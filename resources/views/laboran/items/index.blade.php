@extends('layouts.app')

@section('title', 'Inventaris Barang')
@section('page-title', 'Inventaris Barang')

@section('content')
<div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h4>Inventaris Barang</h4>
        <p>Kelola data dan ketersediaan perangkat laboratorium.</p>
    </div>
    <a href="{{ route('laboran.items.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
    </a>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="panel-title mb-0">Daftar Perangkat</h5>
        <span class="badge text-bg-light">{{ $items->count() }} Barang</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Kondisi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge text-bg-light">{{ $item->code }}</span></td>
                    <td class="fw-semibold">{{ $item->name }}</td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->available_stock }} / {{ $item->total_stock }}</td>
                    <td>
                        @php
                            $conditionClass = ['baik'=>'success','rusak_ringan'=>'warning','rusak_berat'=>'danger','maintenance'=>'secondary'][$item->condition] ?? 'secondary';
                        @endphp
                        <span class="badge text-bg-{{ $conditionClass }}">{{ ucfirst(str_replace('_',' ',$item->condition)) }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('laboran.items.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('laboran.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state"><i class="bi bi-box"></i>Belum ada data barang.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
