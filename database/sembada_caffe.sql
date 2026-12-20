-- ============================================================================
-- DATABASE LENGKAP MYSQL 8.0 / MARIADB (XAMPP)
-- Proyek : Sembada Caffe & Eatery (PWA Pelanggan + ERP Admin/Kasir)
-- Charset: utf8mb4 / utf8mb4_unicode_ci
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `sembada_caffe`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `sembada_caffe`;

-- ----------------------------------------------------------------------------
-- 0. Tabel migrations (Laravel)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_sembada_schema_table', 1);

-- ----------------------------------------------------------------------------
-- 1. Tabel counter_kode
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `counter_kode`;
CREATE TABLE `counter_kode` (
  `prefix` varchar(16) NOT NULL,
  `tanggal` varchar(8) NOT NULL,
  `nomor_terakhir` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`prefix`, `tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel pengaturan
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pengaturan`;
CREATE TABLE `pengaturan` (
  `kunci` varchar(100) NOT NULL,
  `nilai` text DEFAULT NULL,
  `grup` varchar(50) NOT NULL DEFAULT 'umum',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel users
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` char(26) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telepon` varchar(30) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `peran` varchar(20) NOT NULL DEFAULT 'pelanggan',
  `google_id` varchar(255) DEFAULT NULL,
  `apple_id` varchar(255) DEFAULT NULL,
  `two_factor_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_secret` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_telepon_index` (`telepon`),
  KEY `users_peran_index` (`peran`),
  KEY `users_google_id_index` (`google_id`),
  KEY `users_apple_id_index` (`apple_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel password_reset_tokens
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel sessions
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` char(26) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel cache & cache_locks
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel jobs & failed_jobs
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel member
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `member`;
CREATE TABLE `member` (
  `id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `kode_member` varchar(32) NOT NULL,
  `tier` varchar(20) NOT NULL DEFAULT 'bronze',
  `poin_aktif` bigint NOT NULL DEFAULT 0,
  `poin_tertahan` bigint NOT NULL DEFAULT 0,
  `poin_12_bulan` bigint NOT NULL DEFAULT 0,
  `total_belanja_rupiah` bigint NOT NULL DEFAULT 0,
  `frekuensi_transaksi` int unsigned NOT NULL DEFAULT 0,
  `tanggal_lahir` date DEFAULT NULL,
  `preferensi_notifikasi` json DEFAULT NULL,
  `terakhir_transaksi_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_user_id_unique` (`user_id`),
  UNIQUE KEY `member_kode_member_unique` (`kode_member`),
  KEY `member_tier_index` (`tier`),
  CONSTRAINT `member_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Tabel alamat
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `alamat`;
CREATE TABLE `alamat` (
  `id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `label` varchar(50) NOT NULL,
  `nama_penerima` varchar(120) NOT NULL,
  `telepon_penerima` varchar(30) NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kota` varchar(100) NOT NULL DEFAULT 'Sleman',
  `kode_pos` varchar(10) DEFAULT NULL,
  `patokan` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `estimasi_jarak_km` decimal(5,2) NOT NULL DEFAULT 2.50,
  `utama` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `alamat_user_id_foreign` (`user_id`),
  CONSTRAINT `alamat_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. Tabel metode_bayar (Tokenized Tanpa PAN/CVV)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `metode_bayar`;
CREATE TABLE `metode_bayar` (
  `id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `jenis` varchar(40) NOT NULL,
  `provider` varchar(50) NOT NULL,
  `token_gateway` varchar(191) NOT NULL,
  `masked_number` varchar(30) NOT NULL,
  `nama_pemegang` varchar(120) DEFAULT NULL,
  `bulan_kedaluwarsa` varchar(2) DEFAULT NULL,
  `tahun_kedaluwarsa` varchar(4) DEFAULT NULL,
  `utama` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `metode_bayar_user_id_foreign` (`user_id`),
  CONSTRAINT `metode_bayar_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. Tabel voucher & voucher_member
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `voucher`;
CREATE TABLE `voucher` (
  `id` char(26) NOT NULL,
  `kode` varchar(40) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tipe_potongan` varchar(20) NOT NULL,
  `nilai_potongan` bigint NOT NULL,
  `maks_potongan` bigint DEFAULT NULL,
  `min_belanja` bigint NOT NULL DEFAULT 0,
  `khusus_tier` varchar(20) DEFAULT NULL,
  `kuota_total` int unsigned NOT NULL DEFAULT 100,
  `kuota_terpakai` int unsigned NOT NULL DEFAULT 0,
  `batas_per_user` int unsigned NOT NULL DEFAULT 1,
  `harga_tukar_poin` int unsigned NOT NULL DEFAULT 0,
  `berlaku_mulai` timestamp NULL DEFAULT NULL,
  `berlaku_sampai` timestamp NULL DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voucher_kode_unique` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `voucher_member`;
CREATE TABLE `voucher_member` (
  `id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `voucher_id` char(26) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'tersedia',
  `pesanan_id` char(26) DEFAULT NULL,
  `diklaim_pada` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `dipakai_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `voucher_member_user_id_foreign` (`user_id`),
  KEY `voucher_member_voucher_id_foreign` (`voucher_id`),
  CONSTRAINT `voucher_member_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_member_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `voucher` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. Tabel kategori, produk, varian_produk, modifier
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id` char(26) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `ikon` varchar(60) DEFAULT NULL,
  `urutan` int unsigned NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id` char(26) NOT NULL,
  `kategori_id` char(26) NOT NULL,
  `sku` varchar(40) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_dasar` bigint NOT NULL,
  `hpp` bigint NOT NULL DEFAULT 0,
  `gambar_utama` varchar(255) DEFAULT NULL,
  `galeri` json DEFAULT NULL,
  `origin` varchar(100) DEFAULT NULL,
  `tingkat_sangrai` varchar(50) DEFAULT NULL,
  `catatan_rasa` json DEFAULT NULL,
  `bisa_gilingan` tinyint(1) NOT NULL DEFAULT 0,
  `bisa_kustom_minuman` tinyint(1) NOT NULL DEFAULT 1,
  `tersedia` tinyint(1) NOT NULL DEFAULT 1,
  `unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `rating_rata` decimal(3,2) NOT NULL DEFAULT 4.80,
  `jumlah_ulasan` int unsigned NOT NULL DEFAULT 12,
  `total_terjual` int unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_sku_unique` (`sku`),
  UNIQUE KEY `produk_slug_unique` (`slug`),
  KEY `produk_kategori_id_tersedia_index` (`kategori_id`, `tersedia`),
  CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `varian_produk`;
CREATE TABLE `varian_produk` (
  `id` char(26) NOT NULL,
  `produk_id` char(26) NOT NULL,
  `nama` varchar(80) NOT NULL,
  `tipe` varchar(40) NOT NULL DEFAULT 'ukuran',
  `selisih_harga` bigint NOT NULL DEFAULT 0,
  `default_dipilih` tinyint(1) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `varian_produk_produk_id_foreign` (`produk_id`),
  CONSTRAINT `varian_produk_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `modifier`;
CREATE TABLE `modifier` (
  `id` char(26) NOT NULL,
  `grup` varchar(50) NOT NULL,
  `nama` varchar(80) NOT NULL,
  `tambahan_harga` bigint NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. Tabel bahan_baku, resep, supplier, purchase_order, item_po
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `bahan_baku`;
CREATE TABLE `bahan_baku` (
  `id` char(26) NOT NULL,
  `sku` varchar(40) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `stok_saat_ini` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok_minimum` decimal(12,2) NOT NULL DEFAULT 100.00,
  `harga_beli_per_satuan` bigint NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bahan_baku_sku_unique` (`sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `resep`;
CREATE TABLE `resep` (
  `id` char(26) NOT NULL,
  `produk_id` char(26) NOT NULL,
  `bahan_baku_id` char(26) NOT NULL,
  `takaran` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resep_produk_id_bahan_baku_id_unique` (`produk_id`, `bahan_baku_id`),
  KEY `resep_bahan_baku_id_foreign` (`bahan_baku_id`),
  CONSTRAINT `resep_bahan_baku_id_foreign` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON DELETE CASCADE,
  CONSTRAINT `resep_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `supplier`;
CREATE TABLE `supplier` (
  `id` char(26) NOT NULL,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kontak_person` varchar(100) DEFAULT NULL,
  `telepon` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `supplier_kode_unique` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `purchase_order`;
CREATE TABLE `purchase_order` (
  `id` char(26) NOT NULL,
  `nomor_po` varchar(40) NOT NULL,
  `supplier_id` char(26) NOT NULL,
  `dibuat_oleh` char(26) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'dipesan',
  `total_biaya` bigint NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL,
  `diterima_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_order_nomor_po_unique` (`nomor_po`),
  KEY `purchase_order_supplier_id_foreign` (`supplier_id`),
  KEY `purchase_order_dibuat_oleh_foreign` (`dibuat_oleh`),
  CONSTRAINT `purchase_order_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_order_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `item_po`;
CREATE TABLE `item_po` (
  `id` char(26) NOT NULL,
  `purchase_order_id` char(26) NOT NULL,
  `bahan_baku_id` char(26) NOT NULL,
  `jumlah_pesan` decimal(12,2) NOT NULL,
  `jumlah_diterima` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_satuan` bigint NOT NULL,
  `subtotal` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `item_po_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `item_po_bahan_baku_id_foreign` (`bahan_baku_id`),
  CONSTRAINT `item_po_bahan_baku_id_foreign` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`),
  CONSTRAINT `item_po_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_order` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. Tabel outlet, meja, zona_pengiriman
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `outlet`;
CREATE TABLE `outlet` (
  `id` char(26) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(30) NOT NULL,
  `jam_buka` varchar(10) NOT NULL DEFAULT '13:00',
  `jam_tutup` varchar(10) NOT NULL DEFAULT '23:00',
  `utama` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `outlet_kode_unique` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `meja`;
CREATE TABLE `meja` (
  `id` char(26) NOT NULL,
  `outlet_id` char(26) NOT NULL,
  `nomor_meja` varchar(20) NOT NULL,
  `area` varchar(50) NOT NULL DEFAULT 'Indoor Utama',
  `kapasitas` tinyint unsigned NOT NULL DEFAULT 4,
  `token_qr` varchar(64) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `meja_nomor_meja_unique` (`nomor_meja`),
  UNIQUE KEY `meja_token_qr_unique` (`token_qr`),
  KEY `meja_outlet_id_foreign` (`outlet_id`),
  CONSTRAINT `meja_outlet_id_foreign` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `zona_pengiriman`;
CREATE TABLE `zona_pengiriman` (
  `id` char(26) NOT NULL,
  `nama_zona` varchar(100) NOT NULL,
  `jarak_min_km` decimal(5,2) NOT NULL DEFAULT 0.00,
  `jarak_maks_km` decimal(5,2) NOT NULL,
  `tarif_ongkir` bigint NOT NULL,
  `estimasi_menit` int unsigned NOT NULL DEFAULT 30,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. Tabel keranjang & item_keranjang
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `keranjang`;
CREATE TABLE `keranjang` (
  `id` char(26) NOT NULL,
  `user_id` char(26) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `jenis_layanan` varchar(20) NOT NULL DEFAULT 'dine_in',
  `meja_id` char(26) DEFAULT NULL,
  `alamat_id` char(26) DEFAULT NULL,
  `voucher_id` char(26) DEFAULT NULL,
  `catatan_pesanan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `keranjang_user_id_foreign` (`user_id`),
  KEY `keranjang_session_id_index` (`session_id`),
  KEY `keranjang_meja_id_foreign` (`meja_id`),
  KEY `keranjang_alamat_id_foreign` (`alamat_id`),
  KEY `keranjang_voucher_id_foreign` (`voucher_id`),
  CONSTRAINT `keranjang_alamat_id_foreign` FOREIGN KEY (`alamat_id`) REFERENCES `alamat` (`id`) ON DELETE SET NULL,
  CONSTRAINT `keranjang_meja_id_foreign` FOREIGN KEY (`meja_id`) REFERENCES `meja` (`id`) ON DELETE SET NULL,
  CONSTRAINT `keranjang_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `keranjang_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `voucher` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `item_keranjang`;
CREATE TABLE `item_keranjang` (
  `id` char(26) NOT NULL,
  `keranjang_id` char(26) NOT NULL,
  `produk_id` char(26) NOT NULL,
  `varian_produk_id` char(26) DEFAULT NULL,
  `qty` int unsigned NOT NULL DEFAULT 1,
  `harga_satuan` bigint NOT NULL,
  `opsi_kustom` json DEFAULT NULL,
  `catatan_item` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `item_keranjang_keranjang_id_foreign` (`keranjang_id`),
  KEY `item_keranjang_produk_id_foreign` (`produk_id`),
  KEY `item_keranjang_varian_produk_id_foreign` (`varian_produk_id`),
  CONSTRAINT `item_keranjang_keranjang_id_foreign` FOREIGN KEY (`keranjang_id`) REFERENCES `keranjang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_keranjang_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_keranjang_varian_produk_id_foreign` FOREIGN KEY (`varian_produk_id`) REFERENCES `varian_produk` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 16. Tabel pesanan, item_pesanan, riwayat_status, pembayaran, webhook_log, pengiriman
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE `pesanan` (
  `id` char(26) NOT NULL,
  `kode` varchar(32) NOT NULL,
  `user_id` char(26) DEFAULT NULL,
  `outlet_id` char(26) DEFAULT NULL,
  `meja_id` char(26) DEFAULT NULL,
  `alamat_id` char(26) DEFAULT NULL,
  `voucher_id` char(26) DEFAULT NULL,
  `kasir_id` char(26) DEFAULT NULL,
  `nama_pemesan` varchar(120) NOT NULL,
  `telepon_pemesan` varchar(30) NOT NULL,
  `email_pemesan` varchar(120) DEFAULT NULL,
  `jenis_layanan` varchar(20) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'menunggu_pembayaran',
  `metode_bayar` varchar(30) NOT NULL,
  `subtotal` bigint NOT NULL,
  `diskon` bigint NOT NULL DEFAULT 0,
  `pajak` bigint NOT NULL,
  `biaya_layanan` bigint NOT NULL DEFAULT 0,
  `biaya_pengiriman` bigint NOT NULL DEFAULT 0,
  `total_akhir` bigint NOT NULL,
  `poin_didapat` bigint NOT NULL DEFAULT 0,
  `waktu_ambil` varchar(60) DEFAULT NULL,
  `alamat_pengiriman_snapshot` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `stok_sudah_dipotong` tinyint(1) NOT NULL DEFAULT 0,
  `dibuat_pada` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `batas_bayar_pada` timestamp NULL DEFAULT NULL,
  `dibayar_pada` timestamp NULL DEFAULT NULL,
  `diproses_pada` timestamp NULL DEFAULT NULL,
  `siap_pada` timestamp NULL DEFAULT NULL,
  `dikirim_pada` timestamp NULL DEFAULT NULL,
  `selesai_pada` timestamp NULL DEFAULT NULL,
  `dibatalkan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_kode_unique` (`kode`),
  KEY `pesanan_status_dibuat_pada_index` (`status`, `dibuat_pada`),
  KEY `pesanan_user_id_dibuat_pada_index` (`user_id`, `dibuat_pada`),
  KEY `pesanan_jenis_layanan_status_index` (`jenis_layanan`, `status`),
  KEY `pesanan_outlet_id_foreign` (`outlet_id`),
  KEY `pesanan_meja_id_foreign` (`meja_id`),
  KEY `pesanan_alamat_id_foreign` (`alamat_id`),
  KEY `pesanan_voucher_id_foreign` (`voucher_id`),
  KEY `pesanan_kasir_id_foreign` (`kasir_id`),
  CONSTRAINT `pesanan_alamat_id_foreign` FOREIGN KEY (`alamat_id`) REFERENCES `alamat` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_kasir_id_foreign` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_meja_id_foreign` FOREIGN KEY (`meja_id`) REFERENCES `meja` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_outlet_id_foreign` FOREIGN KEY (`outlet_id`) REFERENCES `outlet` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pesanan_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `voucher` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `item_pesanan`;
CREATE TABLE `item_pesanan` (
  `id` char(26) NOT NULL,
  `pesanan_id` char(26) NOT NULL,
  `produk_id` char(26) NOT NULL,
  `nama_produk_snapshot` varchar(150) NOT NULL,
  `sku_snapshot` varchar(40) NOT NULL,
  `nama_varian_snapshot` varchar(80) DEFAULT NULL,
  `modifier_snapshot` json DEFAULT NULL,
  `qty` int unsigned NOT NULL,
  `harga_satuan` bigint NOT NULL,
  `subtotal` bigint NOT NULL,
  `catatan_item` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `item_pesanan_pesanan_id_produk_id_index` (`pesanan_id`, `produk_id`),
  KEY `item_pesanan_produk_id_foreign` (`produk_id`),
  CONSTRAINT `item_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `item_pesanan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `riwayat_status`;
CREATE TABLE `riwayat_status` (
  `id` char(26) NOT NULL,
  `pesanan_id` char(26) NOT NULL,
  `status_lama` varchar(30) DEFAULT NULL,
  `status_baru` varchar(30) NOT NULL,
  `diubah_oleh` char(26) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `riwayat_status_pesanan_id_foreign` (`pesanan_id`),
  KEY `riwayat_status_diubah_oleh_foreign` (`diubah_oleh`),
  CONSTRAINT `riwayat_status_diubah_oleh_foreign` FOREIGN KEY (`diubah_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_status_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE `pembayaran` (
  `id` char(26) NOT NULL,
  `pesanan_id` char(26) NOT NULL,
  `referensi_eksternal` varchar(100) NOT NULL,
  `provider` varchar(40) NOT NULL DEFAULT 'fake',
  `metode` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `nominal` bigint NOT NULL,
  `nomor_va` varchar(60) DEFAULT NULL,
  `qr_string` text DEFAULT NULL,
  `bukti_bayar_path` varchar(255) DEFAULT NULL,
  `diverifikasi_oleh` char(26) DEFAULT NULL,
  `catatan_verifikasi` text DEFAULT NULL,
  `perlu_refund_otomatis` tinyint(1) NOT NULL DEFAULT 0,
  `kedaluwarsa_pada` timestamp NULL DEFAULT NULL,
  `dibayar_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_referensi_eksternal_unique` (`referensi_eksternal`),
  KEY `pembayaran_pesanan_id_status_index` (`pesanan_id`, `status`),
  KEY `pembayaran_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  CONSTRAINT `pembayaran_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pembayaran_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `webhook_log`;
CREATE TABLE `webhook_log` (
  `id` char(26) NOT NULL,
  `provider` varchar(40) NOT NULL,
  `event_key` varchar(150) NOT NULL,
  `referensi_eksternal` varchar(100) NOT NULL,
  `payload` json NOT NULL,
  `status_proses` varchar(30) NOT NULL DEFAULT 'diproses',
  `diterima_pada` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `webhook_log_event_key_unique` (`event_key`),
  KEY `webhook_log_referensi_eksternal_index` (`referensi_eksternal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `pengiriman`;
CREATE TABLE `pengiriman` (
  `id` char(26) NOT NULL,
  `pesanan_id` char(26) NOT NULL,
  `nama_kurir` varchar(100) DEFAULT NULL,
  `telepon_kurir` varchar(30) DEFAULT NULL,
  `nomor_resi` varchar(60) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'menunggu_kurir',
  `jarak_km` decimal(5,2) NOT NULL DEFAULT 2.00,
  `biaya` bigint NOT NULL,
  `estimasi_menit` int unsigned NOT NULL DEFAULT 30,
  `dikirim_pada` timestamp NULL DEFAULT NULL,
  `tiba_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengiriman_pesanan_id_unique` (`pesanan_id`),
  CONSTRAINT `pengiriman_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 17. Tabel mutasi_stok, buku_poin, tiket_retur, kampanye, penerima_kampanye
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `mutasi_stok`;
CREATE TABLE `mutasi_stok` (
  `id` char(26) NOT NULL,
  `bahan_baku_id` char(26) NOT NULL,
  `jenis` varchar(30) NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `stok_sebelum` decimal(12,2) NOT NULL,
  `stok_sesudah` decimal(12,2) NOT NULL,
  `referensi_tipe` varchar(40) DEFAULT NULL,
  `referensi_id` varchar(64) DEFAULT NULL,
  `user_id` char(26) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `mutasi_stok_bahan_baku_id_waktu_index` (`bahan_baku_id`, `waktu`),
  KEY `mutasi_stok_user_id_foreign` (`user_id`),
  CONSTRAINT `mutasi_stok_bahan_baku_id_foreign` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mutasi_stok_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `buku_poin`;
CREATE TABLE `buku_poin` (
  `id` char(26) NOT NULL,
  `member_id` char(26) NOT NULL,
  `pesanan_id` char(26) DEFAULT NULL,
  `jenis` varchar(30) NOT NULL,
  `jumlah` bigint NOT NULL,
  `saldo_akhir` bigint NOT NULL,
  `keterangan` varchar(191) NOT NULL,
  `kedaluwarsa_pada` timestamp NULL DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `buku_poin_member_id_waktu_index` (`member_id`, `waktu`),
  KEY `buku_poin_pesanan_id_foreign` (`pesanan_id`),
  CONSTRAINT `buku_poin_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `member` (`id`) ON DELETE CASCADE,
  CONSTRAINT `buku_poin_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `tiket_retur`;
CREATE TABLE `tiket_retur` (
  `id` char(26) NOT NULL,
  `nomor_rma` varchar(32) NOT NULL,
  `pesanan_id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `alasan` varchar(150) NOT NULL,
  `deskripsi_kendala` text NOT NULL,
  `foto_bukti_path` varchar(255) DEFAULT NULL,
  `opsi_penyelesaian` varchar(30) NOT NULL DEFAULT 'pengembalian_dana',
  `status` varchar(30) NOT NULL DEFAULT 'menunggu_tinjauan',
  `nominal_refund` bigint NOT NULL DEFAULT 0,
  `ditinjau_oleh` char(26) DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `ditinjau_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tiket_retur_nomor_rma_unique` (`nomor_rma`),
  KEY `tiket_retur_pesanan_id_foreign` (`pesanan_id`),
  KEY `tiket_retur_user_id_foreign` (`user_id`),
  KEY `tiket_retur_ditinjau_oleh_foreign` (`ditinjau_oleh`),
  CONSTRAINT `tiket_retur_ditinjau_oleh_foreign` FOREIGN KEY (`ditinjau_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tiket_retur_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tiket_retur_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `kampanye`;
CREATE TABLE `kampanye` (
  `id` char(26) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `segmen_tier` varchar(30) NOT NULL DEFAULT 'semua',
  `saluran` varchar(30) NOT NULL DEFAULT 'email_dan_in_app',
  `isi_pesan` text NOT NULL,
  `voucher_id` char(26) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'draf',
  `total_penerima` int unsigned NOT NULL DEFAULT 0,
  `dijadwalkan_pada` timestamp NULL DEFAULT NULL,
  `dikirim_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `kampanye_voucher_id_foreign` (`voucher_id`),
  CONSTRAINT `kampanye_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `voucher` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `penerima_kampanye`;
CREATE TABLE `penerima_kampanye` (
  `id` char(26) NOT NULL,
  `kampanye_id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `status_kirim` varchar(30) NOT NULL DEFAULT 'terkirim',
  `dibuka_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `penerima_kampanye_kampanye_id_foreign` (`kampanye_id`),
  KEY `penerima_kampanye_user_id_foreign` (`user_id`),
  CONSTRAINT `penerima_kampanye_kampanye_id_foreign` FOREIGN KEY (`kampanye_id`) REFERENCES `kampanye` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penerima_kampanye_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 18. Tabel reservasi, notifikasi, tiket_bantuan, ulasan, otp, piutang_b2b, catatan_keuangan, audit_log
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `reservasi`;
CREATE TABLE `reservasi` (
  `id` char(26) NOT NULL,
  `kode_reservasi` varchar(32) NOT NULL,
  `user_id` char(26) DEFAULT NULL,
  `meja_id` char(26) DEFAULT NULL,
  `nama_tamu` varchar(120) NOT NULL,
  `telepon_tamu` varchar(30) NOT NULL,
  `email_tamu` varchar(120) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam_wib` varchar(10) NOT NULL,
  `jumlah_orang` tinyint unsigned NOT NULL,
  `area_pilihan` varchar(50) NOT NULL DEFAULT 'Indoor Utama',
  `catatan` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'terkonfirmasi',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservasi_kode_reservasi_unique` (`kode_reservasi`),
  KEY `reservasi_user_id_foreign` (`user_id`),
  KEY `reservasi_meja_id_foreign` (`meja_id`),
  CONSTRAINT `reservasi_meja_id_foreign` FOREIGN KEY (`meja_id`) REFERENCES `meja` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `notifikasi`;
CREATE TABLE `notifikasi` (
  `id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `kategori` varchar(40) NOT NULL DEFAULT 'pesanan',
  `judul` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `tautan` varchar(255) DEFAULT NULL,
  `dibaca_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `notifikasi_user_id_foreign` (`user_id`),
  CONSTRAINT `notifikasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `tiket_bantuan`;
CREATE TABLE `tiket_bantuan` (
  `id` char(26) NOT NULL,
  `nomor_tiket` varchar(32) NOT NULL,
  `user_id` char(26) DEFAULT NULL,
  `nama_pengirim` varchar(120) NOT NULL,
  `email_pengirim` varchar(120) NOT NULL,
  `kategori` varchar(60) NOT NULL,
  `subjek` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'terbuka',
  `balasan_admin` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tiket_bantuan_nomor_tiket_unique` (`nomor_tiket`),
  KEY `tiket_bantuan_user_id_foreign` (`user_id`),
  CONSTRAINT `tiket_bantuan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `ulasan`;
CREATE TABLE `ulasan` (
  `id` char(26) NOT NULL,
  `pesanan_id` char(26) NOT NULL,
  `produk_id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ulasan_pesanan_id_foreign` (`pesanan_id`),
  KEY `ulasan_produk_id_foreign` (`produk_id`),
  KEY `ulasan_user_id_foreign` (`user_id`),
  CONSTRAINT `ulasan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `otp`;
CREATE TABLE `otp` (
  `id` char(26) NOT NULL,
  `user_id` char(26) NOT NULL,
  `kode_hash` varchar(255) NOT NULL,
  `tujuan` varchar(40) NOT NULL DEFAULT 'login_2fa',
  `kedaluwarsa_pada` timestamp NOT NULL,
  `digunakan_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `otp_user_id_foreign` (`user_id`),
  CONSTRAINT `otp_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `piutang_b2b`;
CREATE TABLE `piutang_b2b` (
  `id` char(26) NOT NULL,
  `nomor_invoice` varchar(40) NOT NULL,
  `nama_mitra` varchar(150) NOT NULL,
  `kontak_mitra` varchar(100) NOT NULL,
  `nominal` bigint NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'belum_lunas',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `piutang_b2b_nomor_invoice_unique` (`nomor_invoice`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `catatan_keuangan`;
CREATE TABLE `catatan_keuangan` (
  `id` char(26) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `kategori` varchar(80) NOT NULL,
  `nominal` bigint NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text NOT NULL,
  `dicatat_oleh` char(26) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `catatan_keuangan_dicatat_oleh_foreign` (`dicatat_oleh`),
  CONSTRAINT `catatan_keuangan_dicatat_oleh_foreign` FOREIGN KEY (`dicatat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `audit_log`;
CREATE TABLE `audit_log` (
  `id` char(26) NOT NULL,
  `user_id` char(26) DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `objek_tipe` varchar(80) NOT NULL,
  `objek_id` varchar(64) DEFAULT NULL,
  `nilai_sebelum` json DEFAULT NULL,
  `nilai_sesudah` json DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_log_objek_tipe_objek_id_index` (`objek_tipe`, `objek_id`),
  KEY `audit_log_user_id_waktu_index` (`user_id`, `waktu`),
  CONSTRAINT `audit_log_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATA AWAL (SEED DATA LENGKAP SEMBADA CAFFE & EATERY)
-- Password semua akun: Sembada#2026
-- ============================================================================

INSERT INTO `pengaturan` (`kunci`, `nilai`, `grup`) VALUES
('nama_toko', 'Sembada Caffe & Eatery', 'umum'),
('tagline', 'Seduhan Hangat, Rasa yang Membumi', 'umum'),
('alamat_toko', 'Jl. Kaliurang Km 6.5, Sleman, DI Yogyakarta 55281', 'umum'),
('telepon_toko', '0812-3456-7890', 'umum'),
('email_toko', 'halo@sembadacaffe.id', 'umum'),
('jam_buka', '13:00', 'operasional'),
('jam_tutup', '23:00', 'operasional'),
('ppn_persen', '11', 'keuangan'),
('biaya_layanan', '2000', 'keuangan');

INSERT INTO `outlet` (`id`, `kode`, `nama`, `alamat`, `telepon`, `jam_buka`, `jam_tutup`, `utama`) VALUES
('01JSEMBADAOUTLET0000000001', 'SMB-YK01', 'Sembada Caffe & Eatery - Kaliurang', 'Jl. Kaliurang Km 6.5, Sleman, Daerah Istimewa Yogyakarta 55281', '0812-3456-7890', '13:00', '23:00', 1);

INSERT INTO `meja` (`id`, `outlet_id`, `nomor_meja`, `area`, `kapasitas`, `token_qr`, `status`) VALUES
('01JSEMBADAMEJA000000000001', '01JSEMBADAOUTLET0000000001', 'M-01', 'Indoor Utama', 2, 'token_qr_meja_m01_sembada', 'tersedia'),
('01JSEMBADAMEJA000000000002', '01JSEMBADAOUTLET0000000001', 'M-02', 'Indoor Utama', 4, 'token_qr_meja_m02_sembada', 'tersedia'),
('01JSEMBADAMEJA000000000003', '01JSEMBADAOUTLET0000000001', 'M-03', 'Semi-Outdoor', 2, 'token_qr_meja_m03_sembada', 'tersedia'),
('01JSEMBADAMEJA000000000004', '01JSEMBADAOUTLET0000000001', 'M-04', 'Garden Area', 4, 'token_qr_meja_m04_sembada', 'tersedia'),
('01JSEMBADAMEJA000000000008', '01JSEMBADAOUTLET0000000001', 'M-08', 'Area Indoor Coffee Bar', 4, 'token_qr_meja_m08_sembada', 'tersedia');

INSERT INTO `zona_pengiriman` (`id`, `nama_zona`, `jarak_min_km`, `jarak_maks_km`, `tarif_ongkir`, `estimasi_menit`, `aktif`) VALUES
('01JSEMBADAZONA000000000001', 'Zona Dekat (Radius 0 - 3 km)', 0.00, 3.00, 8000, 20, 1),
('01JSEMBADAZONA000000000002', 'Zona Menengah (Radius 3.01 - 7 km)', 3.01, 7.00, 14000, 35, 1),
('01JSEMBADAZONA000000000003', 'Zona Jauh (Radius 7.01 - 15 km)', 7.01, 15.00, 22000, 50, 1);

-- Password hash bcrypt untuk: Sembada#2026
INSERT INTO `users` (`id`, `nama`, `email`, `telepon`, `email_verified_at`, `password`, `peran`, `aktif`) VALUES
('01JSEMBADAUSER000000000001', 'Bagas Adhitama (Admin ERP)', 'admin@sembadacaffe.id', '081122334455', NOW(), '$2y$10$6B8m1m5I.P3rN8kU9vL6BeW2E6rY9jK4pX1qZ7tC3vN5mR8wS0yGa', 'admin', 1),
('01JSEMBADAUSER000000000002', 'Nadia Putri (Kasir & Barista)', 'kasir@sembadacaffe.id', '081233445566', NOW(), '$2y$10$6B8m1m5I.P3rN8kU9vL6BeW2E6rY9jK4pX1qZ7tC3vN5mR8wS0yGa', 'kasir', 1),
('01JSEMBADAUSER000000000003', 'Rian Pratama', 'rian.pratama@gmail.com', '081298765432', NOW(), '$2y$10$6B8m1m5I.P3rN8kU9vL6BeW2E6rY9jK4pX1qZ7tC3vN5mR8wS0yGa', 'pelanggan', 1);

INSERT INTO `member` (`id`, `user_id`, `kode_member`, `tier`, `poin_aktif`, `poin_tertahan`, `poin_12_bulan`, `total_belanja_rupiah`, `frekuensi_transaksi`, `tanggal_lahir`, `preferensi_notifikasi`, `terakhir_transaksi_pada`) VALUES
('01JSEMBADAMBR0000000000001', '01JSEMBADAUSER000000000003', 'MBR-2026-0001', 'gold', 420, 15, 860, 4250000, 28, '1996-05-14', '{"email": true, "promo": true, "pesanan": true, "whatsapp": true}', NOW());

INSERT INTO `alamat` (`id`, `user_id`, `label`, `nama_penerima`, `telepon_penerima`, `alamat_lengkap`, `kecamatan`, `kota`, `kode_pos`, `patokan`, `latitude`, `longitude`, `estimasi_jarak_km`, `utama`) VALUES
('01JSEMBADAALM0000000000001', '01JSEMBADAUSER000000000003', 'Rumah Utama', 'Rian Pratama', '081298765432', 'Jl. Pandega Marta No. 24, Pogung Lor, Sinduadi', 'Mlati', 'Sleman', '55284', 'Pagar kayu hitam sebelah utara Masjid Pogung', -7.7582100, 110.3761200, 2.40, 1);

INSERT INTO `metode_bayar` (`id`, `user_id`, `jenis`, `provider`, `token_gateway`, `masked_number`, `nama_pemegang`, `bulan_kedaluwarsa`, `tahun_kedaluwarsa`, `utama`) VALUES
('01JSEMBADAPAYM000000000001', '01JSEMBADAUSER000000000003', 'kartu_tersimpan', 'BCA Everyday Card (Token Gateway)', 'tok_midtrans_bca_991827361', '•••• •••• •••• 4821', 'RIAN PRATAMA', '09', '2029', 1);

INSERT INTO `bahan_baku` (`id`, `sku`, `nama`, `satuan`, `stok_saat_ini`, `stok_minimum`, `harga_beli_per_satuan`) VALUES
('01JSEMBADABHN0000000000001', 'ING-001', 'Biji Kopi Arabika Gayo Specialty', 'gram', 14500.00, 2000.00, 280),
('01JSEMBADABHN0000000000002', 'ING-002', 'Susu Segar Pasteurisasi Full Cream', 'ml', 38000.00, 5000.00, 24),
('01JSEMBADABHN0000000000003', 'ING-003', 'Gula Aren Organik Lebak Cair', 'ml', 8500.00, 1500.00, 45),
('01JSEMBADABHN0000000000004', 'ING-004', 'Pure Uji Matcha Ceremonial Grade', 'gram', 1800.00, 500.00, 950),
('01JSEMBADABHN0000000000005', 'ING-005', 'Kulit Ayam Marinasi Rempah Sembada', 'gram', 12000.00, 2000.00, 85),
('01JSEMBADABHN0000000000006', 'ING-006', 'Beras Pulen Pandan Wangi Matang', 'gram', 25000.00, 3000.00, 22),
('01JSEMBADABHN0000000000007', 'ING-007', 'Adonan Butter Croissant Prancis', 'pcs', 45.00, 15.00, 11000);

INSERT INTO `supplier` (`id`, `kode`, `nama`, `kontak_person`, `telepon`, `email`, `alamat`) VALUES
('01JSEMBADASUP0000000000001', 'SUP-001', 'PT Nusantara Roastery & Beans', 'Hendra Wijaya', '08112889900', 'order@nusantararoastery.co.id', 'Kawasan Industri Candi Blok D-12, Semarang');

INSERT INTO `kategori` (`id`, `nama`, `slug`, `deskripsi`, `ikon`, `urutan`, `aktif`) VALUES
('01JSEMBADAKAT0000000000001', 'Signature Kopi & Matcha', 'signature-kopi-matcha', 'Kreasi minuman khas barista Sembada dengan bahan pilihan terbaik.', 'coffee', 1, 1),
('01JSEMBADAKAT0000000000002', 'Manual Brew & Roastery Beans', 'manual-brew-roastery', 'Seduhan single origin Nusantara dan biji kopi sangrai segar.', 'sparkles', 2, 1),
('01JSEMBADAKAT0000000000003', 'Hidangan Utama & Rice Bowl', 'hidangan-utama', 'Sajian hangat mengenyangkan perpaduan rempah autentik.', 'utensils', 3, 1),
('01JSEMBADAKAT0000000000004', 'Artisan Pastry & Kudapan', 'artisan-pastry', 'Dipanggang segar setiap siang untuk teman minum kopi.', 'croissant', 4, 1);

INSERT INTO `produk` (`id`, `kategori_id`, `sku`, `nama`, `slug`, `deskripsi`, `harga_dasar`, `hpp`, `origin`, `tingkat_sangrai`, `catatan_rasa`, `bisa_gilingan`, `bisa_kustom_minuman`, `tersedia`, `unggulan`, `rating_rata`, `jumlah_ulasan`, `total_terjual`) VALUES
('01JSEMBADAPRD0000000000001', '01JSEMBADAKAT0000000000001', 'SMB-BV-002', 'Kopi Arenian', 'kopi-arenian', 'Doubleristretto Arabika Gayo berpadu harmonis dengan gula aren organik Lebak dan susu full cream dingin yang menghasilkan tekstur silky nan karamel.', 23000, 9800, 'Aceh Gayo & Flores Bajawa', 'Medium-Dark', '["Palm Caramel", "Dark Cocoa", "Creamy Finish"]', 0, 1, 1, 1, 4.90, 219, 810),
('01JSEMBADAPRD0000000000002', '01JSEMBADAKAT0000000000001', 'SMB-BV-001', 'Matcha', 'matcha', 'Bubuk matcha seremonial langsung dari Uji, Kyoto yang dikocok dengan whisk bambu tradisional, dituang di atas susu segar lembut dengan sentuhan manis alami.', 42000, 13800, 'Uji, Kyoto - Jepang', 'First Harvest', '["Umami Rich", "Velvety Milk", "Earthy Sweet"]', 0, 1, 1, 1, 4.80, 152, 520),
('01JSEMBADAPRD0000000000003', '01JSEMBADAKAT0000000000002', 'SMB-BV-003', 'Americano ice', 'americano-ice', 'Double shot espresso Arabika Gayo dan Robusta Temanggung di atas es kristal jernih dengan crema keemasan.', 32000, 10500, 'Garut & Temanggung', 'Medium-Dark', '["Clean Citrus", "Dark Chocolate"]', 0, 1, 1, 0, 4.70, 77, 230),
('01JSEMBADAPRD0000000000004', '01JSEMBADAKAT0000000000001', 'SMB-BV-004', 'Hot Cappucino Espresso', 'hot-cappucino-espresso', 'Perpaduan espresso house blend dengan microfoam susu hangat yang tebal dan taburan bubuk kakao.', 35000, 12500, 'House Blend Sembada', 'Medium', '["Smooth Espresso", "Velvety Foam"]', 0, 1, 1, 0, 4.90, 93, 310),
('01JSEMBADAPRD0000000000005', '01JSEMBADAKAT0000000000001', 'SMB-BV-005', 'Kopi Susu', 'kopi-susu', 'Racikan kopi susu klasik Sembada dengan body tebal dan manis seimbang.', 38000, 12000, 'Nusantara Blend', 'Medium', '["Sweet Caramel", "Creamy Milk"]', 0, 1, 1, 0, 4.80, 58, 190),
('01JSEMBADAPRD0000000000006', '01JSEMBADAKAT0000000000001', 'SMB-BV-006', 'Kopi Butterscotch', 'kopi-butterscotch', 'Es kopi susu creamy dengan saus butterscotch panggang dan aroma vanila.', 25000, 11000, 'House Blend Sembada', 'Medium', '["Roasted Butterscotch", "Vanilla Cream"]', 0, 1, 1, 0, 4.70, 84, 295),
('01JSEMBADAPRD0000000000007', '01JSEMBADAKAT0000000000003', 'SMB-FD-001', 'Nasi Kulit Crispy Sambal Bawang Sembada', 'nasi-kulit-crispy-sambal-bawang-sembada', 'Nasi hangat pulen dengan kulit ayam crispy berbumbu rempah rahasia Sembada, serundeng gurih, dan sambal pedas nendang.', 32000, 14500, 'Dapur Utama Sembada', 'Gurih & Pedas', '["Crispy Savory", "Garlic Chili", "Aromatic Herbs"]', 0, 0, 1, 1, 4.95, 184, 640),
('01JSEMBADAPRD0000000000008', '01JSEMBADAKAT0000000000004', 'SMB-PS-001', 'Almond Butter Croissant', 'almond-butter-croissant', 'Croissant berlapis mentega Prancis dengan isian krim frangipane kacang almond dan taburan kacang almond panggang.', 28000, 12000, 'Bakehouse Sembada', 'Golden Baked', '["Flaky Butter", "Toasted Almond"]', 0, 0, 1, 0, 4.87, 89, 275);

INSERT INTO `varian_produk` (`id`, `produk_id`, `nama`, `tipe`, `selisih_harga`, `default_dipilih`, `aktif`) VALUES
('01JSEMBADAVAR0000000000001', '01JSEMBADAPRD0000000000001', '200ml', 'ukuran', 0, 1, 1),
('01JSEMBADAVAR0000000000002', '01JSEMBADAPRD0000000000001', '500ml', 'ukuran', 15000, 0, 1),
('01JSEMBADAVAR0000000000003', '01JSEMBADAPRD0000000000001', '1 liter', 'ukuran', 35000, 0, 1),
('01JSEMBADAVAR0000000000004', '01JSEMBADAPRD0000000000002', '200ml', 'ukuran', 0, 1, 1),
('01JSEMBADAVAR0000000000005', '01JSEMBADAPRD0000000000007', 'Regular', 'ukuran', 0, 1, 1);

INSERT INTO `resep` (`id`, `produk_id`, `bahan_baku_id`, `takaran`) VALUES
('01JSEMBADARSP0000000000001', '01JSEMBADAPRD0000000000001', '01JSEMBADABHN0000000000001', 18.00),
('01JSEMBADARSP0000000000002', '01JSEMBADAPRD0000000000001', '01JSEMBADABHN0000000000002', 150.00),
('01JSEMBADARSP0000000000003', '01JSEMBADAPRD0000000000001', '01JSEMBADABHN0000000000003', 25.00),
('01JSEMBADARSP0000000000004', '01JSEMBADAPRD0000000000002', '01JSEMBADABHN0000000000004', 8.00),
('01JSEMBADARSP0000000000005', '01JSEMBADAPRD0000000000002', '01JSEMBADABHN0000000000002', 180.00),
('01JSEMBADARSP0000000000006', '01JSEMBADAPRD0000000000007', '01JSEMBADABHN0000000000005', 110.00),
('01JSEMBADARSP0000000000007', '01JSEMBADAPRD0000000000007', '01JSEMBADABHN0000000000006', 200.00);

INSERT INTO `voucher` (`id`, `kode`, `nama`, `deskripsi`, `tipe_potongan`, `nilai_potongan`, `maks_potongan`, `min_belanja`, `kuota_total`, `kuota_terpakai`, `batas_per_user`, `harga_tukar_poin`, `berlaku_mulai`, `berlaku_sampai`, `aktif`) VALUES
('01JSEMBADAVCR0000000000001', 'SEMBADAHEMAT', 'Potongan Spesial Rp 15.000', 'Nikmati potongan langsung Rp 15.000 untuk minimum transaksi Rp 65.000 di seluruh layanan.', 'nominal', 15000, 15000, 65000, 200, 12, 3, 50, NOW(), DATE_ADD(NOW(), INTERVAL 90 DAY), 1),
('01JSEMBADAVCR0000000000002', 'NGOPIBARENG20', 'Diskon 20% Menu Kopi & Matcha', 'Diskon 20% hingga Rp 25.000 dengan minimum belanja Rp 50.000.', 'persen', 20, 25000, 50000, 150, 8, 2, 75, NOW(), DATE_ADD(NOW(), INTERVAL 60 DAY), 1),
('01JSEMBADAVCR0000000000003', 'SEMBADAMEMBER10', 'Diskon Member Terverifikasi 10%', 'Potongan 10% khusus member Sembada Caffe & Eatery.', 'persen', 10, 25000, 40000, 500, 20, 5, 40, NOW(), DATE_ADD(NOW(), INTERVAL 120 DAY), 1);

INSERT INTO `pesanan` (`id`, `kode`, `user_id`, `outlet_id`, `meja_id`, `nama_pemesan`, `telepon_pemesan`, `email_pemesan`, `jenis_layanan`, `status`, `metode_bayar`, `subtotal`, `diskon`, `pajak`, `biaya_layanan`, `biaya_pengiriman`, `total_akhir`, `poin_didapat`, `waktu_ambil`, `catatan`, `stok_sudah_dipotong`, `dibuat_pada`, `dibayar_pada`) VALUES
('01JSEMBADAPSN0000000000001', 'SMB-1060', '01JSEMBADAUSER000000000003', '01JSEMBADAOUTLET0000000001', NULL, 'Ami X Udin', '081298765432', 'rian.pratama@gmail.com', 'delivery', 'lunas', 'qris', 110000, 0, 11700, 2000, 8000, 131700, 22, 'Segera (15 Menit)', 'Sambal dipisah', 1, NOW(), NOW()),
('01JSEMBADAPSN0000000000002', 'SMB-1059', '01JSEMBADAUSER000000000003', '01JSEMBADAOUTLET0000000001', NULL, 'Nadia Putri', '081233445566', 'kasir@sembadacaffe.id', 'pick_up', 'menunggu_pembayaran', 'qris', 46000, 0, 6000, 2000, 0, 54000, 8, 'Segera (15 Menit)', 'Less ice', 0, NOW(), NULL),
('01JSEMBADAPSN0000000000003', 'SMB-1058', '01JSEMBADAUSER000000000003', '01JSEMBADAOUTLET0000000001', '01JSEMBADAMEJA000000000008', 'Alvin Hakim', '081298765432', 'rian.pratama@gmail.com', 'dine_in', 'diproses', 'qris', 84000, 0, 10000, 2000, 0, 96000, 16, 'Sajikan Langsung', 'Gelas kaca keramik', 1, NOW(), NOW());

INSERT INTO `item_pesanan` (`id`, `pesanan_id`, `produk_id`, `nama_produk_snapshot`, `sku_snapshot`, `nama_varian_snapshot`, `modifier_snapshot`, `qty`, `harga_satuan`, `subtotal`) VALUES
('01JSEMBADAIPS0000000000001', '01JSEMBADAPSN0000000000001', '01JSEMBADAPRD0000000000001', 'Kopi Arenian', 'SMB-BV-002', '200ml', '{"es": "Normal Ice", "gula": "Normal Aren"}', 2, 23000, 46000),
('01JSEMBADAIPS0000000000002', '01JSEMBADAPSN0000000000001', '01JSEMBADAPRD0000000000007', 'Nasi Kulit Crispy Sambal Bawang Sembada', 'SMB-FD-001', 'Regular', '{}', 2, 32000, 64000),
('01JSEMBADAIPS0000000000003', '01JSEMBADAPSN0000000000002', '01JSEMBADAPRD0000000000001', 'Kopi Arenian', 'SMB-BV-002', '200ml', '{"es": "Less Ice"}', 2, 23000, 46000),
('01JSEMBADAIPS0000000000004', '01JSEMBADAPSN0000000000003', '01JSEMBADAPRD0000000000002', 'Matcha', 'SMB-BV-001', '200ml', '{"es": "Normal Ice"}', 2, 42000, 84000);

INSERT INTO `pembayaran` (`id`, `pesanan_id`, `referensi_eksternal`, `provider`, `metode`, `status`, `nominal`, `qr_string`, `dibayar_pada`) VALUES
('01JSEMBADAPBY0000000000001', '01JSEMBADAPSN0000000000001', 'QRIS-SMB-1060', 'fake', 'qris', 'settlement', 131700, '00020101021226660014ID.SEMBADA.QRIS5204581253033605802ID5920SEMBADA CAFFE EATERY6006SLEMAN', NOW()),
('01JSEMBADAPBY0000000000002', '01JSEMBADAPSN0000000000002', 'QRIS-SMB-1059', 'fake', 'qris', 'pending', 54000, '00020101021226660014ID.SEMBADA.QRIS5204581253033605802ID5920SEMBADA CAFFE EATERY6006SLEMAN', NULL),
('01JSEMBADAPBY0000000000003', '01JSEMBADAPSN0000000000003', 'QRIS-SMB-1058', 'fake', 'qris', 'settlement', 96000, '00020101021226660014ID.SEMBADA.QRIS5204581253033605802ID5920SEMBADA CAFFE EATERY6006SLEMAN', NOW());

INSERT INTO `ulasan` (`id`, `pesanan_id`, `produk_id`, `user_id`, `rating`, `komentar`) VALUES
('01JSEMBADAULS0000000000001', '01JSEMBADAPSN0000000000001', '01JSEMBADAPRD0000000000001', '01JSEMBADAUSER000000000003', 5, 'Rasa Kopi Susu Sembada bener-bener khas, gula arennya pas gak bikin eneg. Tempat langganan mampir sore-sore.'),
('01JSEMBADAULS0000000000002', '01JSEMBADAPSN0000000000003', '01JSEMBADAPRD0000000000002', '01JSEMBADAUSER000000000003', 5, 'Makanan dan minumannya juga murah dan enak nyobain irlandia dan matcha pas pertama kali masuk kemulut flavor nya pecah banget bener2 enak.');

INSERT INTO `piutang_b2b` (`id`, `nomor_invoice`, `nama_mitra`, `kontak_mitra`, `nominal`, `jatuh_tempo`, `status`, `keterangan`) VALUES
('01JSEMBADAB2B0000000000001', 'INV-B2B-2026-01', 'Hotel Tentrem Yogyakarta (Catering Coffee Break)', 'finance@tentremhotel.com', 4850000, DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'belum_lunas', 'Suplai 150 cup Kopi Arenian & Croissant Rapat Tahunan');

INSERT INTO `catatan_keuangan` (`id`, `jenis`, `kategori`, `nominal`, `tanggal`, `keterangan`, `dicatat_oleh`) VALUES
('01JSEMBADAFIN0000000000001', 'pengeluaran', 'Bahan Baku & Roastery', 2450000, CURDATE(), 'Restock Susu Segar Pasteurisasi & Biji Arabika Gayo', '01JSEMBADAUSER000000000001');

SET FOREIGN_KEY_CHECKS = 1;
