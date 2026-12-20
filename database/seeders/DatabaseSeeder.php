<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Enums\TierMember;
use App\Models\Alamat;
use App\Models\BahanBaku;
use App\Models\BukuPoin;
use App\Models\CatatanKeuangan;
use App\Models\CounterKode;
use App\Models\ItemPesanan;
use App\Models\ItemPo;
use App\Models\Kategori;
use App\Models\Meja;
use App\Models\Member;
use App\Models\MetodeBayarModel;
use App\Models\Modifier;
use App\Models\MutasiKas;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Outlet;
use App\Models\Pembayaran;
use App\Models\PengajuanApproval;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\PiutangB2b;
use App\Models\Produk;
use App\Models\PurchaseOrder;
use App\Models\Resep;
use App\Models\RiwayatStatus;
use App\Models\ShiftKasir;
use App\Models\Supplier;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\VarianProduk;
use App\Models\Voucher;
use App\Models\VoucherMember;
use App\Models\ZonaPengiriman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('sembada.default_pengaturan', []) as $kunci => $nilai) {
            Pengaturan::disetel((string) $kunci, (string) $nilai, 'umum');
        }

        $outlet = Outlet::query()->create([
            'kode' => 'SMB-YK01',
            'nama' => 'Sembada Caffe & Eatery - Kramat Jati',
            'alamat' => 'Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520',
            'telepon' => '0812-3456-7890',
            'jam_buka' => '13:00',
            'jam_tutup' => '23:00',
            'utama' => true,
        ]);

        $areaList = ['Indoor Utama', 'Indoor Utama', 'Semi-Outdoor', 'Garden Area', 'VIP Meeting'];
        for ($i = 1; $i <= 12; $i++) {
            $kodeMeja = sprintf('M-%02d', $i);
            Meja::query()->create([
                'outlet_id' => $outlet->id,
                'nomor_meja' => $kodeMeja,
                'area' => $areaList[$i % count($areaList)],
                'kapasitas' => $i > 10 ? 8 : ($i % 2 === 0 ? 4 : 2),
                'token_qr' => hash('sha256', 'SEMBADA-MEJA-' . $kodeMeja),
                'status' => 'tersedia',
            ]);
        }

        ZonaPengiriman::query()->insert([
            [
                'id' => (string) Str::ulid(),
                'nama_zona' => 'Zona Dekat (Radius 0 - 3 km)',
                'jarak_min_km' => 0,
                'jarak_maks_km' => 3.0,
                'tarif_ongkir' => 8000,
                'estimasi_menit' => 20,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::ulid(),
                'nama_zona' => 'Zona Menengah (Radius 3.01 - 7 km)',
                'jarak_min_km' => 3.01,
                'jarak_maks_km' => 7.0,
                'tarif_ongkir' => 14000,
                'estimasi_menit' => 35,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::ulid(),
                'nama_zona' => 'Zona Jauh (Radius 7.01 - 15 km)',
                'jarak_min_km' => 7.01,
                'jarak_maks_km' => 15.0,
                'tarif_ongkir' => 22000,
                'estimasi_menit' => 50,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $owner = User::query()->create([
            'nama' => 'Danang Sembada (Founder & Owner)',
            'email' => 'owner@sembadacaffe.id',
            'telepon' => '081199887766',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Owner,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);

        $admin = User::query()->create([
            'nama' => 'Bagas Adhitama (Admin ERP)',
            'email' => 'admin@sembadacaffe.id',
            'telepon' => '081122334455',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Admin,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);

        $kasir = User::query()->create([
            'nama' => 'Nadia Putri (Kasir & Barista)',
            'email' => 'kasir@sembadacaffe.id',
            'telepon' => '081233445566',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Kasir,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);

        $rian = User::query()->create([
            'nama' => 'Rian Pratama',
            'email' => 'rian.pratama@gmail.com',
            'telepon' => '081298765432',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Pelanggan,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);

        $memberRian = Member::query()->create([
            'user_id' => $rian->id,
            'kode_member' => 'MBR-2026-0001',
            'tier' => TierMember::Gold,
            'poin_aktif' => 420,
            'poin_tertahan' => 15,
            'poin_12_bulan' => 860,
            'total_belanja_rupiah' => 4250000,
            'frekuensi_transaksi' => 28,
            'tanggal_lahir' => '1996-05-14',
            'preferensi_notifikasi' => [
                'pesanan' => true,
                'promo' => true,
                'email' => true,
                'whatsapp' => true,
            ],
            'terakhir_transaksi_pada' => now()->subDays(2),
        ]);

        BukuPoin::query()->create([
            'member_id' => $memberRian->id,
            'jenis' => 'perolehan',
            'jumlah' => 420,
            'saldo_akhir' => 420,
            'keterangan' => 'Akumulasi poin loyalitas Gold Member Rian Pratama',
            'kedaluwarsa_pada' => now()->addMonths(12),
            'waktu' => now()->subDays(5),
        ]);

        $rani = User::query()->create([
            'nama' => 'Rani Putri',
            'email' => 'rani.putri@gmail.com',
            'telepon' => '081311223344',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Pelanggan,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);
        Member::query()->create([
            'user_id' => $rani->id,
            'kode_member' => 'MBR-2026-0002',
            'tier' => TierMember::Silver,
            'poin_aktif' => 210,
            'poin_tertahan' => 0,
            'poin_12_bulan' => 450,
            'total_belanja_rupiah' => 2100000,
            'frekuensi_transaksi' => 14,
            'terakhir_transaksi_pada' => now()->subDay(),
        ]);

        $arif = User::query()->create([
            'nama' => 'Arif Rahman',
            'email' => 'arif.rahman@gmail.com',
            'telepon' => '081277889900',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Pelanggan,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);
        Member::query()->create([
            'user_id' => $arif->id,
            'kode_member' => 'MBR-2026-0003',
            'tier' => TierMember::Bronze,
            'poin_aktif' => 85,
            'poin_tertahan' => 0,
            'poin_12_bulan' => 180,
            'total_belanja_rupiah' => 850000,
            'frekuensi_transaksi' => 6,
            'terakhir_transaksi_pada' => now()->subDays(3),
        ]);

        $dewi = User::query()->create([
            'nama' => 'Dewi Lestari',
            'email' => 'dewi.lestari@gmail.com',
            'telepon' => '081899001122',
            'password' => Hash::make('Sembada#2026'),
            'peran' => Peran::Pelanggan,
            'aktif' => true,
            'email_verified_at' => now(),
        ]);
        Member::query()->create([
            'user_id' => $dewi->id,
            'kode_member' => 'MBR-2026-0004',
            'tier' => TierMember::Gold,
            'poin_aktif' => 1250,
            'poin_tertahan' => 0,
            'poin_12_bulan' => 2400,
            'total_belanja_rupiah' => 12500000,
            'frekuensi_transaksi' => 52,
            'terakhir_transaksi_pada' => now()->subHours(5),
        ]);

        $alamatRian = Alamat::query()->create([
            'user_id' => $rian->id,
            'label' => 'Rumah Utama',
            'nama_penerima' => 'Rian Pratama',
            'telepon_penerima' => '081298765432',
            'alamat_lengkap' => 'Jl. Pandega Marta No. 24, Pogung Lor, Sinduadi',
            'kecamatan' => 'Mlati',
            'kota' => 'Sleman',
            'kode_pos' => '55284',
            'patokan' => 'Pagar kayu hitam sebelah utara Masjid Pogung',
            'latitude' => -7.7582100,
            'longitude' => 110.3761200,
            'estimasi_jarak_km' => 2.4,
            'utama' => true,
        ]);

        Alamat::query()->create([
            'user_id' => $rian->id,
            'label' => 'Studio Kerja',
            'nama_penerima' => 'Rian Pratama',
            'telepon_penerima' => '081298765432',
            'alamat_lengkap' => 'Co-Working Space Palagan Km 8 No. 11',
            'kecamatan' => 'Ngaglik',
            'kota' => 'Sleman',
            'kode_pos' => '55581',
            'patokan' => 'Lantai 2 Ruang Kreatif B',
            'latitude' => -7.7341000,
            'longitude' => 110.3729000,
            'estimasi_jarak_km' => 4.6,
            'utama' => false,
        ]);

        MetodeBayarModel::query()->create([
            'user_id' => $rian->id,
            'jenis' => 'kartu_tersimpan',
            'provider' => 'BCA Everyday Card (Token Gateway)',
            'token_gateway' => 'tok_midtrans_bca_991827361',
            'masked_number' => '•••• •••• •••• 4821',
            'nama_pemegang' => 'RIAN PRATAMA',
            'bulan_kedaluwarsa' => '09',
            'tahun_kedaluwarsa' => '2029',
            'utama' => true,
        ]);

        $bahanBijiArabika = BahanBaku::query()->create([
            'sku' => 'ING-001',
            'nama' => 'Biji Kopi Arabika Gayo Specialty',
            'satuan' => 'gram',
            'stok_saat_ini' => 14500,
            'stok_minimum' => 2000,
            'harga_beli_per_satuan' => 280,
        ]);

        $bahanSusuSegar = BahanBaku::query()->create([
            'sku' => 'ING-002',
            'nama' => 'Susu Segar Pasteurisasi Full Cream',
            'satuan' => 'ml',
            'stok_saat_ini' => 38000,
            'stok_minimum' => 5000,
            'harga_beli_per_satuan' => 24,
        ]);

        $bahanGulaAren = BahanBaku::query()->create([
            'sku' => 'ING-003',
            'nama' => 'Gula Aren Organik Lebak Cair',
            'satuan' => 'ml',
            'stok_saat_ini' => 8500,
            'stok_minimum' => 1500,
            'harga_beli_per_satuan' => 45,
        ]);

        $bahanMatcha = BahanBaku::query()->create([
            'sku' => 'ING-004',
            'nama' => 'Pure Uji Matcha Ceremonial Grade',
            'satuan' => 'gram',
            'stok_saat_ini' => 1800,
            'stok_minimum' => 500,
            'harga_beli_per_satuan' => 950,
        ]);

        $bahanKulitAyam = BahanBaku::query()->create([
            'sku' => 'ING-005',
            'nama' => 'Kulit Ayam Marinasi Rempah Sembada',
            'satuan' => 'gram',
            'stok_saat_ini' => 12000,
            'stok_minimum' => 2000,
            'harga_beli_per_satuan' => 85,
        ]);

        $bahanBerasJepang = BahanBaku::query()->create([
            'sku' => 'ING-006',
            'nama' => 'Beras Pulen Pandan Wangi Matang',
            'satuan' => 'gram',
            'stok_saat_ini' => 25000,
            'stok_minimum' => 3000,
            'harga_beli_per_satuan' => 22,
        ]);

        $bahanCroissant = BahanBaku::query()->create([
            'sku' => 'ING-007',
            'nama' => 'Adonan Butter Croissant Prancis',
            'satuan' => 'pcs',
            'stok_saat_ini' => 45,
            'stok_minimum' => 15,
            'harga_beli_per_satuan' => 11000,
        ]);

        Supplier::query()->create([
            'kode' => 'SUP-001',
            'nama' => 'PT Nusantara Roastery & Beans',
            'kontak_person' => 'Hendra Wijaya',
            'telepon' => '08112889900',
            'email' => 'order@nusantararoastery.co.id',
            'alamat' => 'Kawasan Industri Candi Blok D-12, Semarang',
        ]);

        $katSignature = Kategori::query()->create([
            'nama' => 'Signature Kopi & Matcha',
            'slug' => 'signature-kopi-matcha',
            'deskripsi' => 'Kreasi minuman khas barista Sembada dengan bahan pilihan terbaik.',
            'ikon' => 'coffee',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $katManualBrew = Kategori::query()->create([
            'nama' => 'Manual Brew & Roastery Beans',
            'slug' => 'manual-brew-roastery',
            'deskripsi' => 'Seduhan single origin Nusantara dan biji kopi sangrai segar.',
            'ikon' => 'sparkles',
            'urutan' => 2,
            'aktif' => true,
        ]);

        $katNonKopi = Kategori::query()->create([
            'nama' => 'Non-Kopi, Teh & Soda',
            'slug' => 'non-kopi-teh-soda',
            'deskripsi' => 'Pilihan teh segar, susu, soda artisan, dan minuman non-kopi favorit.',
            'ikon' => 'cup-soda',
            'urutan' => 3,
            'aktif' => true,
        ]);

        $katMakanan = Kategori::query()->create([
            'nama' => 'Hidangan Utama & Rice Bowl',
            'slug' => 'hidangan-utama',
            'deskripsi' => 'Sajian hangat mengenyangkan perpaduan rempah autentik.',
            'ikon' => 'utensils',
            'urutan' => 4,
            'aktif' => true,
        ]);

        $katPastry = Kategori::query()->create([
            'nama' => 'Artisan Pastry & Camilan',
            'slug' => 'artisan-pastry',
            'deskripsi' => 'Dipanggang dan digoreng segar untuk teman minum kopi.',
            'ikon' => 'croissant',
            'urutan' => 5,
            'aktif' => true,
        ]);

        $katTopping = Kategori::query()->create([
            'nama' => 'Topping & Ekstra',
            'slug' => 'topping',
            'deskripsi' => 'Tambahan topping pelengkap untuk hidangan favorit Anda.',
            'ikon' => 'plus-circle',
            'urutan' => 6,
            'aktif' => true,
        ]);

        $kategoriMap = [
            'signature-kopi-matcha' => $katSignature->id,
            'manual-brew-roastery' => $katManualBrew->id,
            'non-kopi-teh-soda' => $katNonKopi->id,
            'hidangan-utama' => $katMakanan->id,
            'artisan-pastry' => $katPastry->id,
            'topping' => $katTopping->id,
        ];

        $daftarMenu = [
            [
                'kategori_id' => $katMakanan->id,
                'sku' => 'SMB-FD-001',
                'nama' => 'Nasi Kulit Crispy Sambal Bawang Sembada',
                'deskripsi' => 'Nasi hangat pandan wangi berpadu kulit ayam renyah bumbu rempah 12 jam, serundeng kelapa gurih, telur mata sapi setengah matang, dan sambal bawang korek segar.',
                'harga_dasar' => 32000,
                'hpp' => 14500,
                'gambar_utama' => 'assets/images/menu/nasi-kulit-crispy.jpg',
                'galeri' => ['assets/images/menu/nasi-kulit-crispy.jpg', 'assets/images/menu/sei-sapi-asap.jpg', 'assets/images/menu/es-kopi-susu-arenian.jpg'],
                'origin' => 'Dapur Utama Sembada',
                'tingkat_sangrai' => 'Gurih & Pedas',
                'catatan_rasa' => ['Crispy Savory', 'Garlic Chili', 'Aromatic Herbs'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => false,
                'unggulan' => true,
                'rating_rata' => 4.95,
                'jumlah_ulasan' => 184,
                'total_terjual' => 640,
                'resep' => [
                    [$bahanKulitAyam->id, 110],
                    [$bahanBerasJepang->id, 200],
                ],
            ],
            [
                'kategori_id' => $katSignature->id,
                'sku' => 'SMB-BV-001',
                'nama' => 'Uji Matcha Latte Creamy Oat',
                'deskripsi' => 'Bubuk matcha seremonial langsung dari Uji, Kyoto yang dikocok dengan whisk bambu tradisional, dituang di atas susu segar lembut dengan sentuhan manis alami.',
                'harga_dasar' => 34000,
                'hpp' => 13800,
                'gambar_utama' => 'assets/images/menu/uji-matcha-latte.jpg',
                'galeri' => ['assets/images/menu/uji-matcha-latte.jpg', 'assets/images/menu/hojicha-latte.jpg', 'assets/images/menu/almond-croissant.jpg'],
                'origin' => 'Uji, Kyoto - Jepang',
                'tingkat_sangrai' => 'First Harvest',
                'catatan_rasa' => ['Umami Rich', 'Velvety Milk', 'Earthy Sweet'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => true,
                'unggulan' => true,
                'rating_rata' => 4.92,
                'jumlah_ulasan' => 152,
                'total_terjual' => 520,
                'resep' => [
                    [$bahanMatcha->id, 8],
                    [$bahanSusuSegar->id, 180],
                ],
            ],
            [
                'kategori_id' => $katSignature->id,
                'sku' => 'SMB-BV-002',
                'nama' => 'Es Kopi Susu Arenian Sembada',
                'deskripsi' => 'Doubleristretto Arabika Gayo berpadu harmonis dengan gula aren organik Lebak dan susu full cream dingin yang menghasilkan tekstur silky nan karamel.',
                'harga_dasar' => 26000,
                'hpp' => 9800,
                'gambar_utama' => 'assets/images/menu/es-kopi-susu-arenian.jpg',
                'galeri' => ['assets/images/menu/es-kopi-susu-arenian.jpg', 'assets/images/menu/salted-caramel-macchiato.jpg', 'assets/images/menu/pain-au-chocolat.jpg'],
                'origin' => 'Aceh Gayo & Flores Bajawa',
                'tingkat_sangrai' => 'Medium-Dark',
                'catatan_rasa' => ['Palm Caramel', 'Dark Cocoa', 'Creamy Finish'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => true,
                'unggulan' => true,
                'rating_rata' => 4.94,
                'jumlah_ulasan' => 219,
                'total_terjual' => 810,
                'resep' => [
                    [$bahanBijiArabika->id, 18],
                    [$bahanSusuSegar->id, 150],
                    [$bahanGulaAren->id, 25],
                ],
            ],
            [
                'kategori_id' => $katManualBrew->id,
                'sku' => 'SMB-BN-001',
                'nama' => 'Biji Kopi Arabika Gayo Wine Process (250g)',
                'deskripsi' => 'Biji kopi sangrai segar dari dataran tinggi Takengon 1.600 mdpl. Tersedia pilihan gilingan Biji Utuh, Kasar, Sedang, maupun Halus.',
                'harga_dasar' => 95000,
                'hpp' => 52000,
                'gambar_utama' => 'assets/images/menu/biji-kopi-gayo.jpg',
                'galeri' => ['assets/images/menu/biji-kopi-gayo.jpg', 'assets/images/menu/biji-kopi-toraja.jpg', 'assets/images/menu/v60-pour-over.jpg'],
                'origin' => 'Takengon, Aceh Tengah',
                'tingkat_sangrai' => 'Light to Medium',
                'catatan_rasa' => ['Red Berries', 'Fermented Jackfruit', 'Cocoa Nibs'],
                'bisa_gilingan' => true,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.88,
                'jumlah_ulasan' => 64,
                'total_terjual' => 145,
                'resep' => [
                    [$bahanBijiArabika->id, 250],
                ],
            ],
            [
                'kategori_id' => $katManualBrew->id,
                'sku' => 'SMB-BN-002',
                'nama' => 'Biji Kopi Toraja Sapan Full Wash (250g)',
                'deskripsi' => 'Karakter body tebal dengan aftertaste cokelat hitam dan rempah manis khas pegunungan Sulawesi Selatan.',
                'harga_dasar' => 88000,
                'hpp' => 48000,
                'gambar_utama' => 'assets/images/menu/biji-kopi-toraja.jpg',
                'galeri' => ['assets/images/menu/biji-kopi-toraja.jpg', 'assets/images/menu/biji-kopi-gayo.jpg', 'assets/images/menu/v60-pour-over.jpg'],
                'origin' => 'Toraja Utara, Sulawesi',
                'tingkat_sangrai' => 'Medium',
                'catatan_rasa' => ['Dark Chocolate', 'Sweet Cinnamon', 'Clean Citrus'],
                'bisa_gilingan' => true,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.86,
                'jumlah_ulasan' => 49,
                'total_terjual' => 112,
                'resep' => [
                    [$bahanBijiArabika->id, 250],
                ],
            ],
            [
                'kategori_id' => $katManualBrew->id,
                'sku' => 'SMB-BV-003',
                'nama' => 'V60 Pour Over Kamojang Honey',
                'deskripsi' => 'Seduhan manual V60 dengan kejernihan rasa teh hitam, jeruk mandarin, dan manis madu hutan.',
                'harga_dasar' => 30000,
                'hpp' => 10500,
                'gambar_utama' => 'assets/images/menu/v60-pour-over.jpg',
                'galeri' => ['assets/images/menu/v60-pour-over.jpg', 'assets/images/menu/biji-kopi-gayo.jpg', 'assets/images/menu/biji-kopi-toraja.jpg'],
                'origin' => 'Garut, Jawa Barat',
                'tingkat_sangrai' => 'Light-Medium',
                'catatan_rasa' => ['Mandarin Orange', 'Black Tea', 'Wild Honey'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.85,
                'jumlah_ulasan' => 77,
                'total_terjual' => 230,
                'resep' => [
                    [$bahanBijiArabika->id, 16],
                ],
            ],
            [
                'kategori_id' => $katSignature->id,
                'sku' => 'SMB-BV-004',
                'nama' => 'Salted Caramel Cloud Macchiato',
                'deskripsi' => 'Espresso lembut di bawah lapisan foam krim garam laut Himalaya dan saus karamel panggang buatan sendiri.',
                'harga_dasar' => 33000,
                'hpp' => 12500,
                'gambar_utama' => 'assets/images/menu/salted-caramel-macchiato.jpg',
                'galeri' => ['assets/images/menu/salted-caramel-macchiato.jpg', 'assets/images/menu/es-kopi-susu-arenian.jpg', 'assets/images/menu/hojicha-latte.jpg'],
                'origin' => 'House Blend Sembada',
                'tingkat_sangrai' => 'Medium',
                'catatan_rasa' => ['Sea Salt Cream', 'Burnt Caramel', 'Smooth Espresso'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => true,
                'unggulan' => false,
                'rating_rata' => 4.89,
                'jumlah_ulasan' => 93,
                'total_terjual' => 310,
                'resep' => [
                    [$bahanBijiArabika->id, 18],
                    [$bahanSusuSegar->id, 160],
                ],
            ],
            [
                'kategori_id' => $katSignature->id,
                'sku' => 'SMB-BV-005',
                'nama' => 'Hojicha Roasted Latte',
                'deskripsi' => 'Teh hijau Jepang sangrai dengan aroma smoky menenangkan dan tekstur susu krimi.',
                'harga_dasar' => 32000,
                'hpp' => 12000,
                'gambar_utama' => 'assets/images/menu/hojicha-latte.jpg',
                'galeri' => ['assets/images/menu/hojicha-latte.jpg', 'assets/images/menu/uji-matcha-latte.jpg', 'assets/images/menu/pain-au-chocolat.jpg'],
                'origin' => 'Shizuoka, Jepang',
                'tingkat_sangrai' => 'Charcoal Roasted',
                'catatan_rasa' => ['Toasted Nut', 'Smoky Tea', 'Caramelized Milk'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => true,
                'unggulan' => false,
                'rating_rata' => 4.78,
                'jumlah_ulasan' => 58,
                'total_terjual' => 190,
                'resep' => [
                    [$bahanMatcha->id, 8],
                    [$bahanSusuSegar->id, 170],
                ],
            ],
            [
                'kategori_id' => $katMakanan->id,
                'sku' => 'SMB-FD-002',
                'nama' => 'Sei Sapi Asap Sambal Luat',
                'deskripsi' => 'Irisan daging sapi asap khas Kupang dengan tumis daun singkong dan sambal luat jeruk nipis.',
                'harga_dasar' => 42000,
                'hpp' => 19500,
                'gambar_utama' => 'assets/images/menu/sei-sapi-asap.jpg',
                'galeri' => ['assets/images/menu/sei-sapi-asap.jpg', 'assets/images/menu/nasi-kulit-crispy.jpg', 'assets/images/menu/spaghetti-aglio-olio.jpg'],
                'origin' => 'Dapur Utama Sembada',
                'tingkat_sangrai' => 'Smoked 8 Hours',
                'catatan_rasa' => ['Smoky Beef', 'Zesty Chili', 'Savory Greens'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.91,
                'jumlah_ulasan' => 112,
                'total_terjual' => 340,
                'resep' => [
                    [$bahanBerasJepang->id, 200],
                ],
            ],
            [
                'kategori_id' => $katMakanan->id,
                'sku' => 'SMB-FD-003',
                'nama' => 'Spaghetti Aglio Olio Chicken Katsu',
                'deskripsi' => 'Pasta al dente ditumis dengan minyak zaitun extra virgin, bawang putih panggang, cabai kering, dan katsu ayam renyah.',
                'harga_dasar' => 38000,
                'hpp' => 16500,
                'gambar_utama' => 'assets/images/menu/spaghetti-aglio-olio.jpg',
                'galeri' => ['assets/images/menu/spaghetti-aglio-olio.jpg', 'assets/images/menu/nasi-kulit-crispy.jpg', 'assets/images/menu/sei-sapi-asap.jpg'],
                'origin' => 'Western-Asian Fusion',
                'tingkat_sangrai' => 'Pan Seared',
                'catatan_rasa' => ['Roasted Garlic', 'Olive Oil', 'Golden Katsu'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.76,
                'jumlah_ulasan' => 66,
                'total_terjual' => 210,
                'resep' => [
                    [$bahanKulitAyam->id, 120],
                ],
            ],
            [
                'kategori_id' => $katPastry->id,
                'sku' => 'SMB-PS-001',
                'nama' => 'Almond Butter Croissant',
                'deskripsi' => 'Croissant berlapis mentega Prancis dengan isian krim frangipane kacang almond dan taburan kacang almond panggang.',
                'harga_dasar' => 28000,
                'hpp' => 12000,
                'gambar_utama' => 'assets/images/menu/almond-croissant.jpg',
                'galeri' => ['assets/images/menu/almond-croissant.jpg', 'assets/images/menu/pain-au-chocolat.jpg', 'assets/images/menu/uji-matcha-latte.jpg'],
                'origin' => 'Bakehouse Sembada',
                'tingkat_sangrai' => 'Golden Baked',
                'catatan_rasa' => ['Flaky Butter', 'Toasted Almond', 'Light Vanilla'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.87,
                'jumlah_ulasan' => 89,
                'total_terjual' => 275,
                'resep' => [
                    [$bahanCroissant->id, 1],
                ],
            ],
            [
                'kategori_id' => $katPastry->id,
                'sku' => 'SMB-PS-002',
                'nama' => 'Pain au Chocolat Valrhona',
                'deskripsi' => 'Pastry renyah berlapis dengan batang cokelat hitam premium di bagian tengah yang meleleh hangat.',
                'harga_dasar' => 29000,
                'hpp' => 12800,
                'gambar_utama' => 'assets/images/menu/pain-au-chocolat.jpg',
                'galeri' => ['assets/images/menu/pain-au-chocolat.jpg', 'assets/images/menu/almond-croissant.jpg', 'assets/images/menu/es-kopi-susu-arenian.jpg'],
                'origin' => 'Bakehouse Sembada',
                'tingkat_sangrai' => 'Golden Baked',
                'catatan_rasa' => ['Dark Chocolate', 'Buttery Pastry'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => false,
                'unggulan' => false,
                'rating_rata' => 4.90,
                'jumlah_ulasan' => 74,
                'total_terjual' => 260,
                'resep' => [
                    [$bahanCroissant->id, 1],
                ],
            ],
        ];

        $katalogPdf = require database_path('data/menu_katalog.php');
        foreach ($daftarMenu as &$menuItem) {
            if (isset($katalogPdf['penyesuaian_eksisting'][$menuItem['sku']])) {
                $penyesuaian = $katalogPdf['penyesuaian_eksisting'][$menuItem['sku']];
                $menuItem = array_merge($menuItem, [
                    'nama' => $penyesuaian['nama'],
                    'harga_dasar' => $penyesuaian['harga_dasar'],
                    'hpp' => $penyesuaian['hpp'],
                    'deskripsi' => $penyesuaian['deskripsi'],
                    'bisa_kustom_minuman' => $penyesuaian['bisa_kustom_minuman'],
                ]);
            }
        }
        unset($menuItem);

        foreach ($katalogPdf['menu_baru'] as $idxBaru => $itemBaru) {
            $daftarMenu[] = [
                'kategori_id' => $kategoriMap[$itemBaru['kategori']],
                'sku' => $itemBaru['sku'],
                'nama' => $itemBaru['nama'],
                'deskripsi' => $itemBaru['deskripsi'],
                'harga_dasar' => $itemBaru['harga_dasar'],
                'hpp' => $itemBaru['hpp'],
                'gambar_utama' => $itemBaru['gambar_utama'],
                'galeri' => [$itemBaru['gambar_utama']],
                'origin' => $itemBaru['origin'],
                'tingkat_sangrai' => $itemBaru['tingkat_sangrai'],
                'catatan_rasa' => $itemBaru['catatan_rasa'],
                'bisa_gilingan' => false,
                'bisa_kustom_minuman' => $itemBaru['bisa_kustom_minuman'],
                'unggulan' => $itemBaru['unggulan'],
                'rating_rata' => 4.80,
                'jumlah_ulasan' => 15 + ($idxBaru % 35),
                'total_terjual' => 30 + (($idxBaru * 7) % 120),
                'resep' => [],
            ];
        }

        $produkTersimpan = [];
        $skuTanpaUpsize = ['SMB-NC-015', 'SMB-NC-016', 'SMB-NC-017', 'SMB-NC-018', 'SMB-NC-019', 'SMB-TP-001', 'SMB-TP-002', 'SMB-TP-003'];
        foreach ($daftarMenu as $menu) {
            $resepItems = $menu['resep'];
            unset($menu['resep']);

            $produk = Produk::query()->create(array_merge($menu, [
                'slug' => Str::slug($menu['nama']),
                'tersedia' => true,
            ]));

            if ($produk->bisa_gilingan) {
                VarianProduk::query()->create([
                    'produk_id' => $produk->id,
                    'nama' => 'Kemasan 250g',
                    'tipe' => 'ukuran',
                    'selisih_harga' => 0,
                    'default_dipilih' => true,
                ]);
                VarianProduk::query()->create([
                    'produk_id' => $produk->id,
                    'nama' => 'Kemasan 500g (Hemat)',
                    'tipe' => 'ukuran',
                    'selisih_harga' => 80000,
                    'default_dipilih' => false,
                ]);
            } else {
                VarianProduk::query()->create([
                    'produk_id' => $produk->id,
                    'nama' => 'Regular',
                    'tipe' => 'ukuran',
                    'selisih_harga' => 0,
                    'default_dipilih' => true,
                ]);
                if (!in_array($produk->sku, $skuTanpaUpsize, true)) {
                    VarianProduk::query()->create([
                        'produk_id' => $produk->id,
                        'nama' => 'Large (+Upsize)',
                        'tipe' => 'ukuran',
                        'selisih_harga' => 5000,
                        'default_dipilih' => false,
                    ]);
                }
            }

            foreach ($resepItems as [$idBahan, $takaran]) {
                Resep::query()->create([
                    'produk_id' => $produk->id,
                    'bahan_baku_id' => $idBahan,
                    'takaran' => $takaran,
                ]);
            }

            $produkTersimpan[] = $produk;
        }

        Modifier::query()->insert([
            ['id' => (string) Str::ulid(), 'grup' => 'gilingan', 'nama' => 'Biji Utuh (Whole Bean)', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'gilingan', 'nama' => 'Giling Kasar (Cold Brew / French Press)', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'gilingan', 'nama' => 'Giling Sedang (V60 / Drip)', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'gilingan', 'nama' => 'Giling Halus (Espresso / Tubruk)', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'susu', 'nama' => 'Fresh Milk Full Cream', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'susu', 'nama' => 'Oat Milk Premium', 'tambahan_harga' => 6000, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'es', 'nama' => 'Normal Ice', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'es', 'nama' => 'Less Ice', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'gula', 'nama' => 'Normal Aren', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => (string) Str::ulid(), 'grup' => 'gula', 'nama' => 'Less Sweet (50%)', 'tambahan_harga' => 0, 'aktif' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $voucherSembada = Voucher::query()->create([
            'kode' => 'SEMBADAHEMAT',
            'nama' => 'Potongan Spesial Rp 15.000',
            'deskripsi' => 'Nikmati potongan langsung Rp 15.000 untuk minimum transaksi Rp 65.000 di seluruh layanan.',
            'tipe_potongan' => 'nominal',
            'nilai_potongan' => 15000,
            'maks_potongan' => 15000,
            'min_belanja' => 65000,
            'kuota_total' => 200,
            'kuota_terpakai' => 12,
            'batas_per_user' => 3,
            'harga_tukar_poin' => 50,
            'berlaku_mulai' => now()->subDays(7),
            'berlaku_sampai' => now()->addMonths(3),
            'aktif' => true,
        ]);

        $voucherKopipagi = Voucher::query()->create([
            'kode' => 'NGOPIBARENG20',
            'nama' => 'Diskon 20% Menu Kopi & Matcha',
            'deskripsi' => 'Diskon 20% hingga Rp 25.000 dengan minimum belanja Rp 50.000.',
            'tipe_potongan' => 'persen',
            'nilai_potongan' => 20,
            'maks_potongan' => 25000,
            'min_belanja' => 50000,
            'kuota_total' => 150,
            'kuota_terpakai' => 8,
            'batas_per_user' => 2,
            'harga_tukar_poin' => 0,
            'berlaku_mulai' => now()->subDays(3),
            'berlaku_sampai' => now()->addMonths(2),
            'aktif' => true,
        ]);

        VoucherMember::query()->create([
            'user_id' => $rian->id,
            'voucher_id' => $voucherSembada->id,
            'status' => 'tersedia',
            'diklaim_pada' => now()->subDay(),
        ]);

        $mejaUtama = Meja::query()->first();
        $statusSiklus = [
            StatusPesanan::Selesai,
            StatusPesanan::Selesai,
            StatusPesanan::Diproses,
            StatusPesanan::SiapDiambil,
            StatusPesanan::Lunas,
            StatusPesanan::MenungguPembayaran,
        ];
        $layananSiklus = [LayananPesanan::DineIn, LayananPesanan::PickUp, LayananPesanan::Delivery];

        for ($idx = 1; $idx <= 12; $idx++) {
            $kodePesanan = CounterKode::buatKodeBerikutnya('SMB');
            $status = $statusSiklus[$idx % count($statusSiklus)];
            $layanan = $layananSiklus[$idx % count($layananSiklus)];
            $produkPilihan = $produkTersimpan[$idx % 3];
            $qty = ($idx % 2) + 1;
            $subtotal = $produkPilihan->harga_dasar * $qty;
            $pajak = (int) round($subtotal * 0.11);
            $biayaLayanan = 2000;
            $ongkir = $layanan === LayananPesanan::Delivery ? 8000 : 0;
            $totalAkhir = $subtotal + $pajak + $biayaLayanan + $ongkir;

            $waktuBuat = now()->subHours(24 - $idx);

            $pesanan = Pesanan::query()->create([
                'kode' => $kodePesanan,
                'user_id' => $rian->id,
                'outlet_id' => $outlet->id,
                'meja_id' => $layanan === LayananPesanan::DineIn ? $mejaUtama?->id : null,
                'alamat_id' => $layanan === LayananPesanan::Delivery ? $alamatRian->id : null,
                'nama_pemesan' => $rian->nama,
                'telepon_pemesan' => (string) $rian->telepon,
                'email_pemesan' => $rian->email,
                'jenis_layanan' => $layanan,
                'status' => $status,
                'metode_bayar' => MetodeBayar::Qris,
                'subtotal' => $subtotal,
                'diskon' => 0,
                'pajak' => $pajak,
                'biaya_layanan' => $biayaLayanan,
                'biaya_pengiriman' => $ongkir,
                'total_akhir' => $totalAkhir,
                'poin_didapat' => (int) floor($subtotal / 10000) * 2,
                'waktu_ambil' => 'Segera (15 Menit)',
                'alamat_pengiriman_snapshot' => $layanan === LayananPesanan::Delivery ? $alamatRian->alamat_lengkap : null,
                'catatan' => 'Es normal, sambal dipisah.',
                'stok_sudah_dipotong' => in_array($status, [StatusPesanan::Diproses, StatusPesanan::SiapDiambil, StatusPesanan::Selesai], true),
                'dibuat_pada' => $waktuBuat,
                'batas_bayar_pada' => $waktuBuat->copy()->addMinutes(15),
                'dibayar_pada' => $status !== StatusPesanan::MenungguPembayaran ? $waktuBuat->copy()->addMinutes(2) : null,
                'diproses_pada' => in_array($status, [StatusPesanan::Diproses, StatusPesanan::SiapDiambil, StatusPesanan::Selesai], true) ? $waktuBuat->copy()->addMinutes(4) : null,
                'siap_pada' => in_array($status, [StatusPesanan::SiapDiambil, StatusPesanan::Selesai], true) ? $waktuBuat->copy()->addMinutes(12) : null,
                'selesai_pada' => $status === StatusPesanan::Selesai ? now()->subMinutes(45) : null,
            ]);

            ItemPesanan::query()->create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $produkPilihan->id,
                'nama_produk_snapshot' => $produkPilihan->nama,
                'sku_snapshot' => $produkPilihan->sku,
                'nama_varian_snapshot' => 'Regular',
                'modifier_snapshot' => ['es' => 'Normal Ice', 'gula' => 'Normal Aren'],
                'qty' => $qty,
                'harga_satuan' => $produkPilihan->harga_dasar,
                'subtotal' => $subtotal,
            ]);

            Pembayaran::query()->create([
                'pesanan_id' => $pesanan->id,
                'referensi_eksternal' => 'QRIS-' . $kodePesanan,
                'provider' => 'fake',
                'metode' => 'qris',
                'status' => $status === StatusPesanan::MenungguPembayaran ? 'pending' : 'settlement',
                'nominal' => $totalAkhir,
                'qr_string' => '00020101021226660014ID.SEMBADA.QRIS5204581253033605802ID5920SEMBADA CAFFE EATERY6006SLEMAN',
                'kedaluwarsa_pada' => $waktuBuat->copy()->addMinutes(15),
                'dibayar_pada' => $status !== StatusPesanan::MenungguPembayaran ? $waktuBuat->copy()->addMinutes(2) : null,
            ]);

            RiwayatStatus::query()->create([
                'pesanan_id' => $pesanan->id,
                'status_lama' => null,
                'status_baru' => $status->value,
                'diubah_oleh' => $kasir->id,
                'catatan' => 'Status pesanan diinisialisasi sistem.',
                'waktu' => $waktuBuat,
            ]);

            if ($idx <= 3) {
                Ulasan::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $produkPilihan->id,
                    'user_id' => $rian->id,
                    'rating' => 5,
                    'komentar' => 'Rasa konsisten banget! Nasi kulitnya super renyah dan Kopi Arenian-nya pas manisnya.',
                ]);
            }
        }

        Notifikasi::query()->create([
            'user_id' => $rian->id,
            'kategori' => 'promo',
            'judul' => 'Selamat! Status Gold Member Anda Aktif',
            'pesan' => 'Nikmati perolehan poin 2x lipat untuk setiap transaksi di Sembada Caffe & Eatery.',
            'tautan' => '/akun/voucher',
        ]);

        PiutangB2b::query()->create([
            'nomor_invoice' => 'INV-B2B-2026-01',
            'nama_mitra' => 'Hotel Tentrem Yogyakarta (Catering Coffee Break)',
            'kontak_mitra' => 'finance@tentremhotel.com',
            'nominal' => 4850000,
            'jatuh_tempo' => now()->addDays(14)->toDateString(),
            'status' => 'belum_lunas',
            'keterangan' => 'Suplai 150 cup Kopi Arenian & Croissant Rapat Tahunan',
        ]);

        CatatanKeuangan::query()->create([
            'jenis' => 'pengeluaran',
            'kategori' => 'Bahan Baku & Roastery',
            'nominal' => 2450000,
            'tanggal' => now()->subDays(2)->toDateString(),
            'keterangan' => 'Restock Susu Segar Pasteurisasi & Biji Arabika Gayo',
            'dicatat_oleh' => $admin->id,
        ]);

        // Supplier Tambahan
        $supDairy = Supplier::query()->create([
            'kode' => 'SUP-002',
            'nama' => 'Java Farm Fresh Dairy',
            'kontak_person' => 'Budi Santoso',
            'telepon' => '081234567890',
            'email' => 'order@javafarmdairy.co.id',
            'alamat' => 'Sentra Peternakan Sapi Perah Kaliurang Km 21, Sleman',
        ]);

        // Purchase Orders
        $po1 = PurchaseOrder::query()->create([
            'nomor_po' => 'PO-2026-001',
            'supplier_id' => $supDairy->id,
            'dibuat_oleh' => $admin->id,
            'status' => 'diterima',
            'total_biaya' => 2450000,
            'catatan' => 'Restock susu segar pasteurisasi & cream mingguan outlet utama.',
            'diterima_pada' => now()->subDays(3),
        ]);

        ItemPo::query()->create([
            'purchase_order_id' => $po1->id,
            'bahan_baku_id' => $bahanSusuSegar->id,
            'jumlah_pesan' => 100000, // 100 Liter
            'jumlah_diterima' => 100000,
            'harga_satuan' => 24,
            'subtotal' => 2400000,
        ]);

        $po2 = PurchaseOrder::query()->create([
            'nomor_po' => 'PO-2026-002',
            'supplier_id' => $supDairy->id,
            'dibuat_oleh' => $admin->id,
            'status' => 'menunggu_persetujuan',
            'total_biaya' => 3850000,
            'catatan' => 'Pengadaan bahan baku specialty & dairy skala besar untuk lonjakan akhir pekan.',
            'diterima_pada' => null,
        ]);

        ItemPo::query()->create([
            'purchase_order_id' => $po2->id,
            'bahan_baku_id' => $bahanSusuSegar->id,
            'jumlah_pesan' => 150000,
            'jumlah_diterima' => 0,
            'harga_satuan' => 24,
            'subtotal' => 3600000,
        ]);

        // Pengajuan Approval Eksekutif (Owner Approval Center)
        PengajuanApproval::query()->create([
            'nomor_pengajuan' => 'APP-2026-001',
            'tipe' => 'purchase_order',
            'judul' => 'Persetujuan Purchase Order PO-2026-002 (Nominal > Rp 2.000.000)',
            'diajukan_oleh' => $admin->id,
            'referensi_tipe' => 'purchase_order',
            'referensi_id' => $po2->id,
            'nominal' => 3850000,
            'data_sebelum' => ['status' => 'draft'],
            'data_sesudah' => ['status' => 'disetujui'],
            'alasan' => 'Pengadaan stok bahan dairy & sirup untuk mengantisipasi reservasi group gathering akhir pekan.',
            'status' => 'menunggu',
        ]);

        PengajuanApproval::query()->create([
            'nomor_pengajuan' => 'APP-2026-002',
            'tipe' => 'harga_menu',
            'judul' => 'Penyesuaian Harga Jual V60 Single Origin Mandheling',
            'diajukan_oleh' => $admin->id,
            'referensi_tipe' => 'produk',
            'referensi_id' => Produk::query()->where('nama', 'like', '%V60%')->value('id') ?? $produkPilihan->id,
            'nominal' => 32000,
            'data_sebelum' => ['harga_dasar' => 28000],
            'data_sesudah' => ['harga_dasar' => 32000],
            'alasan' => 'Kenaikan harga beli green beans dari petani Mandheling sebesar 14% agar target gross margin 65% tetap terjaga.',
            'status' => 'menunggu',
        ]);

        // Mutasi Stok: Kerusakan / Waste & Selisih Opname
        MutasiStok::query()->create([
            'bahan_baku_id' => $bahanSusuSegar->id,
            'jenis' => 'waste',
            'jumlah' => -3000, // 3 liter rusak
            'stok_sebelum' => 41000,
            'stok_sesudah' => 38000,
            'referensi_tipe' => 'spill_log',
            'referensi_id' => 'WST-2026-01',
            'user_id' => $kasir->id,
            'keterangan' => 'Susu segar 3 botol kemasan sobek/pecah saat penurunan dari logistik supplier.',
            'waktu' => now()->subDays(2)->setHour(10)->setMinute(15),
        ]);

        MutasiStok::query()->create([
            'bahan_baku_id' => $bahanBijiArabika->id,
            'jenis' => 'selisih_kurang',
            'jumlah' => -350, // 350 gram
            'stok_sebelum' => 14850,
            'stok_sesudah' => 14500,
            'referensi_tipe' => 'stock_opname',
            'referensi_id' => 'OPN-2026-W1',
            'user_id' => $admin->id,
            'keterangan' => 'Selisih penyesuaian stok opname mingguan dan purging kalibrasi mesin grinder espresso.',
            'waktu' => now()->subDay()->setHour(22)->setMinute(30),
        ]);

        // Pesanan Dibatalkan (Void / Refund) untuk Log Fraud Prevention
        $pesananBatal = Pesanan::query()->create([
            'kode' => 'ORD-SB-VOID-01',
            'user_id' => $rian->id,
            'outlet_id' => $outlet->id,
            'meja_id' => $mejaUtama?->id,
            'kasir_id' => $kasir->id,
            'nama_pemesan' => 'Rian Pratama',
            'telepon_pemesan' => (string) $rian->telepon,
            'jenis_layanan' => LayananPesanan::DineIn,
            'status' => StatusPesanan::Dibatalkan,
            'metode_bayar' => MetodeBayar::Qris,
            'subtotal' => 65000,
            'diskon' => 0,
            'pajak' => 6500,
            'biaya_layanan' => 0,
            'biaya_pengiriman' => 0,
            'total_akhir' => 71500,
            'poin_didapat' => 0,
            'catatan' => 'Pelanggan salah memilih pesanan dan meminta pembatalan segera setelah submit POS.',
            'stok_sudah_dipotong' => false,
            'dibuat_pada' => now()->subDay()->setHour(14)->setMinute(10),
            'dibatalkan_pada' => now()->subDay()->setHour(14)->setMinute(15),
        ]);

        ItemPesanan::query()->create([
            'pesanan_id' => $pesananBatal->id,
            'produk_id' => $produkPilihan->id,
            'nama_produk_snapshot' => $produkPilihan->nama,
            'sku_snapshot' => $produkPilihan->sku,
            'nama_varian_snapshot' => 'Regular',
            'qty' => 2,
            'harga_satuan' => $produkPilihan->harga_dasar,
            'subtotal' => 65000,
        ]);

        RiwayatStatus::query()->create([
            'pesanan_id' => $pesananBatal->id,
            'status_lama' => StatusPesanan::MenungguPembayaran->value,
            'status_baru' => StatusPesanan::Dibatalkan->value,
            'diubah_oleh' => $kasir->id,
            'catatan' => 'Void transaksi atas permintaan pelanggan (Refund QRIS diproses).',
            'waktu' => now()->subDay()->setHour(14)->setMinute(15),
        ]);

        // Rekonsiliasi Shift Kasir
        ShiftKasir::query()->create([
            'kasir_id' => $kasir->id,
            'outlet_id' => $outlet->id,
            'nama_shift' => 'Shift Pagi (07:00 - 15:00)',
            'waktu_buka' => now()->subDays(2)->setHour(7)->setMinute(0),
            'waktu_tutup' => now()->subDays(2)->setHour(15)->setMinute(10),
            'modal_awal' => 300000,
            'total_penjualan_sistem' => 750000,
            'total_tunai_sistem' => 280000,
            'total_qris_sistem' => 470000,
            'uang_fisik_disetor' => 280000,
            'selisih' => 0,
            'status' => 'diverifikasi',
            'catatan' => 'Shift berjalan lancar, seluruh pembayaran QRIS dan fisik sesuai pembukuan.',
        ]);

        ShiftKasir::query()->create([
            'kasir_id' => $kasir->id,
            'outlet_id' => $outlet->id,
            'nama_shift' => 'Shift Sore (15:00 - 23:00)',
            'waktu_buka' => now()->subDay()->setHour(15)->setMinute(0),
            'waktu_tutup' => now()->subDay()->setHour(23)->setMinute(15),
            'modal_awal' => 300000,
            'total_penjualan_sistem' => 920000,
            'total_tunai_sistem' => 380000,
            'total_qris_sistem' => 540000,
            'uang_fisik_disetor' => 365000,
            'selisih' => -15000, // Selisih minus highlight merah!
            'status' => 'ditutup',
            'catatan' => 'Terjadi selisih minus Rp 15.000 saat jam sibuk malam karena kesalahan input uang kembalian pelanggan.',
        ]);

        $shiftAktif = ShiftKasir::query()->create([
            'kasir_id' => $kasir->id,
            'outlet_id' => $outlet->id,
            'nama_shift' => 'Shift Pagi · Nadia',
            'waktu_buka' => now()->setTime(8, 0),
            'waktu_tutup' => null,
            'modal_awal' => 500000,
            'total_penjualan_sistem' => 2048200,
            'total_tunai_sistem' => 745800,
            'total_qris_sistem' => 986700,
            'uang_fisik_disetor' => 0,
            'selisih' => 0,
            'status' => 'buka',
            'catatan' => 'Shift aktif berjalan lancar.',
        ]);

        MutasiKas::query()->create([
            'shift_kasir_id' => $shiftAktif->id,
            'kasir_id' => $kasir->id,
            'jenis' => 'masuk',
            'kategori' => 'Modal awal · Buka shift',
            'nominal' => 500000,
            'keterangan' => 'Kas awal laci kasir terminal 01',
            'created_at' => now()->setTime(8, 0),
        ]);

        MutasiKas::query()->create([
            'shift_kasir_id' => $shiftAktif->id,
            'kasir_id' => $kasir->id,
            'jenis' => 'masuk',
            'kategori' => 'Kas masuk · Tambahan pecahan',
            'nominal' => 100000,
            'keterangan' => 'Tukar uang pecahan kecil Rp 5.000 dan Rp 10.000',
            'created_at' => now()->setTime(8, 30),
        ]);

        MutasiKas::query()->create([
            'shift_kasir_id' => $shiftAktif->id,
            'kasir_id' => $kasir->id,
            'jenis' => 'keluar',
            'kategori' => 'Kas keluar · Beli es batu',
            'nominal' => 50000,
            'keterangan' => 'Beli 2 karung kristal es batu darurat',
            'created_at' => now()->setTime(9, 10),
        ]);
    }
}
