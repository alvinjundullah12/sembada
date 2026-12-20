<?php

declare(strict_types=1);

namespace App\Services\Laporan;

use App\Enums\StatusPesanan;
use App\Models\CatatanKeuangan;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use App\Models\PiutangB2b;
use Illuminate\Support\Carbon;

class Keuangan
{
    public function hitungLabaRugi(Carbon $mulaiWib, Carbon $selesaiWib): array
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

        $pesananQuery = Pesanan::query()
            ->whereIn('status', $statusValid)
            ->whereBetween('dibuat_pada', [$mulaiUtc, $selesaiUtc]);

        $pendapatanKotor = (int) (clone $pesananQuery)->sum('total_akhir');
        $totalDiskon = (int) (clone $pesananQuery)->sum('diskon');
        $totalPajak = (int) (clone $pesananQuery)->sum('pajak');

        $items = ItemPesanan::with('produk')
            ->whereHas('pesanan', function ($q) use ($statusValid, $mulaiUtc, $selesaiUtc): void {
                $q->whereIn('status', $statusValid)
                    ->whereBetween('dibuat_pada', [$mulaiUtc, $selesaiUtc]);
            })
            ->get();

        $hppEstimasi = 0;
        foreach ($items as $item) {
            $hppSatuan = $item->produk ? (int) $item->produk->hpp : (int) round($item->harga_satuan * 0.38);
            $hppEstimasi += $hppSatuan * (int) $item->qty;
        }

        $biayaOperasional = (int) CatatanKeuangan::query()
            ->where('jenis', 'pengeluaran')
            ->whereBetween('tanggal', [$mulaiWib->toDateString(), $selesaiWib->toDateString()])
            ->sum('nominal');

        $labaKotor = $pendapatanKotor - $totalPajak - $hppEstimasi;
        $labaBersih = $labaKotor - $biayaOperasional;

        $totalPiutang = (int) PiutangB2b::query()
            ->where('status', 'belum_lunas')
            ->sum('nominal');

        return [
            'pendapatan_kotor' => $pendapatanKotor,
            'total_diskon' => $totalDiskon,
            'total_pajak' => $totalPajak,
            'hpp_estimasi' => $hppEstimasi,
            'biaya_operasional' => $biayaOperasional,
            'laba_kotor' => $labaKotor,
            'laba_bersih' => $labaBersih,
            'total_piutang_b2b' => $totalPiutang,
        ];
    }
}
