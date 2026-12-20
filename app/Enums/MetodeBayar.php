<?php

declare(strict_types=1);

namespace App\Enums;

enum MetodeBayar: string
{
    case Qris = 'qris';
    case VaBca = 'va_bca';
    case VaMandiri = 'va_mandiri';
    case VaBri = 'va_bri';
    case VaBni = 'va_bni';
    case EwalletGopay = 'ewallet_gopay';
    case BayarDiKasir = 'bayar_di_kasir';

    public function label(): string
    {
        return match ($this) {
            self::Qris => 'QRIS Instan (Semua Bank & E-Wallet)',
            self::VaBca => 'BCA Virtual Account',
            self::VaMandiri => 'Mandiri Virtual Account',
            self::VaBri => 'BRI Virtual Account',
            self::VaBni => 'BNI Virtual Account',
            self::EwalletGopay => 'GoPay / E-Wallet',
            self::BayarDiKasir => 'Bayar di Kasir (Tunai / EDC)',
        };
    }

    public function bolehUntukLayanan(LayananPesanan $layanan): bool
    {
        if ($this === self::BayarDiKasir) {
            return in_array($layanan, [LayananPesanan::DineIn, LayananPesanan::PickUp], true);
        }

        return true;
    }
}
