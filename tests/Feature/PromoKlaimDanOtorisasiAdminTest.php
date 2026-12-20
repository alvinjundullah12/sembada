<?php

use App\Enums\Peran;
use App\Models\User;
use App\Models\Voucher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('peran', Peran::Admin)->first();
    $this->kasir = User::where('peran', Peran::Kasir)->first();
    $this->pelanggan = User::where('peran', Peran::Pelanggan)->first();
    $this->voucher = Voucher::where('aktif', true)->where('harga_tukar_poin', 0)->first();
});

test('pelanggan dapat mengklaim promo dan setelah diklaim promo menampilkan tulisan Sudah Diklaim', function () {
    $this->actingAs($this->pelanggan);

    // Buka halaman promo sebelum klaim, pastikan voucher tersedia
    $responseAwal = $this->get(route('pelanggan.promo'));
    $responseAwal->assertOk();

    // Klaim voucher promo
    $responseKlaim = $this->post(route('pelanggan.promo.klaim', $this->voucher));
    $responseKlaim->assertSessionHas('sukses');

    // Buka kembali halaman promo, verifikasi ada teks "Sudah Diklaim"
    $responseSetelahKlaim = $this->get(route('pelanggan.promo'));
    $responseSetelahKlaim->assertOk();
    $responseSetelahKlaim->assertSee('Sudah Diklaim');

    // Buka halaman dompet voucher akun, pastikan juga terdapat status Sudah Diklaim / Siap Pakai
    $responseAkun = $this->get(route('akun.voucher'));
    $responseAkun->assertOk();
    $responseAkun->assertSee('Sudah Diklaim');
});

test('tamu guest tidak dapat mengklaim promo dan diarahkan ke login', function () {
    $responseKlaim = $this->post(route('pelanggan.promo.klaim', $this->voucher));
    $responseKlaim->assertRedirect(route('masuk'));
    $responseKlaim->assertSessionHas('galat');
});

test('hanya admin yang bisa membuat voucher promo baru dan mengakses CRM', function () {
    $this->actingAs($this->admin);

    $responseCrm = $this->get(route('admin.crm'));
    $responseCrm->assertOk();

    $responseBuat = $this->post(route('admin.crm.voucher'), [
        'kode' => 'PROMOADMIN2026',
        'nama' => 'Voucher Eksklusif Dari Admin',
        'tipe_potongan' => 'nominal',
        'nilai_potongan' => 20000,
        'min_belanja' => 60000,
        'kuota_total' => 50,
        'harga_tukar_poin' => 0,
    ]);

    $responseBuat->assertSessionHas('sukses');
    $this->assertDatabaseHas('voucher', [
        'kode' => 'PROMOADMIN2026',
        'nama' => 'Voucher Eksklusif Dari Admin',
    ]);
});

test('kasir tidak dapat mengakses crm atau membuat promo voucher dan dibatasi dengan 403', function () {
    $this->actingAs($this->kasir);

    // Kasir dilarang mengakses halaman CRM
    $responseCrm = $this->get(route('admin.crm'));
    $responseCrm->assertForbidden();

    // Kasir dilarang membuat voucher promo
    $responseBuat = $this->post(route('admin.crm.voucher'), [
        'kode' => 'PROMOBYILLEGAL',
        'nama' => 'Voucher Kasir Ilegal',
        'tipe_potongan' => 'nominal',
        'nilai_potongan' => 10000,
        'min_belanja' => 30000,
        'kuota_total' => 20,
        'harga_tukar_poin' => 0,
    ]);
    $responseBuat->assertForbidden();

    $this->assertDatabaseMissing('voucher', [
        'kode' => 'PROMOBYILLEGAL',
    ]);
});

test('pelanggan biasa tidak dapat mengakses crm atau membuat promo voucher', function () {
    $this->actingAs($this->pelanggan);

    $responseCrm = $this->get(route('admin.crm'));
    $responseCrm->assertForbidden();

    $responseBuat = $this->post(route('admin.crm.voucher'), [
        'kode' => 'PROMOBYPELANGGAN',
        'nama' => 'Voucher Pelanggan Ilegal',
        'tipe_potongan' => 'nominal',
        'nilai_potongan' => 10000,
        'min_belanja' => 30000,
        'kuota_total' => 20,
        'harga_tukar_poin' => 0,
    ]);
    $responseBuat->assertForbidden();

    $this->assertDatabaseMissing('voucher', [
        'kode' => 'PROMOBYPELANGGAN',
    ]);
});
