<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\StatusPesananBerubah;
use App\Jobs\KirimNotifikasiJob;

class TanganiPerubahanStatusPesanan
{
    public function handle(StatusPesananBerubah $event): void
    {
        $pesanan = $event->pesanan;
        if ($pesanan->user_id === null) {
            return;
        }

        $judul = "Pesanan {$pesanan->kode}: {$event->statusBaru->label()}";
        $pesan = $event->catatan ?? "Status pesanan Anda telah diperbarui menjadi {$event->statusBaru->label()}.";
        $tautan = route('pelanggan.lacak', ['kode' => $pesanan->kode]);

        KirimNotifikasiJob::dispatch(
            userId: $pesanan->user_id,
            kategori: 'pesanan',
            judul: $judul,
            pesan: $pesan,
            tautan: $tautan
        );
    }
}
