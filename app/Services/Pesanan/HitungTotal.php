<?php

declare(strict_types=1);

namespace App\Services\Pesanan;

use App\Enums\LayananPesanan;
use App\Enums\TierMember;
use App\Models\Pengaturan;

class HitungTotal
{
    public function hitung(
        int $subtotalProduk,
        LayananPesanan $jenisLayanan,
        int $diskonVoucher = 0,
        int $ongkosKirim = 0,
        ?TierMember $tierMember = null
    ): array {
        $subtotal = max(0, $subtotalProduk);
        $diskon = min($subtotal, max(0, $diskonVoucher));
        $dasarPengenaanPajak = max(0, $subtotal - $diskon);

        $pajakPersen = (int) Pengaturan::ambil('pajak_persen', config('sembada.default_pengaturan.pajak_persen', 11));
        $biayaLayananTetap = (int) Pengaturan::ambil('biaya_layanan', config('sembada.default_pengaturan.biaya_layanan', 2000));

        $pajak = (int) round($dasarPengenaanPajak * ($pajakPersen / 100));
        $biayaLayanan = $subtotal > 0 ? $biayaLayananTetap : 0;
        $biayaPengiriman = $jenisLayanan === LayananPesanan::Delivery ? max(0, $ongkosKirim) : 0;

        $totalAkhir = $dasarPengenaanPajak + $pajak + $biayaLayanan + $biayaPengiriman;

        $rupiahPerPoin = (int) config('sembada.loyalitas.rupiah_per_poin', 10000);
        $poinDasar = (int) floor($dasarPengenaanPajak / max(1, $rupiahPerPoin));
        $multiplier = $tierMember !== null ? $tierMember->multiplierPoin() : 1.0;
        $poinDidapat = (int) round($poinDasar * $multiplier);

        return [
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'pajak' => $pajak,
            'biaya_layanan' => $biayaLayanan,
            'biaya_pengiriman' => $biayaPengiriman,
            'total_akhir' => $totalAkhir,
            'poin_didapat' => $poinDidapat,
        ];
    }
}
