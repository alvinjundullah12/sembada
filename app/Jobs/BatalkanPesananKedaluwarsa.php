<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Services\Pesanan\UbahStatusPesanan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BatalkanPesananKedaluwarsa implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(UbahStatusPesanan $ubahStatusPesanan): void
    {
        $pesananKedaluwarsa = Pesanan::query()
            ->where('status', StatusPesanan::MenungguPembayaran->value)
            ->where('metode_bayar', '!=', MetodeBayar::BayarDiKasir->value)
            ->whereNotNull('batas_bayar_pada')
            ->where('batas_bayar_pada', '<', now())
            ->get();

        foreach ($pesananKedaluwarsa as $pesanan) {
            $ubahStatusPesanan->eksekusi(
                pesanan: $pesanan,
                statusBaru: StatusPesanan::Kedaluwarsa,
                catatan: 'Dibatalkan otomatis karena batas waktu pembayaran 15 menit telah terlewati.'
            );

            $pesanan->pembayaran?->update(['status' => 'expire']);
        }
    }
}
