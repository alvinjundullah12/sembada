<?php

declare(strict_types=1);

namespace App\Services\Laporan;

use App\Enums\StatusPesanan;
use App\Models\Member;
use App\Models\Pesanan;

class Analitik
{
    public function dapatkanAnalitikLengkap(): array
    {
        $pesananList = Pesanan::query()
            ->whereNotIn('status', [StatusPesanan::Dibatalkan->value, StatusPesanan::Kedaluwarsa->value])
            ->get(['id', 'user_id', 'dibuat_pada']);

        $heatmap = [];
        for ($hari = 1; $hari <= 7; $hari++) {
            for ($jam = 13; $jam <= 22; $jam++) {
                $heatmap[$hari][$jam] = 0;
            }
        }

        foreach ($pesananList as $pesanan) {
            if (!$pesanan->dibuat_pada) {
                continue;
            }
            $waktuWib = $pesanan->dibuat_pada->copy()->timezone('Asia/Jakarta');
            $hariIso = (int) $waktuWib->dayOfWeekIso;
            $jamWib = (int) $waktuWib->format('G');
            if (isset($heatmap[$hariIso][$jamWib])) {
                $heatmap[$hariIso][$jamWib]++;
            }
        }

        $kelompokUser = $pesananList->whereNotNull('user_id')->groupBy('user_id');
        $totalUserTransaksi = $kelompokUser->count();
        $userBerulang = $kelompokUser->filter(fn ($grup) => $grup->count() > 1)->count();
        $retensiPersen = $totalUserTransaksi > 0
            ? round(($userBerulang / $totalUserTransaksi) * 100, 1)
            : 0.0;

        $distribusiTier = [
            'bronze' => Member::where('tier', 'bronze')->count(),
            'silver' => Member::where('tier', 'silver')->count(),
            'gold' => Member::where('tier', 'gold')->count(),
        ];

        return [
            'heatmap' => $heatmap,
            'retensi_persen' => $retensiPersen,
            'distribusi_tier' => $distribusiTier,
        ];
    }
}
