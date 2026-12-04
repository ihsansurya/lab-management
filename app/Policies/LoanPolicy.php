<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    // Lihat: pemilik, atau laboran/admin.
    public function view(User $user, Loan $loan): bool
    {
        return $user->id === $loan->user_id
            || in_array($user->role, ['admin', 'laboran'], true);
    }

    // Batalkan: hanya pemilik, hanya saat masih pending.
    public function cancel(User $user, Loan $loan): bool
    {
        return $user->id === $loan->user_id && $loan->status === 'pending';
    }
}
