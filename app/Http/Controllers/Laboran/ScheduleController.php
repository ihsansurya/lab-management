<?php

namespace App\Http\Controllers\Laboran;

use App\Http\Controllers\Controller;
use App\Models\LabSchedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    private function checkRole(): void
    {
        abort_unless(auth()->user()->role === 'laboran', 403);
    }

    public function index()
    {
        $this->checkRole();

        $schedules = LabSchedule::latest('date')->paginate(10);

        return view('laboran.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $this->checkRole();

        return view('laboran.schedules.form');
    }

    public function store(Request $request)
    {
        $this->checkRole();

        $data = $request->validate([
            'lab_name' => 'required|string|max:255',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'activity_name' => 'required|string|max:255',
            'pic_name' => 'required|string|max:255',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
        ]);

        LabSchedule::create($data);

        return redirect()
            ->route('laboran.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(LabSchedule $schedule)
    {
        $this->checkRole();

        return view('laboran.schedules.form', compact('schedule'));
    }

    public function update(Request $request, LabSchedule $schedule)
    {
        $this->checkRole();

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

        return redirect()
            ->route('laboran.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(LabSchedule $schedule)
    {
        $this->checkRole();

        $schedule->delete();

        return redirect()
            ->route('laboran.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}