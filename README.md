# Sembada Caffe & Eatery — Modular Monolith (Laravel 11 & Livewire 3)

Aplikasi web satu kode dan satu database untuk **Sembada Caffe & Eatery** yang mencakup:
1. **PWA Pelanggan (`/`)**: Beranda *Hero Carousel*, Katalog dengan filter & modal kustomisasi varian gilingan/susu/es/gula, Keranjang, *Checkout Wizard* 5 langkah (*Dine-In*, *Pick Up*, *Delivery*), Pembayaran QRIS/VA/Kasir dengan *timer* 15 menit, Unduh Struk PDF, Pelacakan Pesanan *Real-Time* (polling 15 detik), Akun Member (7 menu termasuk 2FA OTP & tokenisasi metode bayar), Reservasi Meja, serta dukungan *Offline* PWA.
2. **Dasbor Admin & Kasir (`/admin`)**: Dashboard KPI, Manajemen Pesanan & Layar Antrean Barista (mode tablet) + Tiket Kasir POS, Produk & Resep + Ekspor CSV, Kategori, Stok Bahan Baku & *Purchase Order* & *Stock Opname*, Pengiriman & Penugasan Kurir, Komplain/Retur RMA (SLA 2 jam), Verifikasi Pembayaran Manual (wajib catatan audit), Laporan Keuangan P&L & Piutang B2B, Analisa Penjualan, Analitik *Heatmap* WIB, Database Pelanggan & Penggabungan Akun Duplikat, CRM Kampanye & Voucher, Pengaturan Website Dinamis & *Audit Log*, serta Tiket Bantuan.

## Cara Menjalankan di Lokal (XAMPP / Laragon / Herd)

1. Pasang dependensi PHP dan frontend:
   ```bash
   composer install
   npm install && npm run build
   ```
2. Salin konfigurasi lingkungan dan buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Sesuaikan nama database MySQL (`DB_DATABASE=sembada_caffe`) di `.env`, lalu jalankan migrasi beserta data awal (*seeder*):
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server lokal dan *scheduler*:
   ```bash
   php artisan serve
   php artisan schedule:work
   ```

## Akun Demo Bawaan (`DatabaseSeeder`)
- **Administrator ERP**: `admin@sembadacaffe.id` | Sandi: `Sembada#2026`
- **Kasir & Barista**: `kasir@sembadacaffe.id` | Sandi: `Sembada#2026`
- **Pelanggan (Gold Member)**: `rian.pratama@gmail.com` | Sandi: `Sembada#2026`
