<?php

declare(strict_types=1);

namespace App\Enums;

enum TierMember: string
{
    case Bronze = 'bronze';
    case Silver = 'silver';
    case Gold = 'gold';

    public function label(): string
    {
        return match ($this) {
            self::Bronze => 'Bronze Member',
            self::Silver => 'Silver Member',
            self::Gold => 'Gold Member',
        };
    }

    public function multiplierPoin(): float
    {
        return match ($this) {
            self::Bronze => 1.0,
            self::Silver => 1.5,
            self::Gold => 2.0,
        };
    }

    public static function dariPoin12Bulan(int $totalPoin): self
    {
        if ($totalPoin >= 750) {
            return self::Gold;
        }
        if ($totalPoin >= 250) {
            return self::Silver;
        }

        return self::Bronze;
    }
}
