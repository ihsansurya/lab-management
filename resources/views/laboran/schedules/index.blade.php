@extends('layouts.app')

@section('title', 'Jadwal Laboratorium')
@section('page-title', 'Jadwal Laboratorium')

@section('content')
<div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h4>Jadwal Laboratorium</h4>
        <p>Atur jadwal penggunaan ruang dan kegiatan laboratorium.</p>
    </div>
    <a href="{{ route('laboran.schedules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
    </a>
</div>

<div class="panel">
    <h5 class="panel-title">Daftar Jadwal Kegiatan</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>No</th><th>Laboratorium</th><th>Kegiatan</th><th>Tanggal</th><th>Waktu</th><th>PIC</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $schedule->lab_name }}</td>
                    <td>{{ $schedule->activity_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d-m-Y') }}</td>
                    <td>{{ substr($schedule->start_time,0,5) }} - {{ substr($schedule->end_time,0,5) }}</td>
                    <td>{{ $schedule->pic_name }}</td>
                    <td><span class="badge text-bg-light">{{ ucfirst($schedule->status) }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('laboran.schedules.edit',$schedule) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('laboran.schedules.destroy',$schedule) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8"><div class="empty-state"><i class="bi bi-calendar-x"></i>Belum ada jadwal laboratorium.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
