<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $emailForLog = Str::limit($credentials['email'], 100, '');

        // Batas percobaan per kombinasi email + IP
        $key = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($key);

            ActivityLogger::log('LOGIN_THROTTLED', 'Terlalu banyak percobaan login: ' . $emailForLog);

            return back()
                ->withErrors([
                    'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
                ])
                ->onlyInput('email');
        }

        if (Auth::attempt($credentials)) {
            RateLimiter::clear($key);

            // Cegah session fixation
            $request->session()->regenerate();

            $user = Auth::user();

            $route = match ($user->role) {
                'admin' => 'admin.dashboard',
                'laboran' => 'laboran.dashboard',
                'pengguna' => 'pengguna.dashboard',
                default => null,
            };

            if ($route) {
                ActivityLogger::log('LOGIN_SUCCESS', 'Login berhasil');

                return redirect()->route($route);
            }

            // Role tidak valid: keluarkan lagi
            ActivityLogger::log('LOGIN_FAILED', 'Role tidak valid untuk akun ID ' . $user->id);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            abort(403, 'Role pengguna tidak valid.');
        }

        RateLimiter::hit($key, self::DECAY_SECONDS);

        // Email terdaftar: log atas nama user itu. Tidak terdaftar: guest, user_id null.
        $known = User::where('email', $credentials['email'])->first();

        ActivityLogger::log('LOGIN_FAILED', 'Gagal login: ' . $emailForLog, $known);

        // Pesan sama untuk email salah dan password salah
        return back()
            ->withErrors([
                'email' => 'Email atau password yang dimasukkan salah.',
            ])
            ->onlyInput('email');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        ActivityLogger::log('LOGOUT', 'Logout');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
