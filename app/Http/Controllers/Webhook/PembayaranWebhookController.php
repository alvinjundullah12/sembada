<?php

declare(strict_types=1);

namespace App\Http\Controllers\Webhook;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Jobs\RefundPembayaranTerlambat;
use App\Models\Pesanan;
use App\Models\WebhookLog;
use App\Services\Pembayaran\PaymentGateway;
use App\Services\Pesanan\UbahStatusPesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentGateway $paymentGateway,
        private readonly UbahStatusPesanan $ubahStatusPesanan,
    ) {}

    public function tangani(Request $request): JsonResponse
    {
        $dataWebhook = $this->paymentGateway->verifikasiDanuraiWebhook($request);

        return DB::transaction(function () use ($dataWebhook): JsonResponse {
            $sudahAda = WebhookLog::query()
                ->where('event_key', $dataWebhook->eventKey)
                ->lockForUpdate()
                ->first();

            if ($sudahAda !== null) {
                return response()->json([
                    'status' => 'ok',
                    'pesan' => 'Event webhook sudah pernah diproses sebelumnya (idempoten).',
                ]);
            }

            WebhookLog::query()->create([
                'provider' => config('sembada.payment_gateway', 'fake'),
                'event_key' => $dataWebhook->eventKey,
                'referensi_eksternal' => $dataWebhook->referensiEksternal,
                'payload' => $dataWebhook->payloadMentah,
                'status_proses' => 'diproses',
                'diterima_pada' => now(),
            ]);

            $pesanan = Pesanan::query()
                ->with('pembayaran')
                ->where('kode', $dataWebhook->kodePesanan)
                ->lockForUpdate()
                ->first();

            if ($pesanan === null || $pesanan->pembayaran === null) {
                return response()->json(['status' => 'diabaikan', 'pesan' => 'Pesanan tidak ditemukan.'], 404);
            }

            $pembayaran = $pesanan->pembayaran;

            if (in_array($dataWebhook->statusTransaksi, ['settlement', 'capture', 'paid', 'lunas'], true)) {
                if (in_array($pesanan->status, [StatusPesanan::Kedaluwarsa, StatusPesanan::Dibatalkan], true)) {
                    $pembayaran->update([
                        'status' => 'paid_late',
                        'dibayar_pada' => now(),
                        'perlu_refund_otomatis' => true,
                    ]);

                    RefundPembayaranTerlambat::dispatch($pembayaran->id);

                    return response()->json([
                        'status' => 'late_payment_refund_queued',
                        'pesan' => 'Pembayaran diterima setelah pesanan kedaluwarsa. Refund otomatis telah dijadwalkan.',
                    ]);
                }

                $pembayaran->update([
                    'status' => 'settlement',
                    'dibayar_pada' => now(),
                ]);

                if ($pesanan->status === StatusPesanan::MenungguPembayaran) {
                    $this->ubahStatusPesanan->eksekusi(
                        pesanan: $pesanan,
                        statusBaru: StatusPesanan::Lunas,
                        catatan: "Pembayaran otomatis terverifikasi melalui webhook ({$dataWebhook->referensiEksternal})."
                    );
                }
            } elseif (in_array($dataWebhook->statusTransaksi, ['expire', 'kedaluwarsa'], true)) {
                $pembayaran->update(['status' => 'expire']);
                if ($pesanan->status === StatusPesanan::MenungguPembayaran) {
                    $this->ubahStatusPesanan->eksekusi(
                        pesanan: $pesanan,
                        statusBaru: StatusPesanan::Kedaluwarsa,
                        catatan: 'Waktu pembayaran 15 menit telah habis.'
                    );
                }
            } elseif (in_array($dataWebhook->statusTransaksi, ['cancel', 'deny', 'gagal'], true)) {
                $pembayaran->update(['status' => 'failed']);
                if ($pesanan->status === StatusPesanan::MenungguPembayaran) {
                    $this->ubahStatusPesanan->eksekusi(
                        pesanan: $pesanan,
                        statusBaru: StatusPesanan::Dibatalkan,
                        catatan: 'Pembayaran ditolak atau dibatalkan oleh penyedia pembayaran.'
                    );
                }
            }

            return response()->json([
                'status' => 'ok',
                'kode_pesanan' => $pesanan->kode,
                'status_pesanan' => $pesanan->fresh()?->status->value,
            ]);
        });
    }
}
