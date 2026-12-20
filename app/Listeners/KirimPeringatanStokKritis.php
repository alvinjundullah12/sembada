<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\Peran;
use App\Events\StokKritisTerdeteksi;
use App\Jobs\KirimNotifikasiJob;
use App\Models\User;

class KirimPeringatanStokKritis
{
    public function handle(StokKritisTerdeteksi $event): void
    {
        $bahan = $event->bahanBaku;
        $daftarAdmin = User::query()->where('peran', Peran::Admin->value)->get();

        foreach ($daftarAdmin as $admin) {
            KirimNotifikasiJob::dispatch(
                userId: $admin->id,
                kategori: 'stok_kritis',
                judul: "Peringatan Stok Kritis: {$bahan->nama}",
                pesan: "Sisa stok {$bahan->nama} saat ini {$bahan->stok_saat_ini} {$bahan->satuan} (batas minimum: {$bahan->stok_minimum} {$bahan->satuan}). Segera buat Purchase Order.",
                tautan: route('admin.stok')
            );
        }
    }
}
