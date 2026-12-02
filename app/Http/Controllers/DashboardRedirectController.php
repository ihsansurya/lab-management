<?php

namespace App\Http\Controllers;

class DashboardRedirectController extends Controller
{
    public function index()
    {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'laboran' => redirect()->route('laboran.dashboard'),
            'pengguna' => redirect()->route('pengguna.dashboard'),
            default => abort(403, 'Role tidak dikenal.'),
        };
    }
}
