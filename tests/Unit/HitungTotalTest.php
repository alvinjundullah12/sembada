<?php

declare(strict_types=1);

use App\Enums\LayananPesanan;
use App\Enums\TierMember;
use App\Models\Pengaturan;
use App\Services\Pesanan\HitungTotal;

it('menghitung rincian subtotal, diskon, biaya pengiriman, pajak 11 persen, dan poin dengan presisi integer Rupiah', function (): void {
    Pengaturan::disetel('pajak_persen', '11');
    Pengaturan::disetel('biaya_layanan', '2000');

    $kalkulator = app(HitungTotal::class);

    $hasil = $kalkulator->hitung(
        subtotalProduk: 100000,
        jenisLayanan: LayananPesanan::Delivery,
        diskonVoucher: 10000,
        ongkosKirim: 12000,
        tierMember: TierMember::Gold
    );

    expect($hasil['subtotal'])->toBe(100000)
        ->and($hasil['diskon'])->toBe(10000)
        ->and($hasil['biaya_pengiriman'])->toBe(12000)
        ->and($hasil['biaya_layanan'])->toBe(2000)
        ->and($hasil['pajak'])->toBe(9900)
        ->and($hasil['total_akhir'])->toBe(113900)
        ->and($hasil['poin_didapat'])->toBe(18);
});

it('mengabaikan biaya pengiriman jika layanan adalah Dine-In atau Pick Up', function (): void {
    Pengaturan::disetel('pajak_persen', '11');
    Pengaturan::disetel('biaya_layanan', '2000');

    $kalkulator = app(HitungTotal::class);

    $hasil = $kalkulator->hitung(
        subtotalProduk: 50000,
        jenisLayanan: LayananPesanan::PickUp,
        diskonVoucher: 0,
        ongkosKirim: 15000,
        tierMember: TierMember::Bronze
    );

    expect($hasil['biaya_pengiriman'])->toBe(0)
        ->and($hasil['pajak'])->toBe(5500)
        ->and($hasil['total_akhir'])->toBe(57500)
        ->and($hasil['poin_didapat'])->toBe(5);
});
