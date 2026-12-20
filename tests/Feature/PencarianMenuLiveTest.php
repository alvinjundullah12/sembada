<?php

declare(strict_types=1);

use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

it('memuat data semua produk pada halaman katalog untuk pencarian live gofood', function (): void {
    $response = $this->get(route('pelanggan.katalog'));

    $response->assertOk();
    $response->assertViewHas('semuaProdukList');

    $semuaMenu = $response->viewData('semuaProdukList');
    expect($semuaMenu)->not->toBeEmpty();

    $itemPertama = $semuaMenu[0];
    expect($itemPertama)
        ->toHaveKey('id')
        ->toHaveKey('nama')
        ->toHaveKey('harga_format')
        ->toHaveKey('kategori')
        ->toHaveKey('gambar')
        ->toHaveKey('rating');
});

it('memfilter live search via API endpoint berdasarkan sebagian huruf', function (): void {
    $response = $this->getJson(route('pelanggan.katalog.cari-live', ['q' => 'aren']));

    $response->assertOk();
    $response->assertJson([
        'status' => 'success',
        'query' => 'aren',
    ]);

    $data = $response->json('data');
    expect($data)->not->toBeEmpty();

    $namaList = collect($data)->pluck('nama')->all();
    $adaAren = collect($namaList)->contains(fn ($nama) => str_contains(strtolower($nama), 'aren'));
    expect($adaAren)->toBeTrue();
});

it('memfilter live search dengan kata kunci kulit', function (): void {
    $response = $this->getJson(route('pelanggan.katalog.cari-live', ['q' => 'kulit']));

    $response->assertOk();
    $data = $response->json('data');
    expect($data)->not->toBeEmpty();

    $namaList = collect($data)->pluck('nama')->all();
    $adaKulit = collect($namaList)->contains(fn ($nama) => str_contains(strtolower($nama), 'kulit'));
    expect($adaKulit)->toBeTrue();
});

it('memberikan hasil kosong jika kata kunci pencarian tidak ditemukan di sistem', function (): void {
    $response = $this->getJson(route('pelanggan.katalog.cari-live', ['q' => 'menu_yang_pasti_tidak_ada_xyz123']));

    $response->assertOk();
    expect($response->json('total'))->toBe(0)
        ->and($response->json('data'))->toBeEmpty();
});

it('memfilter grid produk pada halaman katalog saat form pencarian disubmit', function (): void {
    $response = $this->get(route('pelanggan.katalog', ['cari' => 'Matcha']));

    $response->assertOk();
    $response->assertSee('Matcha-Lah', false);
});

it('merender halaman katalog dengan rapi tanpa ada kebocoran kode javascript mentah di layar', function (): void {
    $response = $this->get(route('pelanggan.katalog'));

    $response->assertOk();
    $content = $response->getContent();
    expect($content)->not->toContain("\$1');")
        ->and($content)->toContain('x-data="gofoodLiveSearch(');
});
