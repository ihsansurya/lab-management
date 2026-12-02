<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Item;
use App\Models\Loan;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $totalUsers = User::count();

        $totalItems = Item::count();

        $totalLoans = Loan::count();

        $pendingLoans = Loan::where('status', 'pending')->count();

        $activities = ActivityLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalItems',
            'totalLoans',
            'pendingLoans',
            'activities'
        ));
    }
}
