<?php

declare(strict_types=1);

namespace App\Services\Pesanan;

use App\Enums\StatusPesanan;
use App\Events\StatusPesananBerubah;
use App\Models\AuditLog;
use App\Models\Pesanan;
use App\Models\RiwayatStatus;
use App\Services\Loyalitas\LoyalitasService;
use App\Services\Stok\KurangiStokDariResep;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UbahStatusPesanan
{
    public function __construct(
        private readonly KurangiStokDariResep $kurangiStokDariResep,
        private readonly LoyalitasService $loyalitasService,
    ) {}

    public function eksekusi(
        Pesanan $pesanan,
        StatusPesanan $statusBaru,
        ?string $catatan = null,
        ?string $diubahOlehUserId = null,
        bool $paksaTransisi = false
    ): Pesanan {
        return DB::transaction(function () use ($pesanan, $statusBaru, $catatan, $diubahOlehUserId, $paksaTransisi): Pesanan {
            $pesananLock = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id);
            $statusLama = $pesananLock->status;

            if ($statusLama === $statusBaru) {
                return $pesananLock;
            }

            if (!$paksaTransisi && !$statusLama->bolehTransisiKe($statusBaru, $pesananLock->jenis_layanan)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status dari '{$statusLama->label()}' ke '{$statusBaru->label()}' tidak diizinkan untuk layanan {$pesananLock->jenis_layanan->label()}.",
                ]);
            }

            $kolomTimestamp = match ($statusBaru) {
                StatusPesanan::Lunas => ['dibayar_pada' => $pesananLock->dibayar_pada ?? now()],
                StatusPesanan::Diproses => ['diproses_pada' => now()],
                StatusPesanan::SiapDiambil => ['siap_pada' => now()],
                StatusPesanan::Dikirim => ['dikirim_pada' => now()],
                StatusPesanan::Selesai => ['selesai_pada' => now()],
                StatusPesanan::Dibatalkan, StatusPesanan::Kedaluwarsa => ['dibatalkan_pada' => now()],
                default => [],
            };

            $pesananLock->update(array_merge(['status' => $statusBaru], $kolomTimestamp));

            RiwayatStatus::query()->create([
                'pesanan_id' => $pesananLock->id,
                'status_lama' => $statusLama->value,
                'status_baru' => $statusBaru->value,
                'diubah_oleh' => $diubahOlehUserId ?? auth()->id(),
                'catatan' => $catatan ?? "Status diperbarui menjadi {$statusBaru->label()}",
                'waktu' => now(),
            ]);

            if ($statusBaru === StatusPesanan::Lunas) {
                $this->loyalitasService->catatPoinTertahanSaatLunas($pesananLock);
            }

            if ($statusBaru === StatusPesanan::Diproses) {
                $this->kurangiStokDariResep->eksekusiUntukPesanan($pesananLock);
            }

            if ($statusBaru === StatusPesanan::Selesai) {
                if (!$pesananLock->stok_sudah_dipotong) {
                    $this->kurangiStokDariResep->eksekusiUntukPesanan($pesananLock);
                }
                $this->loyalitasService->aktifkanPoinSaatPesananSelesai($pesananLock);
            }

            if (in_array($statusBaru, [StatusPesanan::Dibatalkan, StatusPesanan::Kedaluwarsa], true)) {
                $this->loyalitasService->batalkanPoinTertahan($pesananLock);
            }

            AuditLog::catat(
                aksi: 'ubah_status_pesanan',
                objekTipe: 'pesanan',
                objekId: $pesananLock->id,
                sebelum: ['status' => $statusLama->value],
                sesudah: ['status' => $statusBaru->value],
                alasan: $catatan,
                userId: $diubahOlehUserId
            );

            event(new StatusPesananBerubah($pesananLock, $statusLama, $statusBaru, $catatan));

            return $pesananLock->fresh(['items', 'pembayaran', 'riwayatStatus']);
        });
    }
}
