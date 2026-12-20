<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Produk;
use App\Models\User;

class ProdukPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->adalahAdminAtauKasir();
    }

    public function create(User $user): bool
    {
        return $user->adalahAdmin();
    }

    public function update(User $user, Produk $produk): bool
    {
        return $user->adalahAdmin();
    }

    public function delete(User $user, Produk $produk): bool
    {
        return $user->adalahAdmin();
    }
}
