<?php

namespace App\Http\Controllers\Laboran;

use App\Services\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Models\LabSchedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = LabSchedule::latest('date')->paginate(10);

        return view('laboran.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('laboran.schedules.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lab_name' => 'required|string|max:255',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'activity_name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
        ]);

        $schedule = LabSchedule::create($data);

        ActivityLogger::log('CREATE_SCHEDULE', 'Tambah jadwal ID ' . $schedule->id);

        return redirect()
            ->route('laboran.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(LabSchedule $schedule)
    {
        return view('laboran.schedules.form', compact('schedule'));
    }

    public function update(Request $request, LabSchedule $schedule)
    {
        $data = $request->validate([
            'lab_name' => 'required|string|max:255',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'activity_name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
        ]);

        $schedule->update($data);

        ActivityLogger::log('UPDATE_SCHEDULE', 'Ubah jadwal ID ' . $schedule->id);

        return redirect()
            ->route('laboran.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(LabSchedule $schedule)
    {
        $schedule->delete();

        ActivityLogger::log('DELETE_SCHEDULE', 'Hapus jadwal ID ' . $schedule->id);

        return redirect()
            ->route('laboran.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}