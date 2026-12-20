<?php

declare(strict_types=1);

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Livewire\Admin\TabelPesanan;
use App\Livewire\Pelanggan\LacakPesananLivewire;
use App\Livewire\Pelanggan\PanelKonfirmasiLivewire;
use App\Livewire\Pelanggan\PemantauPembayaranLivewire;
use App\Models\Keranjang;
use App\Models\Meja;
use App\Models\Produk;
use App\Models\User;
use App\Services\Pesanan\BuatPesanan;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

it('mensinkronkan halaman pembayaran, konfirmasi, lacak pesanan, dan riwayat saat admin memajukan status hingga selesai', function (): void {
    $member = User::where('email', 'rian.pratama@gmail.com')->firstOrFail();
    $admin = User::where('email', 'admin@sembadacaffe.id')->firstOrFail();
    $produk = Produk::where('sku', 'SMB-BV-002')->firstOrFail();
    $meja = Meja::firstOrFail();

    $keranjang = Keranjang::create([
        'user_id' => $member->id,
        'jenis_layanan' => LayananPesanan::DineIn->value,
        'meja_id' => $meja->id,
    ]);

    $keranjang->items()->create([
        'produk_id' => $produk->id,
        'qty' => 1,
        'harga_satuan' => $produk->harga_dasar,
    ]);

    $pesanan = app(BuatPesanan::class)->dariKeranjang($keranjang, [
        'jenis_layanan' => LayananPesanan::DineIn->value,
        'meja_id' => $meja->id,
        'nama_pemesan' => $member->nama,
        'telepon_pemesan' => $member->telepon,
        'metode_bayar' => MetodeBayar::BayarDiKasir->value,
    ], $member);

    // 1. Menunggu Pembayaran: halaman pembayaran memantau otomatis, konfirmasi menampilkan status menunggu
    $this->actingAs($member)
        ->get(route('pelanggan.pembayaran', ['kode' => $pesanan->kode]))
        ->assertOk()
        ->assertSee('Halaman memantau status pembayaran otomatis setiap 5 detik');

    $this->actingAs($member)
        ->get(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode]))
        ->assertOk()
        ->assertSee('Menunggu Konfirmasi Pembayaran')
        ->assertSee('wire:poll.5s="segarkan"', false);

    // 2. Admin klik Terima Bayar -> Status menjadi Lunas
    $this->actingAs($admin);
    Livewire::test(TabelPesanan::class)
        ->call('ubahStatusCepat', $pesanan->id, StatusPesanan::Lunas->value);

    expect($pesanan->fresh()->status)->toBe(StatusPesanan::Lunas);

    // Pemantau pembayaran otomatis mengalihkan ke /konfirmasi/{kode}
    $this->actingAs($member);
    Livewire::test(PemantauPembayaranLivewire::class, ['kode' => $pesanan->kode])
        ->call('cekStatus')
        ->assertRedirect(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode]));

    // Riwayat berjalan harus menghitung status Lunas
    $this->actingAs($member)
        ->get(route('akun.riwayat', ['status' => 'berjalan']))
        ->assertOk()
        ->assertSee($pesanan->kode)
        ->assertSee('Lacak Pesanan');

    // 3. Admin klik Mulai Racik -> Diproses
    $this->actingAs($admin);
    Livewire::test(TabelPesanan::class)
        ->call('ubahStatusCepat', $pesanan->id, StatusPesanan::Diproses->value);

    $this->actingAs($member)
        ->get(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode]))
        ->assertOk()
        ->assertSee('Pesanan Sedang Disiapkan!')
        ->assertSee('SEDANG DIPROSES');

    // 4. Admin klik Siap Saji -> SiapDiambil
    $this->actingAs($admin);
    Livewire::test(TabelPesanan::class)
        ->call('ubahStatusCepat', $pesanan->id, StatusPesanan::SiapDiambil->value);

    $this->actingAs($member)
        ->get(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode]))
        ->assertOk()
        ->assertSee('Pesanan Siap Disajikan!');

    // 5. Admin klik Selesaikan -> Selesai
    $this->actingAs($admin);
    Livewire::test(TabelPesanan::class)
        ->call('ubahStatusCepat', $pesanan->id, StatusPesanan::Selesai->value);

    expect($pesanan->fresh()->status)->toBe(StatusPesanan::Selesai);

    // Halaman konfirmasi tidak lagi stuck di step 3 atau menampilkan estimasi/sedang dipersiapkan/polling
    $responseKonfirmasi = $this->actingAs($member)
        ->get(route('pelanggan.konfirmasi', ['kode' => $pesanan->kode]))
        ->assertOk()
        ->assertSee('Pesanan Telah Selesai Diserahkan!')
        ->assertSee('SELESAI • PESANAN TELAH DISERAHKAN')
        ->assertSee('Telah dikreditkan ke dompet loyalitas member Anda')
        ->assertDontSee('ESTIMASI:')
        ->assertDontSee('sedang dipersiapkan oleh Barista')
        ->assertDontSee('wire:poll.5s');

    // Livewire PanelKonfirmasiLivewire juga bersih
    Livewire::test(PanelKonfirmasiLivewire::class, ['kode' => $pesanan->kode])
        ->assertSee('Pesanan Telah Selesai Diserahkan!')
        ->assertDontSee('ESTIMASI:');

    // Lacak pesanan juga menampilkan Selesai tanpa polling/pulse
    Livewire::test(LacakPesananLivewire::class)
        ->set('kodeCari', $pesanan->kode)
        ->call('cariPesanan')
        ->assertSee('Pesanan Telah Diserahkan')
        ->assertDontSee('wire:poll.5s');
});
