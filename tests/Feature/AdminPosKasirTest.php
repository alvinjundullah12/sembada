<?php

use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Enums\TierMember;
use App\Livewire\Admin\TabelPesanan;
use App\Models\Meja;
use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('peran', Peran::Admin)->first() ?? User::factory()->create([
        'peran' => Peran::Admin,
        'aktif' => true,
    ]);

    $this->produk1 = Produk::where('tersedia', true)->first();
    $this->produk2 = Produk::where('tersedia', true)->skip(1)->first();
    $this->meja = Meja::first();
});

test('kasir dapat membuka modal tiket kasir dengan opsi walk-in default dan tombol tambah menu lain', function () {
    $this->actingAs($this->admin);

    Livewire::test(TabelPesanan::class)
        ->call('bukaModalPosManual')
        ->assertSet('modalPosManualTerbuka', true)
        ->assertSet('posTipePelanggan', 'non_member')
        ->assertSet('posNamaPemesan', 'Tamu Walk-In')
        ->assertSet('posTeleponPemesan', '081200000000')
        ->assertCount('posItems', 1)
        ->call('tambahItemMenu')
        ->assertCount('posItems', 2);
});

test('kasir dapat memilih tipe member dan mendaftarkan member baru langsung dari modal kasir', function () {
    $this->actingAs($this->admin);

    Livewire::test(TabelPesanan::class)
        ->call('bukaModalPosManual')
        ->call('setTipePelanggan', 'member')
        ->assertSet('posTipePelanggan', 'member')
        ->call('togglePanelTambahMember')
        ->assertSet('panelTambahMemberTerbuka', true)
        ->set('baruMemberNama', 'Budi Santoso')
        ->set('baruMemberTelepon', '081299887766')
        ->set('baruMemberEmail', 'budi.santoso@sembada.local')
        ->set('baruMemberTier', 'silver')
        ->call('simpanMemberBaruDariKasir')
        ->assertSet('panelTambahMemberTerbuka', false)
        ->assertSet('posTipePelanggan', 'member')
        ->assertSet('posNamaPemesan', 'Budi Santoso')
        ->assertSet('posTeleponPemesan', '081299887766');

    $userBaru = User::where('telepon', '081299887766')->first();
    expect($userBaru)->not->toBeNull();
    expect($userBaru->member)->not->toBeNull();
    expect($userBaru->member->tier)->toBe(TierMember::Silver);
});

test('kasir dapat membuat pesanan pos manual dengan beberapa menu sekaligus dan otomatis lunas', function () {
    $this->actingAs($this->admin);

    Livewire::test(TabelPesanan::class)
        ->call('bukaModalPosManual')
        ->set('posNamaPemesan', 'Dewi Lestari')
        ->set('posTeleponPemesan', '081311223344')
        ->set('posJenisLayanan', 'dine_in')
        ->set('posMejaId', $this->meja->id)
        ->set('posItems', [
            [
                'produk_id' => $this->produk1->id,
                'qty' => 2,
                'nama_lainnya' => '',
                'harga_lainnya' => null,
            ],
            [
                'produk_id' => $this->produk2->id,
                'qty' => 1,
                'nama_lainnya' => '',
                'harga_lainnya' => null,
            ],
        ])
        ->call('simpanPesananManualPos')
        ->assertSet('modalPosManualTerbuka', false);

    $pesanan = Pesanan::with(['items', 'pembayaran'])->where('telepon_pemesan', '081311223344')->first();
    expect($pesanan)->not->toBeNull();
    expect($pesanan->status)->toBe(StatusPesanan::Lunas);
    expect($pesanan->items)->toHaveCount(2);

    $subtotalDiharapkan = ((int) $this->produk1->harga_dasar * 2) + ((int) $this->produk2->harga_dasar * 1);
    expect((int) $pesanan->subtotal)->toBe($subtotalDiharapkan);
    expect($pesanan->pembayaran?->status)->toBe('settlement');
});

test('kasir dapat membuka dan menutup pop-up preview struk pdf tanpa pergi ke halaman web pelanggan', function () {
    $this->actingAs($this->admin);

    $pesanan = Pesanan::first();

    Livewire::test(TabelPesanan::class)
        ->assertSet('previewStrukKode', null)
        ->call('bukaPreviewStruk', $pesanan->kode)
        ->assertSet('previewStrukKode', $pesanan->kode)
        ->call('tutupPreviewStruk')
        ->assertSet('previewStrukKode', null);

    $response = $this->get(route('admin.pesanan.struk-pdf', ['kode' => $pesanan->kode]));
    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    expect($response->headers->get('content-disposition'))->toContain('inline');
});

test('kasir dapat mencari member terdaftar dengan live search dan memilihnya tanpa scroll panjang', function () {
    $this->actingAs($this->admin);

    $member = Member::with('user')->first();
    expect($member)->not->toBeNull();

    Livewire::test(TabelPesanan::class)
        ->call('bukaModalPosManual')
        ->call('setTipePelanggan', 'member')
        ->assertSet('posTipePelanggan', 'member')
        ->assertSet('modeCariMemberAktif', true)
        ->set('cariMember', substr($member->user->nama, 0, 4))
        ->call('pilihMember', $member->user_id)
        ->assertSet('posMemberTerpilihId', (string) $member->user_id)
        ->assertSet('posNamaPemesan', $member->user->nama)
        ->assertSet('modeCariMemberAktif', false)
        ->call('bukaPencarianMember')
        ->assertSet('modeCariMemberAktif', true)
        ->call('batalPilihMember')
        ->assertSet('posMemberTerpilihId', null);
});

test('dashboard admin menampilkan total item saat filter item dan total rp saat filter omzet', function () {
    $this->actingAs($this->admin);

    $response = $this->get(route('admin.dashboard', ['rentang' => 'hari_ini']));
    $response->assertOk();
    $response->assertSee('Item Terjual');
    $response->assertSee('Omzet (Rp)');
    $response->assertSee('Total Hari Ini:');
    $response->assertSee('Item');
});
