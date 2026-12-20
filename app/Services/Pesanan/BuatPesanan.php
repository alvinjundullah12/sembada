<?php

declare(strict_types=1);

namespace App\Services\Pesanan;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Models\Alamat;
use App\Models\CounterKode;
use App\Models\ItemPesanan;
use App\Models\Keranjang;
use App\Models\Meja;
use App\Models\Outlet;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\RiwayatStatus;
use App\Models\User;
use App\Models\VoucherMember;
use App\Models\ZonaPengiriman;
use App\Services\Loyalitas\VoucherService;
use App\Services\Pembayaran\PaymentGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BuatPesanan
{
    public function __construct(
        private readonly HitungTotal $hitungTotal,
        private readonly VoucherService $voucherService,
        private readonly PaymentGateway $paymentGateway,
    ) {}

    public function dariKeranjang(Keranjang $keranjang, array $dataCheckout, ?User $user = null): Pesanan
    {
        $keranjang->load(['items.produk', 'items.varian', 'voucher']);

        if ($keranjang->items->isEmpty()) {
            throw ValidationException::withMessages([
                'keranjang' => 'Keranjang belanja Anda masih kosong.',
            ]);
        }

        $jenisLayanan = LayananPesanan::from((string) ($dataCheckout['jenis_layanan'] ?? $keranjang->jenis_layanan));
        $metodeBayar = MetodeBayar::from((string) $dataCheckout['metode_bayar']);

        if (!$metodeBayar->bolehUntukLayanan($jenisLayanan)) {
            throw ValidationException::withMessages([
                'metode_bayar' => 'Metode Bayar di Kasir tidak tersedia untuk layanan Delivery.',
            ]);
        }

        return DB::transaction(function () use ($keranjang, $dataCheckout, $user, $jenisLayanan, $metodeBayar): Pesanan {
            $subtotalProduk = 0;

            foreach ($keranjang->items as $item) {
                $produk = $item->produk()->lockForUpdate()->first();
                if ($produk === null || !$produk->stokResepMencukupi((int) $item->qty)) {
                    throw ValidationException::withMessages([
                        'stok' => "Maaf, stok untuk menu '{$item->produk?->nama}' baru saja habis atau tidak mencukupi.",
                    ]);
                }
                $subtotalProduk += $item->subtotal();
            }

            $mejaId = null;
            $alamatId = null;
            $alamatSnapshot = null;
            $ongkosKirim = 0;
            $jarakKm = 0.0;

            // Setiap pelanggan otomatis terdaftar sebagai member
            if ($user === null && !empty($dataCheckout['telepon_pemesan'])) {
                $telp = (string) $dataCheckout['telepon_pemesan'];
                $telpClean = preg_replace('/\D+/', '', $telp);
                $user = User::query()
                    ->where('telepon', $telp)
                    ->orWhere('telepon', $telpClean)
                    ->first();

                if ($user === null && !empty($dataCheckout['email_pemesan'])) {
                    $user = User::query()->where('email', $dataCheckout['email_pemesan'])->first();
                }

                if ($user === null) {
                    $namaPola = trim((string) ($dataCheckout['nama_pemesan'] ?? 'Pelanggan Sembada'));
                    $slugNama = \Illuminate\Support\Str::slug($namaPola) ?: 'pelanggan';
                    $emailOtomatis = !empty($dataCheckout['email_pemesan'])
                        ? $dataCheckout['email_pemesan']
                        : ($telpClean ? "member.{$telpClean}@sembada.local" : "member.{$slugNama}." . uniqid() . "@sembada.local");

                    $user = User::query()->create([
                        'nama' => $namaPola,
                        'email' => $emailOtomatis,
                        'telepon' => $telp,
                        'password' => \Illuminate\Support\Facades\Hash::make('sembada12345'),
                        'peran' => \App\Enums\Peran::Pelanggan,
                    ]);
                }
            }

            if ($user !== null) {
                \App\Models\Member::buatUntukUser($user);
            }

            if ($jenisLayanan === LayananPesanan::DineIn) {
                $meja = isset($dataCheckout['meja_id']) ? Meja::query()->find($dataCheckout['meja_id']) : null;
                if ($meja === null) {
                    throw ValidationException::withMessages(['meja_id' => 'Silakan pilih nomor meja untuk layanan Dine-In.']);
                }
                $mejaId = $meja->id;
            }

            if ($jenisLayanan === LayananPesanan::Delivery) {
                $alamat = isset($dataCheckout['alamat_id']) ? Alamat::query()->find($dataCheckout['alamat_id']) : null;
                if ($alamat !== null) {
                    $alamatId = $alamat->id;
                    $alamatSnapshot = "{$alamat->nama_penerima} ({$alamat->telepon_penerima}) - {$alamat->alamat_lengkap}, {$alamat->kecamatan}, {$alamat->kota}";
                    $jarakKm = (float) $alamat->estimasi_jarak_km;
                } else {
                    $alamatManual = trim((string) ($dataCheckout['alamat_manual'] ?? ''));
                    if ($alamatManual === '') {
                        throw ValidationException::withMessages(['alamat' => 'Alamat pengiriman wajib diisi untuk layanan Delivery.']);
                    }
                    $alamatSnapshot = $alamatManual;
                    $jarakKm = (float) ($dataCheckout['jarak_km'] ?? 3.0);
                }

                $ongkosKirim = ZonaPengiriman::hitungOngkirUntukJarak($jarakKm);
            }

            $diskonVoucher = 0;
            $voucherId = null;

            if (!empty($dataCheckout['kode_voucher'])) {
                $voucher = $this->voucherService->validasiKode((string) $dataCheckout['kode_voucher'], $subtotalProduk, $user);
                $diskonVoucher = $voucher->hitungPotongan($subtotalProduk);
                $voucherId = $voucher->id;
                $voucher->increment('kuota_terpakai');

                if ($user !== null) {
                    VoucherMember::query()->updateOrCreate(
                        ['user_id' => $user->id, 'voucher_id' => $voucher->id, 'status' => 'tersedia'],
                        ['status' => 'terpakai', 'dipakai_pada' => now()]
                    );
                }
            } elseif ($keranjang->voucher && $keranjang->voucher->masihBerlaku()) {
                $voucher = $this->voucherService->validasiKode((string) $keranjang->voucher->kode, $subtotalProduk, $user);
                $diskonVoucher = $voucher->hitungPotongan($subtotalProduk);
                $voucherId = $voucher->id;
                $voucher->increment('kuota_terpakai');

                if ($user !== null) {
                    VoucherMember::query()->updateOrCreate(
                        ['user_id' => $user->id, 'voucher_id' => $voucher->id, 'status' => 'tersedia'],
                        ['status' => 'terpakai', 'dipakai_pada' => now()]
                    );
                }
            }

            $rincianHarga = $this->hitungTotal->hitung(
                subtotalProduk: $subtotalProduk,
                jenisLayanan: $jenisLayanan,
                diskonVoucher: $diskonVoucher,
                ongkosKirim: $ongkosKirim,
                tierMember: $user?->member?->tier
            );

            $kodePesanan = CounterKode::buatKodeBerikutnya('SMB');
            $outletUtama = isset($dataCheckout['outlet_id'])
                ? (Outlet::query()->find($dataCheckout['outlet_id']) ?? Outlet::query()->where('utama', true)->first())
                : Outlet::query()->where('utama', true)->first();
            $batasBayarMenit = (int) config('sembada.batas_bayar_menit', 15);

            $pesanan = Pesanan::query()->create([
                'kode' => $kodePesanan,
                'user_id' => $user?->id,
                'outlet_id' => $outletUtama?->id,
                'meja_id' => $mejaId,
                'alamat_id' => $alamatId,
                'voucher_id' => $voucherId,
                'nama_pemesan' => (string) $dataCheckout['nama_pemesan'],
                'telepon_pemesan' => (string) $dataCheckout['telepon_pemesan'],
                'email_pemesan' => $dataCheckout['email_pemesan'] ?? $user?->email,
                'jenis_layanan' => $jenisLayanan,
                'status' => StatusPesanan::MenungguPembayaran,
                'metode_bayar' => $metodeBayar,
                'subtotal' => $rincianHarga['subtotal'],
                'diskon' => $rincianHarga['diskon'],
                'pajak' => $rincianHarga['pajak'],
                'biaya_layanan' => $rincianHarga['biaya_layanan'],
                'biaya_pengiriman' => $rincianHarga['biaya_pengiriman'],
                'total_akhir' => $rincianHarga['total_akhir'],
                'poin_didapat' => $rincianHarga['poin_didapat'],
                'waktu_ambil' => $dataCheckout['waktu_ambil'] ?? 'Segera (15-20 Menit)',
                'alamat_pengiriman_snapshot' => $alamatSnapshot,
                'catatan' => $dataCheckout['catatan'] ?? $keranjang->catatan_pesanan,
                'dibuat_pada' => now(),
                'batas_bayar_pada' => now()->addMinutes($batasBayarMenit),
            ]);

            foreach ($keranjang->items as $item) {
                ItemPesanan::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $item->produk_id,
                    'nama_produk_snapshot' => $item->produk->nama,
                    'sku_snapshot' => $item->produk->sku,
                    'nama_varian_snapshot' => $item->varian?->nama,
                    'modifier_snapshot' => $item->opsi_kustom,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->harga_satuan,
                    'subtotal' => $item->subtotal(),
                    'catatan_item' => $item->catatan_item,
                ]);
            }

            RiwayatStatus::query()->create([
                'pesanan_id' => $pesanan->id,
                'status_lama' => null,
                'status_baru' => StatusPesanan::MenungguPembayaran->value,
                'diubah_oleh' => $user?->id,
                'catatan' => 'Pesanan berhasil dibuat oleh pelanggan, menunggu pembayaran.',
                'waktu' => now(),
            ]);

            if ($jenisLayanan === LayananPesanan::Delivery) {
                Pengiriman::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'status' => 'menunggu_kurir',
                    'jarak_km' => $jarakKm,
                    'biaya' => $ongkosKirim,
                    'estimasi_menit' => 30,
                ]);
            }

            $this->paymentGateway->buatTagihan($pesanan);

            $keranjang->items()->delete();
            $keranjang->update(['voucher_id' => null, 'catatan_pesanan' => null]);

            return $pesanan->load(['items', 'pembayaran', 'meja', 'pengiriman']);
        });
    }
}
