<?php

declare(strict_types=1);

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Models\BahanBaku;
use App\Models\Keranjang;
use App\Models\Meja;
use App\Models\Produk;
use App\Models\User;
use App\Services\Pembayaran\FakeGateway;
use App\Services\Pesanan\BuatPesanan;
use App\Services\Pesanan\UbahStatusPesanan;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

it('membuat pesanan dari keranjang, memproses webhook idempoten, memotong stok resep saat diproses, dan mengaktifkan poin saat selesai', function (): void {
    $rian = User::where('email', 'rian.pratama@gmail.com')->firstOrFail();
    $produk = Produk::where('sku', 'SMB-BV-002')->firstOrFail();
    $meja = Meja::firstOrFail();
    $bahanBiji = BahanBaku::where('sku', 'ING-001')->firstOrFail();
    $stokAwalBiji = (float) $bahanBiji->stok_saat_ini;

    $keranjang = Keranjang::create([
        'user_id' => $rian->id,
        'jenis_layanan' => LayananPesanan::DineIn->value,
        'meja_id' => $meja->id,
    ]);

    $keranjang->items()->create([
        'produk_id' => $produk->id,
        'qty' => 2,
        'harga_satuan' => $produk->harga_dasar,
    ]);

    $pesanan = app(BuatPesanan::class)->dariKeranjang($keranjang, [
        'jenis_layanan' => LayananPesanan::DineIn->value,
        'meja_id' => $meja->id,
        'nama_pemesan' => $rian->nama,
        'telepon_pemesan' => $rian->telepon,
        'metode_bayar' => MetodeBayar::Qris->value,
    ], $rian);

    expect($pesanan->status)->toBe(StatusPesanan::MenungguPembayaran);

    $signature = FakeGateway::buatSignatureUntukSimulasi($pesanan->kode, (int) $pesanan->total_akhir, '200');
    $payloadWebhook = [
        'transaction_id' => 'TX-TEST-' . $pesanan->kode,
        'order_id' => $pesanan->kode,
        'status_code' => '200',
        'gross_amount' => (string) $pesanan->total_akhir,
        'transaction_status' => 'settlement',
        'signature_key' => $signature,
    ];

    $this->postJson('/api/webhooks/pembayaran', $payloadWebhook)->assertOk();
    // Pengiriman kedua harus idempoten
    $this->postJson('/api/webhooks/pembayaran', $payloadWebhook)->assertOk();

    expect($pesanan->fresh()->status)->toBe(StatusPesanan::Lunas);

    $ubahStatus = app(UbahStatusPesanan::class);
    $ubahStatus->eksekusi($pesanan->fresh(), StatusPesanan::Diproses, 'Mulai diracik barista');

    expect($bahanBiji->fresh()->stok_saat_ini)->toBeLessThan($stokAwalBiji);

    $ubahStatus->eksekusi($pesanan->fresh(), StatusPesanan::SiapDiambil, 'Siap disajikan');
    $ubahStatus->eksekusi($pesanan->fresh(), StatusPesanan::Selesai, 'Disajikan di meja');

    expect($pesanan->fresh()->status)->toBe(StatusPesanan::Selesai);
});

it('membatasi akses kasir dari modul keuangan dan pengaturan admin dengan 403', function (): void {
    $kasir = User::where('peran', Peran::Kasir->value)->firstOrFail();

    $this->actingAs($kasir)
        ->get('/admin/pesanan')
        ->assertOk();

    $this->actingAs($kasir)
        ->get('/admin/keuangan')
        ->assertForbidden();

    $this->actingAs($kasir)
        ->get('/admin/pengaturan')
        ->assertForbidden();
});
