<?php

declare(strict_types=1);

namespace App\Services\Laporan;

use App\Enums\LayananPesanan;
use App\Enums\StatusPesanan;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Penjualan
{
    public function ringkasan(Carbon $mulaiWib, Carbon $selesaiWib): array
    {
        $mulaiUtc = $mulaiWib->copy()->timezone('UTC');
        $selesaiUtc = $selesaiWib->copy()->timezone('UTC');

        $statusValid = [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Dikirim->value,
            StatusPesanan::Selesai->value,
        ];

        $kueriDasar = Pesanan::query()
            ->whereIn('status', $statusValid)
            ->whereBetween('dibuat_pada', [$mulaiUtc, $selesaiUtc]);

        $totalPendapatan = (int) (clone $kueriDasar)->sum('total_akhir');
        $jumlahPesanan = (int) (clone $kueriDasar)->count();
        $aov = $jumlahPesanan > 0 ? (int) round($totalPendapatan / $jumlahPesanan) : 0;

        $perLayanan = [];
        foreach (LayananPesanan::cases() as $layanan) {
            $perLayanan[$layanan->value] = (int) (clone $kueriDasar)
                ->where('jenis_layanan', $layanan->value)
                ->count();
        }

        $menuTerlaris = ItemPesanan::query()
            ->select('produk_id', 'nama_produk_snapshot', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_omzet'))
            ->whereHas('pesanan', function ($q) use ($statusValid, $mulaiUtc, $selesaiUtc): void {
                $q->whereIn('status', $statusValid)
                    ->whereBetween('dibuat_pada', [$mulaiUtc, $selesaiUtc]);
            })
            ->groupBy('produk_id', 'nama_produk_snapshot')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return [
            'total_pendapatan' => $totalPendapatan,
            'jumlah_pesanan' => $jumlahPesanan,
            'rata_rata_nilai_pesanan' => $aov,
            'per_layanan' => $perLayanan,
            'menu_terlaris' => $menuTerlaris,
        ];
    }
}
