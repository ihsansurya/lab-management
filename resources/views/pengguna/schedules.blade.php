@extends('layouts.app')

@section('title', 'Jadwal Laboratorium')
@section('page-title', 'Jadwal Laboratorium')

@section('content')
<div class="page-heading">
    <h4>Jadwal Penggunaan Laboratorium</h4>
    <p>Lihat informasi jadwal kegiatan dan penggunaan ruang laboratorium.</p>
</div>

<div class="row g-3">
    @forelse($schedules as $schedule)
    <div class="col-md-6 col-xl-4">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="stat-icon mb-0" style="background:#eaf0ff;color:#4361ee">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <span class="badge text-bg-light">{{ ucfirst($schedule->status) }}</span>
            </div>

            <h5 class="fw-bold">{{ $schedule->lab_name }}</h5>
            <p class="text-primary fw-semibold">{{ $schedule->activity_name }}</p>

            <div class="text-secondary small mb-3">
                <div class="mb-2"><i class="bi bi-calendar3 me-2"></i>{{ \Carbon\Carbon::parse($schedule->date)->format('d F Y') }}</div>
                <div class="mb-2"><i class="bi bi-clock me-2"></i>{{ substr($schedule->start_time,0,5) }} - {{ substr($schedule->end_time,0,5) }}</div>
                <div><i class="bi bi-person me-2"></i>{{ $schedule->pic_name }}</div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="panel empty-state"><i class="bi bi-calendar-x"></i>Belum ada jadwal laboratorium.</div>
    </div>
    @endforelse
</div>
@endsection
