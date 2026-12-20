<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\BukuPoin;
use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class KedaluwarsaPoinJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(): void
    {
        $barisKedaluwarsa = BukuPoin::query()
            ->where('jenis', 'perolehan')
            ->whereNotNull('kedaluwarsa_pada')
            ->where('kedaluwarsa_pada', '<', now())
            ->get();

        foreach ($barisKedaluwarsa as $entri) {
            DB::transaction(function () use ($entri): void {
                $member = Member::query()->lockForUpdate()->find($entri->member_id);
                if ($member === null || (int) $member->poin_aktif <= 0) {
                    $entri->update(['kedaluwarsa_pada' => null]);
                    return;
                }

                $potong = min((int) $member->poin_aktif, (int) $entri->jumlah);
                if ($potong > 0) {
                    $saldoBaru = (int) $member->poin_aktif - $potong;
                    $member->update(['poin_aktif' => $saldoBaru]);

                    BukuPoin::query()->create([
                        'member_id' => $member->id,
                        'jenis' => 'kedaluwarsa',
                        'jumlah' => -$potong,
                        'saldo_akhir' => $saldoBaru,
                        'keterangan' => 'Kedaluwarsa poin otomatis (masa aktif 12 bulan berakhir)',
                        'waktu' => now(),
                    ]);
                }

                $entri->update(['kedaluwarsa_pada' => null]);
            });
        }
    }
}
