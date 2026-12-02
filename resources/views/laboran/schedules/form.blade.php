@extends('layouts.app')

@section('title', isset($schedule) ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('page-title', 'Form Jadwal Laboratorium')

@section('content')
<div class="page-heading">
    <h4>{{ isset($schedule) ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}</h4>
    <p>Masukkan informasi penggunaan laboratorium.</p>
</div>

<div class="panel" style="max-width:850px">
    <form action="{{ isset($schedule) ? route('laboran.schedules.update',$schedule) : route('laboran.schedules.store') }}" method="POST">
        @csrf
        @if(isset($schedule)) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Laboratorium</label>
                <input type="text" name="lab_name" class="form-control" value="{{ old('lab_name',$schedule->lab_name ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text" name="activity_name" class="form-control" value="{{ old('activity_name',$schedule->activity_name ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', isset($schedule) ? \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') : '') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jam Mulai</label>
                <input type="time" name="start_time" class="form-control" value="{{ old('start_time',isset($schedule) ? substr($schedule->start_time,0,5) : '') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jam Selesai</label>
                <input type="time" name="end_time" class="form-control" value="{{ old('end_time',isset($schedule) ? substr($schedule->end_time,0,5) : '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penanggung Jawab (PIC)</label>
                <input type="text" name="pic_name" class="form-control" value="{{ old('pic_name',$schedule->pic_name ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    @foreach(['terjadwal','berlangsung','selesai','dibatalkan'] as $status)
                        <option value="{{ $status }}" @selected(old('status',$schedule->status ?? 'terjadwal') == $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('laboran.schedules.index') }}" class="btn btn-light border">Batal</a>
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Jadwal</button>
        </div>
    </form>
</div>
@endsection
