<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\LoanController;


use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Laboran\DashboardController as LaboranDashboardController;
use App\Http\Controllers\Laboran\ItemController;
use App\Http\Controllers\Laboran\ScheduleController;

use App\Http\Controllers\Pengguna\DashboardController as PenggunaDashboardController;

// HALAMAN UTAMA
Route::redirect('/', '/login');

// LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// HALAMAN SETELAH LOGIN
Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // PENGALIHAN DASHBOARD
    Route::get('/dashboard', [DashboardRedirectController::class, 'index'])
        ->name('dashboard');

    // ADMIN
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('users', UserController::class)
                ->except(['show']);
        });

    // LABORAN
    Route::middleware('role:laboran')
        ->prefix('laboran')
        ->name('laboran.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [LaboranDashboardController::class, 'index'])
                ->name('dashboard');

            // Inventaris barang
            Route::resource('items', ItemController::class)
                ->except(['show']);

            // Jadwal laboratorium
            Route::resource('schedules', ScheduleController::class)
                ->except(['show']);

            // Pengelolaan peminjaman
            Route::get('/loans', [LoanController::class, 'laboranIndex'])
                ->name('loans.index');

            Route::patch('/loans/{loan}/approve', [LoanController::class, 'approve'])
                ->name('loans.approve');

            Route::patch('/loans/{loan}/reject', [LoanController::class, 'reject'])
                ->name('loans.reject');

            Route::patch('/loans/{loan}/return', [LoanController::class, 'markReturned'])
                ->name('loans.return');
        });

    // PENGGUNA
    Route::middleware('role:pengguna')
        ->prefix('pengguna')
        ->name('pengguna.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [PenggunaDashboardController::class, 'index'])
                ->name('dashboard');

            // Katalog barang
            Route::get('/catalog', [PenggunaDashboardController::class, 'catalog'])
                ->name('catalog');

            // Pengajuan peminjaman
            Route::post('/loans', [LoanController::class, 'penggunaStore'])
                ->name('loans.store');

            // Riwayat peminjaman
            Route::get('/loans', [LoanController::class, 'penggunaIndex'])
                ->name('loans');

            // Jadwal laboratorium
            Route::get('/schedules', [PenggunaDashboardController::class, 'schedules'])
                ->name('schedules');
        });
});
