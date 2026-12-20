<?php

use App\Enums\Peran;
use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherMember;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('peran', Peran::Admin)->first();
    $this->kasir = User::where('peran', Peran::Kasir)->first();
    $this->pelanggan = User::where('peran', Peran::Pelanggan)->first();
    $this->produk = Produk::where('tersedia', true)->first();
    $this->voucher = Voucher::where('aktif', true)->where('harga_tukar_poin', 0)->first();
});

test('pengunjung guest dapat mengakses halaman publik dengan mulus', function () {
    $this->get(route('beranda'))->assertOk()->assertSee('S E M B A D A');
    $this->get(route('pelanggan.katalog'))->assertOk();
    $this->get(route('pelanggan.cerita'))->assertOk();
    $this->get(route('pelanggan.lokasi'))->assertOk();
    $this->get(route('pelanggan.promo'))->assertOk();
    $this->get(route('pelanggan.lacak'))->assertOk();
    $this->get(route('pelanggan.keranjang'))->assertOk();
    $this->get(route('pelanggan.checkout'))->assertOk()->assertSee('Pemesanan Cepat Tamu');
});

test('pengunjung guest diarahkan ke halaman masuk ketika mencoba mengakses area terproteksi akun member', function () {
    $this->get(route('akun.profil'))->assertRedirect(route('masuk'));
    $this->get(route('akun.riwayat'))->assertRedirect(route('masuk'));
    $this->get(route('akun.voucher'))->assertRedirect(route('masuk'));
});

test('pengunjung guest tidak dapat mengakses area backoffice admin', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('masuk'));
    $this->get(route('admin.pesanan'))->assertRedirect(route('masuk'));
    $this->get(route('admin.crm'))->assertRedirect(route('masuk'));
});

test('member login dapat mengakses area akun dan diarahkan ke beranda jika membuka halaman masuk', function () {
    $this->actingAs($this->pelanggan);

    $this->get(route('akun.profil'))->assertOk()->assertSee($this->pelanggan->nama);
    $this->get(route('akun.riwayat'))->assertOk();
    $this->get(route('akun.voucher'))->assertOk();

    // Pastikan tidak ada bug loop atau 403 saat member yang sudah login mengakses /masuk
    $this->get(route('masuk'))->assertRedirect(route('beranda'));
});

test('admin yang sudah login diarahkan ke dashboard admin jika membuka halaman masuk', function () {
    $this->actingAs($this->admin);

    $this->get(route('masuk'))->assertRedirect(route('admin.dashboard'));
});

test('keranjang belanja guest otomatis dimigrasikan ke akun member saat login', function () {
    // 1. Simulasikan tamu memasukkan item ke keranjang belanja
    $sessionIdTamu = 'test-guest-session-12345';
    session()->setId($sessionIdTamu);

    $keranjangTamu = Keranjang::create([
        'session_id' => $sessionIdTamu,
        'user_id' => null,
        'jenis_layanan' => 'dine_in',
    ]);

    ItemKeranjang::create([
        'keranjang_id' => $keranjangTamu->id,
        'produk_id' => $this->produk->id,
        'qty' => 3,
        'harga_satuan' => 25000,
    ]);

    expect($keranjangTamu->items()->count())->toBe(1);

    // 2. Tamu melakukan login dengan keranjang di session
    $response = $this->withSession([
        'keranjang_id' => $keranjangTamu->id,
    ])->post(route('masuk.proses'), [
        'email' => $this->pelanggan->email,
        'password' => 'Sembada#2026',
    ]);

    $response->assertRedirect(route('beranda'));

    // 3. Pastikan item keranjang tamu telah berpindah ke user_id pelanggan
    $keranjangMember = Keranjang::where('user_id', $this->pelanggan->id)->first();
    expect($keranjangMember)->not->toBeNull();
    expect($keranjangMember->items()->sum('qty'))->toBeGreaterThanOrEqual(3);
});

test('pengunjung guest tidak dapat mengklaim promo secara langsung dan diarahkan ke halaman login', function () {
    // Tamu mencoba mengklaim promo tanpa login
    $responseKlaim = $this->post(route('pelanggan.promo.klaim', $this->voucher));
    $responseKlaim->assertRedirect(route('masuk'));
    $responseKlaim->assertSessionHas('galat');

    // Halaman promo untuk guest menampilkan ajakan masuk dan tidak menampilkan "Sudah Diklaim"
    $responsePromo = $this->get(route('pelanggan.promo'));
    $responsePromo->assertOk();
    $responsePromo->assertSee('Masuk untuk Klaim');
    $responsePromo->assertDontSee('Sudah Diklaim');
});
