<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counter_kode', function (Blueprint $table): void {
            $table->string('prefix', 16);
            $table->string('tanggal', 8);
            $table->unsignedInteger('nomor_terakhir')->default(0);
            $table->primary(['prefix', 'tanggal']);
        });

        Schema::create('pengaturan', function (Blueprint $table): void {
            $table->string('kunci', 100)->primary();
            $table->text('nilai')->nullable();
            $table->string('grup', 50)->default('umum');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('telepon', 30)->nullable()->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('peran', 20)->default('pelanggan')->index();
            $table->string('google_id')->nullable()->index();
            $table->string('apple_id')->nullable()->index();
            $table->boolean('two_factor_aktif')->default(false);
            $table->string('two_factor_secret')->nullable();
            $table->boolean('aktif')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignUlid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('cache', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('failed_jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        Schema::create('member', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('kode_member', 32)->unique();
            $table->string('tier', 20)->default('bronze')->index();
            $table->bigInteger('poin_aktif')->default(0);
            $table->bigInteger('poin_tertahan')->default(0);
            $table->bigInteger('poin_12_bulan')->default(0);
            $table->bigInteger('total_belanja_rupiah')->default(0);
            $table->unsignedInteger('frekuensi_transaksi')->default(0);
            $table->date('tanggal_lahir')->nullable();
            $table->json('preferensi_notifikasi')->nullable();
            $table->timestamp('terakhir_transaksi_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('alamat', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('label', 50);
            $table->string('nama_penerima', 120);
            $table->string('telepon_penerima', 30);
            $table->text('alamat_lengkap');
            $table->string('kecamatan', 100)->nullable();
            $table->string('kota', 100)->default('Sleman');
            $table->string('kode_pos', 10)->nullable();
            $table->string('patokan')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('estimasi_jarak_km', 5, 2)->default(2.50);
            $table->boolean('utama')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('metode_bayar', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('jenis', 40);
            $table->string('provider', 50);
            $table->string('token_gateway', 191);
            $table->string('masked_number', 30);
            $table->string('nama_pemegang', 120)->nullable();
            $table->string('bulan_kedaluwarsa', 2)->nullable();
            $table->string('tahun_kedaluwarsa', 4)->nullable();
            $table->boolean('utama')->default(false);
            $table->timestamps();
        });

        Schema::create('voucher', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('kode', 40)->unique();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->string('tipe_potongan', 20);
            $table->bigInteger('nilai_potongan');
            $table->bigInteger('maks_potongan')->nullable();
            $table->bigInteger('min_belanja')->default(0);
            $table->string('khusus_tier', 20)->nullable();
            $table->unsignedInteger('kuota_total')->default(100);
            $table->unsignedInteger('kuota_terpakai')->default(0);
            $table->unsignedInteger('batas_per_user')->default(1);
            $table->unsignedInteger('harga_tukar_poin')->default(0);
            $table->timestamp('berlaku_mulai')->nullable();
            $table->timestamp('berlaku_sampai')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('voucher_member', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUlid('voucher_id')->constrained('voucher')->cascadeOnDelete();
            $table->string('status', 20)->default('tersedia');
            $table->ulid('pesanan_id')->nullable();
            $table->timestamp('diklaim_pada')->useCurrent();
            $table->timestamp('dipakai_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nama', 100);
            $table->string('slug', 120)->unique();
            $table->text('deskripsi')->nullable();
            $table->string('ikon', 60)->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('produk', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('kategori_id')->constrained('kategori');
            $table->string('sku', 40)->unique();
            $table->string('nama', 150);
            $table->string('slug', 170)->unique();
            $table->text('deskripsi')->nullable();
            $table->bigInteger('harga_dasar');
            $table->bigInteger('hpp')->default(0);
            $table->string('gambar_utama')->nullable();
            $table->json('galeri')->nullable();
            $table->string('origin', 100)->nullable();
            $table->string('tingkat_sangrai', 50)->nullable();
            $table->json('catatan_rasa')->nullable();
            $table->boolean('bisa_gilingan')->default(false);
            $table->boolean('bisa_kustom_minuman')->default(true);
            $table->boolean('tersedia')->default(true);
            $table->boolean('unggulan')->default(false);
            $table->decimal('rating_rata', 3, 2)->default(4.80);
            $table->unsignedInteger('jumlah_ulasan')->default(12);
            $table->unsignedInteger('total_terjual')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kategori_id', 'tersedia']);
        });

        Schema::create('varian_produk', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('nama', 80);
            $table->string('tipe', 40)->default('ukuran');
            $table->bigInteger('selisih_harga')->default(0);
            $table->boolean('default_dipilih')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('modifier', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('grup', 50);
            $table->string('nama', 80);
            $table->bigInteger('tambahan_harga')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('bahan_baku', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('sku', 40)->unique();
            $table->string('nama', 150);
            $table->string('satuan', 20);
            $table->decimal('stok_saat_ini', 12, 2)->default(0);
            $table->decimal('stok_minimum', 12, 2)->default(100);
            $table->bigInteger('harga_beli_per_satuan')->default(0);
            $table->timestamps();
        });

        Schema::create('resep', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignUlid('bahan_baku_id')->constrained('bahan_baku')->cascadeOnDelete();
            $table->decimal('takaran', 10, 2);
            $table->timestamps();
            $table->unique(['produk_id', 'bahan_baku_id']);
        });

        Schema::create('supplier', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('kode', 30)->unique();
            $table->string('nama', 150);
            $table->string('kontak_person', 100)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email', 120)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_order', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nomor_po', 40)->unique();
            $table->foreignUlid('supplier_id')->constrained('supplier');
            $table->foreignUlid('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('dipesan');
            $table->bigInteger('total_biaya')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamp('diterima_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('item_po', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('purchase_order_id')->constrained('purchase_order')->cascadeOnDelete();
            $table->foreignUlid('bahan_baku_id')->constrained('bahan_baku');
            $table->decimal('jumlah_pesan', 12, 2);
            $table->decimal('jumlah_diterima', 12, 2)->default(0);
            $table->bigInteger('harga_satuan');
            $table->bigInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('outlet', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 150);
            $table->text('alamat');
            $table->string('telepon', 30);
            $table->string('jam_buka', 10)->default('13:00');
            $table->string('jam_tutup', 10)->default('23:00');
            $table->boolean('utama')->default(true);
            $table->timestamps();
        });

        Schema::create('meja', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('outlet_id')->constrained('outlet')->cascadeOnDelete();
            $table->string('nomor_meja', 20)->unique();
            $table->string('area', 50)->default('Indoor Utama');
            $table->unsignedTinyInteger('kapasitas')->default(4);
            $table->string('token_qr', 64)->unique();
            $table->string('status', 20)->default('tersedia');
            $table->timestamps();
        });

        Schema::create('zona_pengiriman', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nama_zona', 100);
            $table->decimal('jarak_min_km', 5, 2)->default(0);
            $table->decimal('jarak_maks_km', 5, 2);
            $table->bigInteger('tarif_ongkir');
            $table->unsignedInteger('estimasi_menit')->default(30);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('keranjang', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('session_id', 100)->nullable()->index();
            $table->string('jenis_layanan', 20)->default('dine_in');
            $table->foreignUlid('meja_id')->nullable()->constrained('meja')->nullOnDelete();
            $table->foreignUlid('alamat_id')->nullable()->constrained('alamat')->nullOnDelete();
            $table->foreignUlid('voucher_id')->nullable()->constrained('voucher')->nullOnDelete();
            $table->text('catatan_pesanan')->nullable();
            $table->timestamps();
        });

        Schema::create('item_keranjang', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('keranjang_id')->constrained('keranjang')->cascadeOnDelete();
            $table->foreignUlid('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignUlid('varian_produk_id')->nullable()->constrained('varian_produk')->nullOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->bigInteger('harga_satuan');
            $table->json('opsi_kustom')->nullable();
            $table->string('catatan_item', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('pesanan', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('kode', 32)->unique();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUlid('outlet_id')->nullable()->constrained('outlet')->nullOnDelete();
            $table->foreignUlid('meja_id')->nullable()->constrained('meja')->nullOnDelete();
            $table->foreignUlid('alamat_id')->nullable()->constrained('alamat')->nullOnDelete();
            $table->foreignUlid('voucher_id')->nullable()->constrained('voucher')->nullOnDelete();
            $table->foreignUlid('kasir_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pemesan', 120);
            $table->string('telepon_pemesan', 30);
            $table->string('email_pemesan', 120)->nullable();
            $table->string('jenis_layanan', 20);
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->string('metode_bayar', 30);
            $table->bigInteger('subtotal');
            $table->bigInteger('diskon')->default(0);
            $table->bigInteger('pajak');
            $table->bigInteger('biaya_layanan')->default(0);
            $table->bigInteger('biaya_pengiriman')->default(0);
            $table->bigInteger('total_akhir');
            $table->bigInteger('poin_didapat')->default(0);
            $table->string('waktu_ambil', 60)->nullable();
            $table->text('alamat_pengiriman_snapshot')->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('stok_sudah_dipotong')->default(false);
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('batas_bayar_pada')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamp('siap_pada')->nullable();
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'dibuat_pada']);
            $table->index(['user_id', 'dibuat_pada']);
            $table->index(['jenis_layanan', 'status']);
        });

        Schema::create('item_pesanan', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignUlid('produk_id')->constrained('produk');
            $table->string('nama_produk_snapshot', 150);
            $table->string('sku_snapshot', 40);
            $table->string('nama_varian_snapshot', 80)->nullable();
            $table->json('modifier_snapshot')->nullable();
            $table->unsignedInteger('qty');
            $table->bigInteger('harga_satuan');
            $table->bigInteger('subtotal');
            $table->string('catatan_item', 255)->nullable();
            $table->timestamps();

            $table->index(['pesanan_id', 'produk_id']);
        });

        Schema::create('riwayat_status', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->string('status_lama', 30)->nullable();
            $table->string('status_baru', 30);
            $table->foreignUlid('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('waktu')->useCurrent();
        });

        Schema::create('pembayaran', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->string('referensi_eksternal', 100)->unique();
            $table->string('provider', 40)->default('fake');
            $table->string('metode', 30);
            $table->string('status', 30)->default('pending');
            $table->bigInteger('nominal');
            $table->string('nomor_va', 60)->nullable();
            $table->text('qr_string')->nullable();
            $table->string('bukti_bayar_path')->nullable();
            $table->foreignUlid('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan_verifikasi')->nullable();
            $table->boolean('perlu_refund_otomatis')->default(false);
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();

            $table->index(['pesanan_id', 'status']);
        });

        Schema::create('webhook_log', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('provider', 40);
            $table->string('event_key', 150)->unique();
            $table->string('referensi_eksternal', 100)->index();
            $table->json('payload');
            $table->string('status_proses', 30)->default('diproses');
            $table->timestamp('diterima_pada')->useCurrent();
        });

        Schema::create('pengiriman', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('pesanan_id')->unique()->constrained('pesanan')->cascadeOnDelete();
            $table->string('nama_kurir', 100)->nullable();
            $table->string('telepon_kurir', 30)->nullable();
            $table->string('nomor_resi', 60)->nullable();
            $table->string('status', 30)->default('menunggu_kurir');
            $table->decimal('jarak_km', 5, 2)->default(2.0);
            $table->bigInteger('biaya');
            $table->unsignedInteger('estimasi_menit')->default(30);
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamp('tiba_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('mutasi_stok', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('bahan_baku_id')->constrained('bahan_baku')->cascadeOnDelete();
            $table->string('jenis', 30);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('stok_sebelum', 12, 2);
            $table->decimal('stok_sesudah', 12, 2);
            $table->string('referensi_tipe', 40)->nullable();
            $table->string('referensi_id', 64)->nullable();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamp('waktu')->useCurrent();

            $table->index(['bahan_baku_id', 'waktu']);
        });

        Schema::create('buku_poin', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('member_id')->constrained('member')->cascadeOnDelete();
            $table->foreignUlid('pesanan_id')->nullable()->constrained('pesanan')->nullOnDelete();
            $table->string('jenis', 30);
            $table->bigInteger('jumlah');
            $table->bigInteger('saldo_akhir');
            $table->string('keterangan', 191);
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->timestamp('waktu')->useCurrent();

            $table->index(['member_id', 'waktu']);
        });

        Schema::create('tiket_retur', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nomor_rma', 32)->unique();
            $table->foreignUlid('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('alasan', 150);
            $table->text('deskripsi_kendala');
            $table->string('foto_bukti_path')->nullable();
            $table->string('opsi_penyelesaian', 30)->default('pengembalian_dana');
            $table->string('status', 30)->default('menunggu_tinjauan');
            $table->bigInteger('nominal_refund')->default(0);
            $table->foreignUlid('ditinjau_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('ditinjau_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('kampanye', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('judul', 150);
            $table->string('segmen_tier', 30)->default('semua');
            $table->string('saluran', 30)->default('email_dan_in_app');
            $table->text('isi_pesan');
            $table->foreignUlid('voucher_id')->nullable()->constrained('voucher')->nullOnDelete();
            $table->string('status', 30)->default('draf');
            $table->unsignedInteger('total_penerima')->default(0);
            $table->timestamp('dijadwalkan_pada')->nullable();
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('penerima_kampanye', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('kampanye_id')->constrained('kampanye')->cascadeOnDelete();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status_kirim', 30)->default('terkirim');
            $table->timestamp('dibuka_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('reservasi', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('kode_reservasi', 32)->unique();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUlid('meja_id')->nullable()->constrained('meja')->nullOnDelete();
            $table->string('nama_tamu', 120);
            $table->string('telepon_tamu', 30);
            $table->string('email_tamu', 120)->nullable();
            $table->date('tanggal');
            $table->string('jam_wib', 10);
            $table->unsignedTinyInteger('jumlah_orang');
            $table->string('area_pilihan', 50)->default('Indoor Utama');
            $table->text('catatan')->nullable();
            $table->string('status', 30)->default('terkonfirmasi');
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kategori', 40)->default('pesanan');
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('tautan')->nullable();
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('tiket_bantuan', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nomor_tiket', 32)->unique();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pengirim', 120);
            $table->string('email_pengirim', 120);
            $table->string('kategori', 60);
            $table->string('subjek', 150);
            $table->text('pesan');
            $table->string('status', 30)->default('terbuka');
            $table->text('balasan_admin')->nullable();
            $table->timestamps();
        });

        Schema::create('ulasan', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignUlid('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->timestamps();
        });

        Schema::create('otp', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_hash');
            $table->string('tujuan', 40)->default('login_2fa');
            $table->timestamp('kedaluwarsa_pada');
            $table->timestamp('digunakan_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('piutang_b2b', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('nomor_invoice', 40)->unique();
            $table->string('nama_mitra', 150);
            $table->string('kontak_mitra', 100);
            $table->bigInteger('nominal');
            $table->date('jatuh_tempo');
            $table->string('status', 30)->default('belum_lunas');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('catatan_keuangan', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('jenis', 20);
            $table->string('kategori', 80);
            $table->bigInteger('nominal');
            $table->date('tanggal');
            $table->text('keterangan');
            $table->foreignUlid('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_log', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 100);
            $table->string('objek_tipe', 80);
            $table->string('objek_id', 64)->nullable();
            $table->json('nilai_sebelum')->nullable();
            $table->json('nilai_sesudah')->nullable();
            $table->text('alasan')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('waktu')->useCurrent();

            $table->index(['objek_tipe', 'objek_id']);
            $table->index(['user_id', 'waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('catatan_keuangan');
        Schema::dropIfExists('piutang_b2b');
        Schema::dropIfExists('otp');
        Schema::dropIfExists('ulasan');
        Schema::dropIfExists('tiket_bantuan');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('penerima_kampanye');
        Schema::dropIfExists('kampanye');
        Schema::dropIfExists('tiket_retur');
        Schema::dropIfExists('buku_poin');
        Schema::dropIfExists('mutasi_stok');
        Schema::dropIfExists('pengiriman');
        Schema::dropIfExists('webhook_log');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('item_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('item_keranjang');
        Schema::dropIfExists('keranjang');
        Schema::dropIfExists('zona_pengiriman');
        Schema::dropIfExists('meja');
        Schema::dropIfExists('outlet');
        Schema::dropIfExists('item_po');
        Schema::dropIfExists('purchase_order');
        Schema::dropIfExists('supplier');
        Schema::dropIfExists('resep');
        Schema::dropIfExists('bahan_baku');
        Schema::dropIfExists('modifier');
        Schema::dropIfExists('varian_produk');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('voucher_member');
        Schema::dropIfExists('voucher');
        Schema::dropIfExists('metode_bayar');
        Schema::dropIfExists('alamat');
        Schema::dropIfExists('member');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('counter_kode');
    }
};
