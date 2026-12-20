<?php

declare(strict_types=1);

namespace App\Services\Loyalitas;

use App\Enums\TierMember;
use App\Models\BukuPoin;
use App\Models\Member;
use App\Models\Pesanan;
use App\Models\Voucher;
use App\Models\VoucherMember;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoyalitasService
{
    public function catatPoinTertahanSaatLunas(Pesanan $pesanan): void
    {
        if ($pesanan->user_id === null || $pesanan->poin_didapat <= 0) {
            return;
        }

        $member = Member::query()->where('user_id', $pesanan->user_id)->lockForUpdate()->first();
        if ($member === null) {
            return;
        }

        $member->increment('poin_tertahan', (int) $pesanan->poin_didapat);
    }

    public function aktifkanPoinSaatPesananSelesai(Pesanan $pesanan): void
    {
        if ($pesanan->user_id === null) {
            return;
        }

        DB::transaction(function () use ($pesanan): void {
            $member = Member::query()->where('user_id', $pesanan->user_id)->lockForUpdate()->first();
            if ($member === null) {
                return;
            }

            $sudahDicatat = BukuPoin::query()
                ->where('member_id', $member->id)
                ->where('pesanan_id', $pesanan->id)
                ->where('jenis', 'perolehan')
                ->exists();

            if ($sudahDicatat) {
                return;
            }

            $poin = (int) $pesanan->poin_didapat;
            $poinTertahanBaru = max(0, (int) $member->poin_tertahan - $poin);
            $poinAktifBaru = (int) $member->poin_aktif + $poin;
            $poin12BulanBaru = (int) $member->poin_12_bulan + $poin;

            $tierBaru = TierMember::dariPoin12Bulan($poin12BulanBaru);

            $member->update([
                'poin_tertahan' => $poinTertahanBaru,
                'poin_aktif' => $poinAktifBaru,
                'poin_12_bulan' => $poin12BulanBaru,
                'total_belanja_rupiah' => (int) $member->total_belanja_rupiah + (int) $pesanan->total_akhir,
                'frekuensi_transaksi' => (int) $member->frekuensi_transaksi + 1,
                'tier' => $tierBaru,
                'terakhir_transaksi_pada' => now(),
            ]);

            if ($poin > 0) {
                BukuPoin::query()->create([
                    'member_id' => $member->id,
                    'pesanan_id' => $pesanan->id,
                    'jenis' => 'perolehan',
                    'jumlah' => $poin,
                    'saldo_akhir' => $poinAktifBaru,
                    'keterangan' => "Perolehan poin dari pesanan {$pesanan->kode}",
                    'kedaluwarsa_pada' => now()->addMonths((int) config('sembada.loyalitas.masa_berlaku_bulan', 12)),
                    'waktu' => now(),
                ]);
            }
        });
    }

    public function batalkanPoinTertahan(Pesanan $pesanan): void
    {
        if ($pesanan->user_id === null || $pesanan->poin_didapat <= 0) {
            return;
        }

        $member = Member::query()->where('user_id', $pesanan->user_id)->lockForUpdate()->first();
        if ($member === null) {
            return;
        }

        $member->update([
            'poin_tertahan' => max(0, (int) $member->poin_tertahan - (int) $pesanan->poin_didapat),
        ]);
    }

    public function tukarPoinDenganVoucher(Member $member, Voucher $voucher): VoucherMember
    {
        return DB::transaction(function () use ($member, $voucher): VoucherMember {
            $memberLock = Member::query()->where('id', $member->id)->lockForUpdate()->firstOrFail();
            $hargaPoin = (int) $voucher->harga_tukar_poin;

            if ($hargaPoin <= 0) {
                throw ValidationException::withMessages(['poin' => 'Voucher ini tidak dapat ditukar dengan poin.']);
            }

            if ((int) $memberLock->poin_aktif < $hargaPoin) {
                throw ValidationException::withMessages([
                    'poin' => "Saldo poin aktif Anda ({$memberLock->poin_aktif} poin) belum mencukupi untuk menukar voucher ini ({$hargaPoin} poin).",
                ]);
            }

            $saldoBaru = (int) $memberLock->poin_aktif - $hargaPoin;
            $memberLock->update(['poin_aktif' => $saldoBaru]);

            BukuPoin::query()->create([
                'member_id' => $memberLock->id,
                'jenis' => 'penukaran',
                'jumlah' => -$hargaPoin,
                'saldo_akhir' => $saldoBaru,
                'keterangan' => "Penukaran {$hargaPoin} poin ke voucher {$voucher->kode}",
                'waktu' => now(),
            ]);

            return VoucherMember::query()->create([
                'user_id' => $memberLock->user_id,
                'voucher_id' => $voucher->id,
                'status' => 'tersedia',
                'diklaim_pada' => now(),
            ]);
        });
    }

    public function evaluasiTierSeluruhMember(): int
    {
        $batasWaktu = now()->subMonths(12);
        $jumlahDiperbarui = 0;

        Member::query()->chunkById(100, function ($daftarMember) use ($batasWaktu, &$jumlahDiperbarui): void {
            foreach ($daftarMember as $member) {
                $totalPoin12Bulan = (int) BukuPoin::query()
                    ->where('member_id', $member->id)
                    ->where('jenis', 'perolehan')
                    ->where('waktu', '>=', $batasWaktu)
                    ->sum('jumlah');

                $tierSeharusnya = TierMember::dariPoin12Bulan($totalPoin12Bulan);

                if ($member->tier !== $tierSeharusnya || (int) $member->poin_12_bulan !== $totalPoin12Bulan) {
                    $member->update([
                        'poin_12_bulan' => $totalPoin12Bulan,
                        'tier' => $tierSeharusnya,
                    ]);
                    $jumlahDiperbarui++;
                }
            }
        });

        return $jumlahDiperbarui;
    }
}
