<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class PengaturanPolicy
{
    public function kelolaPengaturan(User $user): bool
    {
        return $user->adalahAdmin();
    }

    public function kelolaKeuangan(User $user): bool
    {
        return $user->adalahAdmin();
    }
}
