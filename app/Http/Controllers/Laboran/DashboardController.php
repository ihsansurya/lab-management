<?php

namespace App\Http\Controllers\Laboran;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'laboran', 403);

        return view('laboran.dashboard', [
            'totalItems' => Item::count(),
            'availableItems' => Item::where('available_stock', '>', 0)->count(),
            'pendingLoans' => Loan::where('status', 'pending')->count(),
        ]);
    }
}