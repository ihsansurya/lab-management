<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'pengguna', 403);

        return view('pengguna.dashboard', [
            'availableItems' => Item::where('available_stock', '>', 0)->count(),
            'myLoans' => Loan::where('user_id', auth()->id())->count(),
            'pendingLoans' => Loan::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->count(),
        ]);
    }

    public function catalog()
    {
        abort_unless(auth()->user()->role === 'pengguna', 403);

        $items = Item::where('available_stock', '>', 0)
            ->whereNotIn('condition', ['rusak_berat', 'maintenance'])
            ->latest()
            ->paginate(12);

        return view('pengguna.catalog', compact('items'));
    }

    public function schedules()
    {
        abort_unless(auth()->user()->role === 'pengguna', 403);

        $schedules = \App\Models\LabSchedule::whereNotIn(
            'status',
            ['dibatalkan']
        )->orderBy('date')->paginate(10);

        return view('pengguna.schedules', compact('schedules'));
    }
}