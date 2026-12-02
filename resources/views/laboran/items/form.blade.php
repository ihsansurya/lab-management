@extends('layouts.app')

@section('title', isset($item) ? 'Edit Barang' : 'Tambah Barang')
@section('page-title', 'Form Inventaris')

@section('content')
<div class="page-heading">
    <h4>{{ isset($item) ? 'Edit Data Barang' : 'Tambah Barang Baru' }}</h4>
    <p>Lengkapi informasi perangkat laboratorium di bawah ini.</p>
</div>

<div class="panel" style="max-width:850px">
    <form action="{{ isset($item) ? route('laboran.items.update', $item) : route('laboran.items.store') }}" method="POST">
        @csrf
        @if(isset($item)) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $item->code ?? '') }}" placeholder="Contoh: LAB-PC-01" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $item->name ?? '') }}" placeholder="Nama perangkat" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach(['Jaringan','Komputer','Multimedia','IoT'] as $category)
                        <option value="{{ $category }}" @selected(old('category', $item->category ?? '') == $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kondisi Barang</label>
                <select name="condition" class="form-select" required>
                    @foreach(['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat','maintenance'=>'Maintenance'] as $value=>$label)
                        <option value="{{ $value }}" @selected(old('condition', $item->condition ?? 'baik') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Total Stok</label>
                <input type="number" min="0" name="total_stock" class="form-control" value="{{ old('total_stock', $item->total_stock ?? 0) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Stok Tersedia</label>
                <input type="number" min="0" name="available_stock" class="form-control" value="{{ old('available_stock', $item->available_stock ?? 0) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Deskripsi barang...">{{ old('description', $item->description ?? '') }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('laboran.items.index') }}" class="btn btn-light border">Batal</a>
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Data</button>
        </div>
    </form>
</div>
@endsection
