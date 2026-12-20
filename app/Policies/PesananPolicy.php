<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function view(User $user, Pesanan $pesanan): bool
    {
        if ($user->adalahAdminAtauKasir()) {
            return true;
        }

        return $pesanan->user_id !== null && $pesanan->user_id === $user->id;
    }

    public function ubahStatus(User $user, Pesanan $pesanan): bool
    {
        return $user->adalahAdminAtauKasir();
    }

    public function ajukanRetur(User $user, Pesanan $pesanan): bool
    {
        return $pesanan->user_id === $user->id && $pesanan->masihBisaAjukanRetur();
    }
}
