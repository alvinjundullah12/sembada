<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminManajemenController;
use App\Http\Controllers\Admin\AdminOperasionalController;
use App\Http\Controllers\Admin\OwnerEksekutifController;
use App\Http\Controllers\Admin\PosKasirController;
use Illuminate\Support\Facades\Route;

// POS Kasir (Hanya Kasir & Admin; Owner dikunci dari Terminal POS)
Route::middleware(['auth', 'peran:kasir,admin'])->prefix('admin/pos')->name('admin.pos.')->group(function (): void {
    Route::get('/', [PosKasirController::class, 'kasir'])->name('kasir');
    Route::get('/terminal', [PosKasirController::class, 'kasir']);
    Route::get('/pesanan', [PosKasirController::class, 'pesanan'])->name('pesanan');
    Route::get('/dashboard', [PosKasirController::class, 'dashboard'])->name('dashboard');
    Route::get('/shift', [PosKasirController::class, 'shift'])->name('shift');
    Route::get('/notif-pesanan-online', [PosKasirController::class, 'notifPesananOnline'])->name('notif-online');
    Route::post('/transaksi', [PosKasirController::class, 'simpanPesanan'])->name('transaksi.simpan');
    Route::post('/member/cari', [PosKasirController::class, 'cariMember'])->name('member.cari');
    Route::post('/member/tambah', [PosKasirController::class, 'tambahMember'])->name('member.tambah');
    Route::post('/pesanan/{pesanan}/status', [PosKasirController::class, 'updateStatusPesanan'])->name('pesanan.status');
    Route::post('/shift/mutasi', [PosKasirController::class, 'tambahMutasi'])->name('shift.mutasi');
    Route::post('/shift/{shift}/tutup', [PosKasirController::class, 'tutupShift'])->name('shift.tutup');
    Route::get('/shift/buka', [PosKasirController::class, 'formBukaShift'])->name('shift.buka.form');
    Route::post('/shift/buka', [PosKasirController::class, 'bukaShiftBaru'])->name('shift.buka');
    Route::get('/reservasi', [PosKasirController::class, 'reservasi'])->name('reservasi');
    Route::post('/reservasi/{reservasi}/status', [PosKasirController::class, 'perbaruiStatusReservasi'])->name('reservasi.status');
});

// Modul Operasional (Kasir & Admin akses penuh; Owner hanya lihat saja / read-only)
Route::middleware(['auth', 'peran:kasir,admin,owner', 'owner.readonly'])->prefix('admin')->name('admin.')->group(function (): void {

    Route::get('/', [AdminOperasionalController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AdminOperasionalController::class, 'dashboard']);
    Route::get('/pesanan', [AdminOperasionalController::class, 'pesanan'])->name('pesanan');
    Route::get('/pesanan/{kode}/struk-pdf', [AdminOperasionalController::class, 'strukPdf'])->name('pesanan.struk-pdf');
    Route::get('/pengiriman', [AdminOperasionalController::class, 'pengiriman'])->name('pengiriman');
    Route::post('/pengiriman/{pengiriman}/kurir', [AdminOperasionalController::class, 'tugaskanKurir'])->name('pengiriman.kurir');
    Route::post('/pengiriman/{pengiriman}/tiba', [AdminOperasionalController::class, 'tandaiTiba'])->name('pengiriman.tiba');
    Route::post('/pengiriman/tarif-ongkir', [AdminOperasionalController::class, 'simpanTarifOngkir'])->name('pengiriman.tarif');
    Route::post('/pengiriman/zona/{zona}', [AdminOperasionalController::class, 'perbaruiZona'])->name('pengiriman.zona');
    Route::get('/reservasi', [AdminOperasionalController::class, 'reservasi'])->name('reservasi');
    Route::post('/reservasi/{reservasi}/status', [AdminOperasionalController::class, 'perbaruiStatusReservasi'])->name('reservasi.status');
    Route::get('/pengembalian', [AdminOperasionalController::class, 'pengembalian'])->name('pengembalian');
    Route::post('/pengembalian/{retur}/proses', [AdminOperasionalController::class, 'prosesRetur'])->name('pengembalian.proses');
    Route::get('/pembayaran', [AdminOperasionalController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran/{pembayaran}/verifikasi-manual', [AdminOperasionalController::class, 'verifikasiPembayaranManual'])->name('pembayaran.verifikasi');
    Route::get('/bantuan', [AdminManajemenController::class, 'bantuan'])->name('bantuan');
    Route::post('/bantuan/{tiket}/balas', [AdminManajemenController::class, 'balasTiketBantuan'])->name('bantuan.balas');
});

// Modul Eksklusif Administrator & Owner (Admin akses penuh; Owner hanya lihat saja / read-only; Kasir 403)
Route::middleware(['auth', 'peran:admin,owner', 'owner.readonly'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/produk', [AdminOperasionalController::class, 'produk'])->name('produk');
    Route::post('/produk', [AdminOperasionalController::class, 'simpanProduk'])->name('produk.simpan');
    Route::put('/produk/{produk}/harga', [AdminOperasionalController::class, 'perbaruiHargaProduk'])->name('produk.harga');
    Route::post('/produk/{produk}/resep', [AdminOperasionalController::class, 'simpanResepProduk'])->name('produk.resep');
    Route::put('/produk/{produk}/resep-batch', [AdminOperasionalController::class, 'simpanBatchResepProduk'])->name('produk.resep-batch');
    Route::get('/produk/ekspor-csv', [AdminOperasionalController::class, 'eksporProdukCsv'])->name('produk.ekspor');

    Route::get('/kategori', [AdminOperasionalController::class, 'kategori'])->name('kategori');
    Route::post('/kategori', [AdminOperasionalController::class, 'simpanKategori'])->name('kategori.simpan');
    Route::put('/kategori/{kategori}', [AdminOperasionalController::class, 'perbaruiKategori'])->name('kategori.perbarui');

    Route::get('/stok', [AdminOperasionalController::class, 'stok'])->name('stok');
    Route::post('/stok/masuk', [AdminOperasionalController::class, 'catatStokMasuk'])->name('stok.masuk');
    Route::post('/stok/opname', [AdminOperasionalController::class, 'prosesOpname'])->name('stok.opname');
    Route::post('/stok/waste', [AdminOperasionalController::class, 'catatWaste'])->name('stok.waste');
    Route::post('/stok/po', [AdminOperasionalController::class, 'buatPurchaseOrder'])->name('stok.po');
    Route::post('/stok/po/{po}/terima', [AdminOperasionalController::class, 'terimaPurchaseOrder'])->name('stok.po.terima');

    Route::get('/keuangan', [AdminManajemenController::class, 'keuangan'])->name('keuangan');
    Route::post('/keuangan/catatan', [AdminManajemenController::class, 'simpanCatatanKeuangan'])->name('keuangan.catatan');
    Route::patch('/keuangan/piutang/{piutang}/lunas', [AdminManajemenController::class, 'lunaskanPiutangB2b'])->name('keuangan.piutang-lunas');

    Route::get('/penjualan', [AdminManajemenController::class, 'penjualan'])->name('penjualan');
    Route::post('/penjualan/{pesanan}/void', [AdminManajemenController::class, 'voidPesanan'])->name('penjualan.void');
    Route::get('/analitik', [AdminManajemenController::class, 'analitik'])->name('analitik');

    Route::get('/pelanggan', [AdminManajemenController::class, 'pelanggan'])->name('pelanggan');
    Route::post('/pelanggan/gabung-duplikat', [AdminManajemenController::class, 'gabungAkunDuplikat'])->name('pelanggan.gabung');
    Route::put('/pelanggan/{user}/member', [AdminManajemenController::class, 'perbaruiMember'])->name('pelanggan.member');

    Route::get('/crm', [AdminManajemenController::class, 'crm'])->name('crm');
    Route::post('/crm/kampanye', [AdminManajemenController::class, 'buatKampanye'])->name('crm.kampanye');
    Route::post('/crm/voucher', [AdminManajemenController::class, 'simpanVoucherBaru'])->name('crm.voucher');
    Route::delete('/crm/voucher/{voucher}', [AdminManajemenController::class, 'hapusVoucher'])->name('crm.voucher.hapus');

    Route::get('/pengaturan', [AdminManajemenController::class, 'pengaturan'])->name('pengaturan');
    Route::put('/pengaturan', [AdminManajemenController::class, 'simpanPengaturan'])->name('pengaturan.simpan');
    Route::put('/pengaturan/pembayaran', [AdminManajemenController::class, 'simpanPengaturanPembayaran'])->name('pengaturan.pembayaran');
    Route::put('/pengaturan/pengguna/{user}/peran', [AdminManajemenController::class, 'ubahPeranPengguna'])->name('pengaturan.peran');
});

// Modul Khusus Eksekutif Owner & Founder (Helicopter View, BCG Matrix, Valuasi Aset & Audit Trail)
Route::middleware(['auth', 'peran:owner'])->prefix('admin/eksekutif-owner')->name('admin.owner.')->group(function (): void {
    Route::get('/', [OwnerEksekutifController::class, 'dashboard'])->name('dashboard');
    Route::get('/menu-engineering', [OwnerEksekutifController::class, 'menuEngineering'])->name('menu-engineering');
    Route::get('/valuasi-aset', [OwnerEksekutifController::class, 'valuasiAset'])->name('valuasi-aset');
    Route::get('/audit', [OwnerEksekutifController::class, 'auditTim'])->name('audit');
    Route::get('/export', [OwnerEksekutifController::class, 'exportLaporan'])->name('export');
    Route::post('/approval/{pengajuan}/putuskan', [OwnerEksekutifController::class, 'putuskanApproval'])->name('approval.putuskan');
    Route::post('/staf', [OwnerEksekutifController::class, 'tambahStaf'])->name('staf.tambah');
    Route::put('/staf/{user}/peran', [OwnerEksekutifController::class, 'ubahPeranStaf'])->name('staf.peran');
    Route::put('/staf/{user}/status', [OwnerEksekutifController::class, 'ubahStatusStaf'])->name('staf.status');
    Route::post('/staf/{user}/reset-password', [OwnerEksekutifController::class, 'resetPasswordStaf'])->name('staf.reset-password');
});
