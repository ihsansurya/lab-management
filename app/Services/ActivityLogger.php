<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Str;

class ActivityLogger
{
    /**
     * Catat aktivitas. User diambil otomatis dari sesi.
     * Tidak ada user = role 'guest', user_id null.
     */
    public static function log(string $action, ?string $description = null, ?User $actor = null): void
    {
        try {
            $request = request();
            $actor ??= $request->user();

            // IP dari Nginx (X-Real-IP). Tes lokal tanpa Nginx: pakai $request->ip().
            $ip = $request->header('X-Real-IP');
            if (! $ip || ! filter_var($ip, FILTER_VALIDATE_IP)) {
                $ip = $request->ip();
            }

            ActivityLog::create([
                'user_id'     => $actor?->id,
                'role'        => $actor?->role ?? 'guest',
                'action'      => $action,
                'ip_address'  => $ip,
                'description' => $description ? Str::limit($description, 1000, '') : null,
            ]);
        } catch (\Throwable $e) {
            // Gagal catat log tidak boleh matikan aplikasi.
            report($e);
        }
    }
}
