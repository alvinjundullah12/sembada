# Catatan Keputusan Arsitektur & Bisnis (`DECISIONS.md`)

1. **Infrastruktur Antrean, Sesi, Cache, dan Pembaruan Real-Time Default**:
   - Agar aplikasi langsung berjalan mulus di lingkungan lokal standar (XAMPP, Laragon, Laravel Herd) tanpa instalasi layanan tambahan, `SESSION_DRIVER`, `CACHE_STORE`, dan `QUEUE_CONNECTION` disetel ke `database` secara default.
   - Pembaruan status pesanan di halaman Lacak Pesanan Pelanggan serta Layar Antrean Barista/Admin memakai `wire:poll.15s` (interval 15 detik). Redis dan Laravel Reverb tetap dapat diaktifkan opsional melalui variabel `.env`.

2. **Penyimpanan Uang & Zona Waktu**:
   - Seluruh nilai uang disimpan sebagai bilangan bulat Rupiah (`BIGINT`) tanpa pecahan sen untuk mencegah galat pembulatan *floating-point*, dan ditampilkan dengan helper `format_rupiah()` (`Rp 132.300`).
   - Seluruh waktu disimpan di database dalam zona waktu `UTC` dan dikonversi saat ditampilkan ke pengguna menggunakan `waktu_wib()` (`Asia/Jakarta` / WIB).

3. **Pemotongan Stok Resep & Pembatalan Pembayaran**:
   - Stok bahan baku (`bahan_baku`) dipotong otomatis berdasarkan takaran `resep` tepat saat pesanan bertransisi ke status `diproses` (dikerjakan barista/dapur) dengan penguncian transaksi (`lockForUpdate`) dan flag `stok_sudah_dipotong` agar tidak pernah terpotong dua kali.
   - Apabila webhook pembayaran berhasil diterima setelah pesanan berstatus `kedaluwarsa` atau `dibatalkan`, sistem menandai pembayaran sebagai `paid_late` dan langsung menjadwalkan `RefundPembayaranTerlambat` serta mencatatnya di `audit_log`.

4. **Keamanan Pembayaran & Audit Log**:
   - Tabel `metode_bayar` hanya menyimpan `token_gateway` dan `masked_number` (`•••• •••• •••• 4821`). Sistem dilarang keras menerima atau menyimpan nomor kartu penuh (PAN) maupun CVV.
   - Seluruh perubahan harga produk, *stock opname*, verifikasi pembayaran manual, penggabungan akun duplikat, perubahan peran pengguna, dan perubahan pengaturan website dicatat lengkap beserta nilai sebelum/sesudah dan alasan di tabel `audit_log`.
