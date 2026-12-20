<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusPesanan: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case Lunas = 'lunas';
    case Diproses = 'diproses';
    case SiapDiambil = 'siap_diambil';
    case Dikirim = 'dikirim';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';
    case Kedaluwarsa = 'kedaluwarsa';

    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::Lunas => 'Lunas',
            self::Diproses => 'Sedang Diproses',
            self::SiapDiambil => 'Siap Diambil / Disajikan',
            self::Dikirim => 'Sedang Dikirim',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
            self::Kedaluwarsa => 'Kedaluwarsa',
        };
    }

    public function warnaBadge(): string
    {
        return match ($this) {
            self::Lunas, self::Selesai => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::MenungguPembayaran, self::Diproses, self::SiapDiambil, self::Dikirim => 'bg-amber-100 text-amber-800 border-amber-200',
            self::Dibatalkan, self::Kedaluwarsa => 'bg-rose-100 text-rose-800 border-rose-200',
        };
    }

    public function bolehTransisiKe(self $target, LayananPesanan $layanan): bool
    {
        return match ($this) {
            self::MenungguPembayaran => in_array($target, [self::Lunas, self::Dibatalkan, self::Kedaluwarsa], true),
            self::Lunas => in_array($target, [self::Diproses, self::Dibatalkan], true),
            self::Diproses => match ($layanan) {
                LayananPesanan::Delivery => in_array($target, [self::SiapDiambil, self::Dikirim], true),
                LayananPesanan::DineIn, LayananPesanan::PickUp => $target === self::SiapDiambil,
            },
            self::SiapDiambil => match ($layanan) {
                LayananPesanan::Delivery => in_array($target, [self::Dikirim, self::Selesai], true),
                LayananPesanan::DineIn, LayananPesanan::PickUp => $target === self::Selesai,
            },
            self::Dikirim => $target === self::Selesai,
            self::Selesai, self::Dibatalkan, self::Kedaluwarsa => false,
        };
    }
}
