<?php

declare(strict_types=1);

use App\Enums\Peran;
use App\Models\Member;
use App\Models\Outlet;
use App\Models\Produk;
use App\Models\ShiftKasir;
use App\Models\User;

beforeEach(function (): void {
    $this->kasir = User::where('peran', Peran::Kasir)->first() ?? User::factory()->create(['peran' => Peran::Kasir]);
    $this->admin = User::where('peran', Peran::Admin)->first() ?? User::factory()->create(['peran' => Peran::Admin]);
    $this->owner = User::where('peran', Peran::Owner)->first() ?? User::factory()->create(['peran' => Peran::Owner]);
    $this->pelanggan = User::where('peran', Peran::Pelanggan)->first() ?? User::factory()->create(['peran' => Peran::Pelanggan]);
});

test('login kasir diarahkan langsung ke terminal POS kasir', function (): void {
    $response = $this->post(route('masuk.proses'), [
        'email' => $this->kasir->email,
        'password' => 'Sembada#2026',
    ]);

    $response->assertRedirect(route('admin.pos.kasir'));
});

test('kasir, admin, dan owner dapat mengakses semua modul POS kasir', function (): void {
    // 1. Kasir
    $this->actingAs($this->kasir);
    $this->get(route('admin.pos.kasir'))->assertOk()->assertSee('POINT OF SALE');
    $this->get(route('admin.pos.pesanan'))->assertOk()->assertSee('Pantau antrean dan lanjutkan pelayanan');
    $this->get(route('admin.pos.dashboard'))->assertOk()->assertSee('Pendapatan hari ini');
    $this->get(route('admin.pos.shift'))->assertOk()->assertSee('Rekonsiliasi kas');

    // 2. Admin
    $this->actingAs($this->admin);
    $this->get(route('admin.pos.kasir'))->assertOk();

    // 3. Owner (dikunci dari Terminal POS Kasir)
    $this->actingAs($this->owner);
    $this->get(route('admin.pos.kasir'))->assertForbidden();
});

test('pelanggan dilarang mengakses POS kasir', function (): void {
    $this->actingAs($this->pelanggan);
    $this->get(route('admin.pos.kasir'))->assertForbidden();
});

test('kasir dapat mencari member melalui endpoint json', function (): void {
    $this->actingAs($this->kasir);

    $response = $this->postJson(route('admin.pos.member.cari'), [
        'q' => 'Rian',
    ]);

    $response->assertOk()
        ->assertJsonPath('sukses', true)
        ->assertJsonStructure([
            'sukses',
            'data' => [
                '*' => ['id', 'kode_member', 'nama', 'telepon', 'tier', 'poin', 'diskon_persen'],
            ],
        ]);
});

test('kasir dapat mendaftarkan member baru langsung dari pop-up modal POS', function (): void {
    $this->actingAs($this->kasir);

    $teleponAcak = '0812' . rand(10000000, 99999999);
    $response = $this->postJson(route('admin.pos.member.tambah'), [
        'nama' => 'Pelanggan Baru POS',
        'telepon' => $teleponAcak,
        'email' => 'pelanggan' . rand(100, 999) . '@test.id',
    ]);

    $response->assertOk()
        ->assertJsonPath('sukses', true)
        ->assertJsonPath('member.nama', 'Pelanggan Baru POS');

    $this->assertDatabaseHas('users', [
        'telepon' => $teleponAcak,
        'peran' => Peran::Pelanggan->value,
    ]);
});

test('kasir dapat memproses transaksi penjualan POS dengan sukses', function (): void {
    $this->actingAs($this->kasir);

    $kategori = \App\Models\Kategori::first() ?? \App\Models\Kategori::query()->create([
        'nama' => 'Coffee',
        'slug' => 'coffee',
        'urutan' => 1,
        'aktif' => true,
    ]);

    $produk = Produk::first() ?? Produk::query()->create([
        'kategori_id' => $kategori->id,
        'sku' => 'SMB-TST-001',
        'nama' => 'Kopi Arenian Test',
        'slug' => 'kopi-arenian-test',
        'harga_dasar' => 25000,
        'hpp' => 8000,
        'tersedia' => true,
    ]);

    $response = $this->postJson(route('admin.pos.transaksi.simpan'), [
        'jenis_layanan' => 'dine_in',
        'nomor_meja_input' => '05',
        'tipe_pelanggan' => 'non_member',
        'nama_pemesan' => 'Bpk. Hendra Tamu',
        'metode_bayar' => 'tunai',
        'aksi' => 'bayar',
        'uang_diterima' => 100000,
        'items' => [
            [
                'produk_id' => $produk->id,
                'qty' => 2,
                'harga_satuan' => $produk->harga_dasar,
                'nama_varian' => 'Regular',
            ],
        ],
    ]);

    $response->assertOk()
        ->assertJsonPath('sukses', true)
        ->assertJsonPath('pesan', 'Pembayaran berhasil diproses!');

    $this->assertDatabaseHas('pesanan', [
        'nama_pemesan' => 'Bpk. Hendra Tamu',
        'status' => 'lunas',
    ]);
});

test('kasir dapat mencatat mutasi kas dan menutup shift dengan rekonsiliasi', function (): void {
    $this->actingAs($this->kasir);

    // 1. Catat Mutasi Kas
    $mutasiResponse = $this->post(route('admin.pos.shift.mutasi'), [
        'jenis' => 'keluar',
        'kategori' => 'Beli plastik take away',
        'nominal' => 25000,
        'keterangan' => 'Kehabisan kantong take away di kasir',
    ]);
    $mutasiResponse->assertRedirect(route('admin.pos.shift'));

    $this->assertDatabaseHas('mutasi_kas', [
        'kategori' => 'Beli plastik take away',
        'nominal' => 25000,
    ]);

    // 2. Tutup Shift
    $shift = ShiftKasir::where('status', 'buka')->first();
    $tutupResponse = $this->post(route('admin.pos.shift.tutup', $shift->id), [
        'uang_fisik_disetor' => 500000,
        'catatan' => 'Shift selesai ditutup dengan aman.',
    ]);
    $tutupResponse->assertRedirect(route('admin.pos.shift'));

    expect($shift->fresh()->status)->toBe('ditutup');
});

test('endpoint notif-online menghitung pesanan online yang sudah lunas dan berkurang saat diproses', function (): void {
    $this->actingAs($this->kasir);

    $pesananOnline = \App\Models\Pesanan::query()->create([
        'kode' => 'SMB-ONL-' . rand(1000, 9999),
        'user_id' => $this->pelanggan->id,
        'outlet_id' => Outlet::first()?->id,
        'kasir_id' => null,
        'nama_pemesan' => 'Pelanggan Online Lunas',
        'telepon_pemesan' => '081234567890',
        'jenis_layanan' => \App\Enums\LayananPesanan::PickUp,
        'status' => \App\Enums\StatusPesanan::Lunas,
        'metode_bayar' => \App\Enums\MetodeBayar::Qris,
        'subtotal' => 30000,
        'diskon' => 0,
        'pajak' => 3000,
        'biaya_layanan' => 0,
        'biaya_pengiriman' => 0,
        'total_akhir' => 33000,
        'poin_didapat' => 3,
        'dibayar_pada' => now(),
    ]);

    $res = $this->getJson(route('admin.pos.notif-online'));
    $res->assertOk()
        ->assertJsonPath('count', 1)
        ->assertJsonPath('orders.0.kode', $pesananOnline->kode);

    // Saat kasir memproses pesanan menjadi diproses, notif berkurang jadi 0
    $this->post(route('admin.pos.pesanan.status', $pesananOnline->id), [
        'status' => 'diproses',
    ])->assertRedirect();

    $resSetelahDiproses = $this->getJson(route('admin.pos.notif-online'));
    $resSetelahDiproses->assertOk()
        ->assertJsonPath('count', 0);
});
