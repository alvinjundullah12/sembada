<?php

declare(strict_types=1);

namespace App\Services\Stok;

use App\Events\StokKritisTerdeteksi;
use App\Models\AuditLog;
use App\Models\BahanBaku;
use App\Models\MutasiStok;
use Illuminate\Support\Facades\DB;

class OpnameService
{
    public function sesuaikanStokFisik(BahanBaku $bahanBaku, float $stokFisikAktual, string $alasan): MutasiStok
    {
        return DB::transaction(function () use ($bahanBaku, $stokFisikAktual, $alasan): MutasiStok {
            $bahanLock = BahanBaku::query()->lockForUpdate()->findOrFail($bahanBaku->id);
            $sebelum = (float) $bahanLock->stok_saat_ini;
            $sesudah = max(0.0, round($stokFisikAktual, 2));
            $selisih = round($sesudah - $sebelum, 2);

            $bahanLock->update(['stok_saat_ini' => $sesudah]);

            $mutasi = MutasiStok::query()->create([
                'bahan_baku_id' => $bahanLock->id,
                'jenis' => 'opname',
                'jumlah' => $selisih,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'referensi_tipe' => 'opname_manual',
                'user_id' => auth()->id(),
                'keterangan' => $alasan,
                'waktu' => now(),
            ]);

            AuditLog::catat(
                aksi: 'opname_stok',
                objekTipe: 'bahan_baku',
                objekId: $bahanLock->id,
                sebelum: ['stok_saat_ini' => $sebelum],
                sesudah: ['stok_saat_ini' => $sesudah, 'selisih' => $selisih],
                alasan: $alasan
            );

            if ($bahanLock->apakahKritis()) {
                event(new StokKritisTerdeteksi($bahanLock));
            }

            return $mutasi;
        });
    }
}
