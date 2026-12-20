<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Pembayaran;
use App\Services\Pembayaran\PaymentGateway;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefundPembayaranTerlambat implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $pembayaranId,
    ) {}

    public function handle(PaymentGateway $paymentGateway): void
    {
        $pembayaran = Pembayaran::query()->with('pesanan')->find($this->pembayaranId);
        if ($pembayaran === null || !$pembayaran->perlu_refund_otomatis) {
            return;
        }

        $alasan = 'Pembayaran diterima setelah pesanan berstatus kedaluwarsa/dibatalkan.';
        $berhasil = $paymentGateway->ajukanRefund($pembayaran, $alasan);

        if ($berhasil) {
            $pembayaran->update(['perlu_refund_otomatis' => false]);

            AuditLog::catat(
                aksi: 'refund_otomatis_late_payment',
                objekTipe: 'pembayaran',
                objekId: $pembayaran->id,
                sebelum: ['status' => 'paid_late'],
                sesudah: ['status' => 'refunded'],
                alasan: $alasan
            );
        }
    }
}
