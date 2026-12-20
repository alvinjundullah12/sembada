<?php

declare(strict_types=1);

namespace App\Enums;

enum Peran: string
{
    case Pelanggan = 'pelanggan';
    case Kasir = 'kasir';
    case Admin = 'admin';
    case Owner = 'owner';

    public function label(): string
    {
        return match ($this) {
            self::Pelanggan => 'Pelanggan',
            self::Kasir => 'Kasir & Operasional',
            self::Admin => 'Administrator Toko',
            self::Owner => 'Owner / Pemilik Usaha',
        };
    }

    public function bolehAksesPanelAdmin(): bool
    {
        return in_array($this, [self::Kasir, self::Admin, self::Owner], true);
    }

    public function adalahOwner(): bool
    {
        return $this === self::Owner;
    }
}
