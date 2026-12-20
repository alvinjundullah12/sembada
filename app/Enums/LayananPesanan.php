<?php

declare(strict_types=1);

namespace App\Enums;

enum LayananPesanan: string
{
    case DineIn = 'dine_in';
    case PickUp = 'pick_up';
    case Delivery = 'delivery';

    public function label(): string
    {
        return match ($this) {
            self::DineIn => 'Dine-In',
            self::PickUp => 'Pick Up',
            self::Delivery => 'Delivery',
        };
    }

    public function deskripsi(): string
    {
        return match ($this) {
            self::DineIn => 'Nikmati langsung di meja Sembada Caffe & Eatery',
            self::PickUp => 'Ambil langsung di konter barista tanpa antre',
            self::Delivery => 'Diantar hangat oleh kurir ke alamat tujuanmu',
        };
    }
}
