<?php

declare(strict_types=1);

namespace App\Services\Stok;

use App\Events\StokKritisTerdeteksi;
use App\Models\BahanBaku;
use App\Models\MutasiStok;
use App\Models\Pesanan;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;

class KurangiStokDariResep
{
    public function eksekusiUntukPesanan(Pesanan $pesanan): void
    {
        if ($pesanan->stok_sudah_dipotong) {
            return;
        }

        DB::transaction(function () use ($pesanan): void {
            $pesananLock = Pesanan::query()->with('items')->lockForUpdate()->findOrFail($pesanan->id);
            if ($pesananLock->stok_sudah_dipotong) {
                return;
            }

            $kebutuhanPerBahan = [];
            foreach ($pesananLock->items as $item) {
                $resepList = Resep::query()->where('produk_id', $item->produk_id)->get();
                foreach ($resepList as $resep) {
                    $idBahan = $resep->bahan_baku_id;
                    $kebutuhanPerBahan[$idBahan] = ($kebutuhanPerBahan[$idBahan] ?? 0.0) + ((float) $resep->takaran * (int) $item->qty);
                }

                $item->produk()->increment('total_terjual', (int) $item->qty);
            }

            foreach ($kebutuhanPerBahan as $bahanBakuId => $jumlahPotong) {
                $bahan = BahanBaku::query()->lockForUpdate()->find($bahanBakuId);
                if ($bahan === null) {
                    continue;
                }

                $stokSebelum = (float) $bahan->stok_saat_ini;
                $stokSesudah = max(0.0, round($stokSebelum - $jumlahPotong, 2));

                $bahan->update(['stok_saat_ini' => $stokSesudah]);

                MutasiStok::query()->create([
                    'bahan_baku_id' => $bahan->id,
                    'jenis' => 'keluar_resep',
                    'jumlah' => -$jumlahPotong,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'referensi_tipe' => 'pesanan',
                    'referensi_id' => $pesananLock->id,
                    'user_id' => auth()->id(),
                    'keterangan' => "Pemakaian resep otomatis untuk pesanan {$pesananLock->kode}",
                    'waktu' => now(),
                ]);

                if ($bahan->apakahKritis()) {
                    event(new StokKritisTerdeteksi($bahan));
                }
            }

            $pesananLock->update(['stok_sudah_dipotong' => true]);
        });
    }
}
