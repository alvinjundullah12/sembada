<?php

declare(strict_types=1);

use App\Http\Controllers\Pelanggan\AkunMemberController;
use App\Http\Controllers\Pelanggan\AuthPelangganController;
use App\Http\Controllers\Pelanggan\HalamanPelangganController;
use App\Http\Controllers\Pelanggan\SosialAuthController;
use App\Livewire\Pelanggan\CheckoutWizard;
use App\Livewire\Pelanggan\KeranjangBelanja;
use App\Livewire\Pelanggan\LacakPesananLivewire;
use Illuminate\Support\Facades\Route;

// Rute Publik PWA Pelanggan
Route::get('/', [HalamanPelangganController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [HalamanPelangganController::class, 'katalog'])->name('pelanggan.katalog');
Route::get('/katalog/cari-live', [HalamanPelangganController::class, 'cariMenuLive'])->name('pelanggan.katalog.cari-live');
Route::get('/keranjang', KeranjangBelanja::class)->name('pelanggan.keranjang');
Route::get('/checkout', CheckoutWizard::class)->middleware('throttle:checkout')->name('pelanggan.checkout');
Route::get('/pembayaran/{kode}', [HalamanPelangganController::class, 'halamanPembayaran'])->name('pelanggan.pembayaran');
Route::post('/pembayaran/{kode}/simulasi', [HalamanPelangganController::class, 'simulasiBayarGateway'])->name('pelanggan.pembayaran.simulasi');
Route::get('/konfirmasi/{kode}', [HalamanPelangganController::class, 'halamanKonfirmasi'])->name('pelanggan.konfirmasi');
Route::get('/konfirmasi/{kode}/struk-pdf', [HalamanPelangganController::class, 'unduhStrukPdf'])->name('pelanggan.struk.pdf');
Route::post('/pesanan/{kode}/pesan-lagi', [HalamanPelangganController::class, 'pesanLagi'])->name('pelanggan.pesan-lagi');
Route::get('/lacak-pesanan', LacakPesananLivewire::class)->name('pelanggan.lacak');

// Konten & Informasi Brand
Route::get('/cerita', [HalamanPelangganController::class, 'cerita'])->name('pelanggan.cerita');
Route::get('/tentang', [HalamanPelangganController::class, 'tentang'])->name('pelanggan.tentang');
Route::get('/lokasi', [HalamanPelangganController::class, 'lokasi'])->name('pelanggan.lokasi');
Route::post('/lokasi/reservasi', [HalamanPelangganController::class, 'simpanReservasi'])->middleware('auth')->name('pelanggan.reservasi.simpan');
Route::get('/promo', [HalamanPelangganController::class, 'promo'])->name('pelanggan.promo');
Route::post('/promo/terapkan-kode', [HalamanPelangganController::class, 'terapkanKodePromo'])->name('pelanggan.promo.terapkan');
Route::post('/promo/{voucher}/klaim', [HalamanPelangganController::class, 'klaimPromo'])->name('pelanggan.promo.klaim');
Route::get('/bantuan', [HalamanPelangganController::class, 'bantuan'])->name('pelanggan.bantuan');
Route::post('/bantuan/tiket', [HalamanPelangganController::class, 'kirimTiketBantuan'])->name('pelanggan.bantuan.kirim');
Route::get('/syarat-ketentuan', [HalamanPelangganController::class, 'syaratKetentuan'])->name('pelanggan.syarat');
Route::get('/kebijakan-privasi', [HalamanPelangganController::class, 'kebijakanPrivasi'])->name('pelanggan.privasi');
Route::get('/offline', [HalamanPelangganController::class, 'offline'])->name('pelanggan.offline');

// Autentikasi Pelanggan & Staf
Route::middleware('guest')->group(function (): void {
    Route::get('/login', fn () => redirect()->route('masuk'))->name('login');
    Route::get('/masuk', [AuthPelangganController::class, 'tampilMasuk'])->name('masuk');
    Route::post('/masuk', [AuthPelangganController::class, 'prosesMasuk'])->middleware('throttle:login')->name('masuk.proses');
    Route::post('/masuk/2fa', [AuthPelangganController::class, 'verifikasiOtp2fa'])->middleware('throttle:otp')->name('masuk.2fa');
    Route::get('/daftar', [AuthPelangganController::class, 'tampilDaftar'])->name('daftar');
    Route::post('/daftar', [AuthPelangganController::class, 'prosesDaftar'])->name('daftar.proses');
    Route::get('/lupa-sandi', [AuthPelangganController::class, 'tampilLupaSandi'])->name('lupa-sandi');
    Route::post('/lupa-sandi', [AuthPelangganController::class, 'kirimTautanReset'])->name('lupa-sandi.kirim');
    Route::get('/auth/{provider}', [SosialAuthController::class, 'redirect'])
        ->whereIn('provider', ['google', 'apple'])
        ->name('auth.sosial.redirect');
    Route::match(['get', 'post'], '/auth/{provider}/callback', [SosialAuthController::class, 'callback'])
        ->whereIn('provider', ['google', 'apple'])
        ->name('auth.sosial.callback');
    Route::post('/auth/{provider}/simulasi', [SosialAuthController::class, 'simulasiCallback'])
        ->whereIn('provider', ['google', 'apple'])
        ->name('auth.sosial.simulasi');
});

Route::post('/keluar', [AuthPelangganController::class, 'keluar'])->middleware('auth')->name('keluar');

// Area Terproteksi Akun Member
Route::middleware('auth')->prefix('akun')->name('akun.')->group(function (): void {
    Route::get('/', [AkunMemberController::class, 'profil'])->name('profil');
    Route::put('/profil', [AkunMemberController::class, 'perbaruiProfil'])->name('profil.perbarui');
    Route::get('/riwayat-pesanan', [AkunMemberController::class, 'riwayatPesanan'])->name('riwayat');
    Route::post('/riwayat-pesanan/{pesanan}/ulasan', [AkunMemberController::class, 'simpanUlasan'])->name('riwayat.ulasan');
    Route::post('/riwayat-pesanan/{pesanan}/retur', [AkunMemberController::class, 'ajukanRetur'])->name('retur.ajukan');
    Route::get('/voucher', [AkunMemberController::class, 'voucherDanPoin'])->name('voucher');
    Route::post('/voucher/klaim-kode', [AkunMemberController::class, 'klaimKodeVoucher'])->name('voucher.klaim-kode');
    Route::post('/voucher/{voucher}/tukar-poin', [AkunMemberController::class, 'tukarPoin'])->name('voucher.tukar');
    Route::get('/alamat', [AkunMemberController::class, 'alamat'])->name('alamat');
    Route::post('/alamat', [AkunMemberController::class, 'simpanAlamat'])->name('alamat.simpan');
    Route::put('/alamat/{alamat}', [AkunMemberController::class, 'perbaruiAlamat'])->name('alamat.perbarui');
    Route::patch('/alamat/{alamat}/utama', [AkunMemberController::class, 'jadikanAlamatUtama'])->name('alamat.utama');
    Route::delete('/alamat/{alamat}', [AkunMemberController::class, 'hapusAlamat'])->name('alamat.hapus');
    Route::get('/metode-pembayaran', [AkunMemberController::class, 'metodePembayaran'])->name('pembayaran');
    Route::post('/metode-pembayaran', [AkunMemberController::class, 'simpanMetodePembayaranToken'])->name('pembayaran.simpan');
    Route::put('/metode-pembayaran/{metode}', [AkunMemberController::class, 'perbaruiMetodePembayaran'])->name('pembayaran.perbarui');
    Route::post('/metode-pembayaran/batas-harian', [AkunMemberController::class, 'aturBatasHarianEwallet'])->name('pembayaran.batas');
    Route::patch('/metode-pembayaran/{metode}/utama', [AkunMemberController::class, 'jadikanPembayaranUtama'])->name('pembayaran.utama');
    Route::delete('/metode-pembayaran/{metode}', [AkunMemberController::class, 'hapusMetodePembayaran'])->name('pembayaran.hapus');
    Route::get('/keamanan', [AkunMemberController::class, 'keamanan'])->name('keamanan');
    Route::put('/keamanan/sandi', [AkunMemberController::class, 'ubahKataSandi'])->name('keamanan.sandi');
    Route::post('/keamanan/2fa', [AkunMemberController::class, 'toggleTwoFactor'])->name('keamanan.2fa');
    Route::post('/keamanan/telepon', [AkunMemberController::class, 'perbaruiTeleponKeamanan'])->name('keamanan.telepon');
    Route::post('/keamanan/kirim-reset', [AkunMemberController::class, 'kirimResetDariKeamanan'])->name('keamanan.kirim-reset');
    Route::post('/keamanan/sesi/{sessionId}/cabut', [AkunMemberController::class, 'cabutSesi'])->name('keamanan.cabut-sesi');
    Route::post('/keamanan/keluar-sesi-lain', [AkunMemberController::class, 'keluarSemuaSesiLain'])->name('keamanan.keluar-sesi-lain');
    Route::post('/keamanan/deaktivasi', [AkunMemberController::class, 'deaktivasiAkun'])->name('keamanan.deaktivasi');
    Route::get('/notifikasi', [AkunMemberController::class, 'notifikasi'])->name('notifikasi');
    Route::post('/notifikasi/{notifikasi}/baca', [AkunMemberController::class, 'tandaiNotifikasiDibaca'])->name('notifikasi.baca');
    Route::post('/notifikasi/baca-semua', [AkunMemberController::class, 'tandaiSemuaDibaca'])->name('notifikasi.baca-semua');
});
