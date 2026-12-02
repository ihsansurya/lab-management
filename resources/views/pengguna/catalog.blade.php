@extends('layouts.app')

@section('title', 'Katalog Barang')
@section('page-title', 'Katalog Barang')

@section('content')
<div class="page-heading">
    <h4>Katalog Perangkat Laboratorium</h4>
    <p>Temukan perangkat yang tersedia dan ajukan peminjaman sesuai kebutuhan.</p>
</div>

<div class="row g-3">
    @forelse($items as $item)
    <div class="col-md-6 col-xl-4">
        <div class="panel h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start">
                <div class="stat-icon" style="background:#eaf0ff;color:#4361ee">
                    <i class="bi bi-pc-display-horizontal"></i>
                </div>
                <span class="badge text-bg-light">{{ $item->category }}</span>
            </div>

            <small class="text-secondary">{{ $item->code }}</small>
            <h5 class="fw-bold mt-2">{{ $item->name }}</h5>
            <p class="text-secondary small flex-grow-1">{{ $item->description ?: 'Tidak ada deskripsi barang.' }}</p>

            <div class="border-top pt-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Stok tersedia</span>
                    <strong>{{ $item->available_stock }} unit</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">Kondisi</span>
                    <span class="fw-semibold">{{ ucfirst(str_replace('_',' ',$item->condition)) }}</span>
                </div>

                @if($item->available_stock > 0 && !in_array($item->condition,['rusak_berat','maintenance']))
                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#loanModal{{ $item->id }}">
                        <i class="bi bi-plus-circle me-1"></i> Ajukan Peminjaman
                    </button>
                @else
                    <button class="btn btn-secondary w-100" disabled>Tidak Tersedia</button>
                @endif
            </div>
        </div>
    </div>

    @if($item->available_stock > 0 && !in_array($item->condition,['rusak_berat','maintenance']))
    <div class="modal fade" id="loanModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <form action="{{ route('pengguna.loans.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Ajukan Peminjaman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <div class="mb-3">
                            <label class="form-label">Barang</label>
                            <input class="form-control" value="{{ $item->name }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="quantity" class="form-control" min="1" max="{{ $item->available_stock }}" value="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="borrow_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Kembali</label>
                            <input type="date" name="return_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keperluan</label>
                            <textarea name="purpose" rows="3" class="form-control" placeholder="Jelaskan tujuan peminjaman..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @empty
    <div class="col-12">
        <div class="panel empty-state"><i class="bi bi-inbox"></i>Belum ada barang tersedia.</div>
    </div>
    @endforelse
</div>
@endsection
