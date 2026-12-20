<?php

declare(strict_types=1);

use App\Enums\Peran;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->owner = User::where('peran', Peran::Owner)->first();
    $this->admin = User::where('peran', Peran::Admin)->first();
    $this->kasir = User::where('peran', Peran::Kasir)->first();
    $this->pelanggan = User::where('peran', Peran::Pelanggan)->first();
});

test('owner dapat mengakses semua modul eksekutif owner', function (): void {
    // 1. Dashboard Eksekutif
    $this->actingAs($this->owner)
        ->get(route('admin.owner.dashboard'))
        ->assertOk()
        ->assertSee('Kinerja Penjualan &amp; Margin Keuntungan', false)
        ->assertSee('EKSEKUTIF &amp; DIREKSI OUTLET', false);

    // 2. Menu Engineering Matrix (BCG / Kasavana & Smith)
    $this->actingAs($this->owner)
        ->get(route('admin.owner.menu-engineering'))
        ->assertOk()
        ->assertSee('Menu Engineering Matrix', false)
        ->assertSee('STARS (Bintang)')
        ->assertSee('WORKHORSES (Plowhorse)')
        ->assertSee('PUZZLES (Peluang Laba)')
        ->assertSee('DOGS (Beban Menu)');

    // 3. Valuasi Aset Stok Bahan Baku
    $this->actingAs($this->owner)
        ->get(route('admin.owner.valuasi-aset'))
        ->assertOk()
        ->assertSee('Valuasi Persediaan Bahan Baku &amp; Rantai Pasok', false)
        ->assertSee('Total Valuasi Persediaan Gudang');

    // 4. Audit Trail & Integritas Staf
    $this->actingAs($this->owner)
        ->get(route('admin.owner.audit'))
        ->assertOk()
        ->assertSee('Pengawasan Operasional &amp; Jejak Audit Staf', false)
        ->assertSee('Matriks Kontrol Akses &amp; Pemisahan Wewenang (RBAC)', false);
});

test('kasir ditolak dengan 403 saat mencoba mengakses modul eksekutif owner', function (): void {
    $this->actingAs($this->kasir)
        ->get(route('admin.owner.dashboard'))
        ->assertForbidden();

    $this->actingAs($this->kasir)
        ->get(route('admin.owner.menu-engineering'))
        ->assertForbidden();

    $this->actingAs($this->kasir)
        ->get(route('admin.owner.valuasi-aset'))
        ->assertForbidden();

    $this->actingAs($this->kasir)
        ->get(route('admin.owner.audit'))
        ->assertForbidden();
});

test('kasir dapat membuka operasional pesanan dan barista', function (): void {
    $this->actingAs($this->kasir)
        ->get(route('admin.pesanan'))
        ->assertOk()
        ->assertSee('Pesanan &amp; Barista', false);
});

test('pelanggan dilarang membuka panel admin operasional maupun owner', function (): void {
    $this->actingAs($this->pelanggan)
        ->get(route('admin.dashboard'))
        ->assertForbidden();

    $this->actingAs($this->pelanggan)
        ->get(route('admin.owner.dashboard'))
        ->assertForbidden();
});

test('login sebagai owner langsung dialihkan ke dashboard admin dalam mode lihat saja', function (): void {
    $response = $this->post(route('masuk.proses'), [
        'email' => 'owner@sembadacaffe.id',
        'password' => 'Sembada#2026',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticated();
});

test('owner melihat tampilan dashboard admin yang sama tetapi akses tulis dan pos dikunci', function (): void {
    $this->actingAs($this->owner)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Mode Lihat Saja (Owner)')
        ->assertSee('Terkunci');

    // Owner dapat melihat halaman manajemen/operasional (GET)
    $this->actingAs($this->owner)->get(route('admin.pesanan'))->assertOk();
    $this->actingAs($this->owner)->get(route('admin.produk'))->assertOk();
    $this->actingAs($this->owner)->get(route('admin.stok'))->assertOk();
    $this->actingAs($this->owner)->get(route('admin.keuangan'))->assertOk();
    $this->actingAs($this->owner)->get(route('admin.pengaturan'))->assertOk();

    // Owner dikunci (403) dari Terminal POS Kasir dan semua aksi ubah/tambah/hapus data
    $this->actingAs($this->owner)->get(route('admin.pos.kasir'))->assertForbidden();
    $this->actingAs($this->owner)->post(route('admin.produk.simpan'), [])->assertForbidden();
    $this->actingAs($this->owner)->post(route('admin.stok.masuk'), [])->assertForbidden();
    $this->actingAs($this->owner)->put(route('admin.pengaturan.simpan'), [])->assertForbidden();
});

test('halaman masuk menyediakan tombol uji cepat untuk 4 peran termasuk owner', function (): void {
    $this->get(route('masuk'))
        ->assertOk()
        ->assertSee('owner@sembadacaffe.id')
        ->assertSee('admin@sembadacaffe.id')
        ->assertSee('kasir@sembadacaffe.id')
        ->assertSee('rian.pratama@gmail.com')
        ->assertSee('Owner');
});

test('admin ditolak dengan 403 saat mencoba mengakses modul eksekutif owner', function (): void {
    $this->actingAs($this->admin)
        ->get(route('admin.owner.dashboard'))
        ->assertForbidden();

    $this->actingAs($this->admin)
        ->get(route('admin.owner.menu-engineering'))
        ->assertForbidden();

    $this->actingAs($this->admin)
        ->get(route('admin.owner.valuasi-aset'))
        ->assertForbidden();

    $this->actingAs($this->admin)
        ->get(route('admin.owner.audit'))
        ->assertForbidden();
});

test('owner dapat menggunakan filter rentang waktu dan mengekspor laporan eksekutif', function (): void {
    $this->actingAs($this->owner)
        ->get(route('admin.owner.dashboard', ['rentang' => '7_hari']))
        ->assertOk()
        ->assertSee('7 Hari Terakhir');

    $response = $this->actingAs($this->owner)
        ->get(route('admin.owner.export', ['format' => 'excel']));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('text/csv');
});

test('owner dapat menyetujui pengajuan approval dan mengelola staf operasional', function (): void {
    $approval = \App\Models\PengajuanApproval::first();
    if ($approval) {
        $this->actingAs($this->owner)
            ->post(route('admin.owner.approval.putuskan', $approval), [
                'keputusan' => 'disetujui',
                'catatan' => 'Disetujui untuk operasional akhir pekan',
            ])
            ->assertRedirect();

        expect($approval->fresh()->status)->toBe('disetujui');
    }

    // Tambah Staf Baru
    $this->actingAs($this->owner)
        ->post(route('admin.owner.staf.tambah'), [
            'nama' => 'Staf Barista Baru',
            'email' => 'barista.baru@sembadacaffe.id',
            'peran' => 'kasir',
            'password' => 'Password#123',
        ])
        ->assertRedirect();

    expect(User::where('email', 'barista.baru@sembadacaffe.id')->exists())->toBeTrue();
});
