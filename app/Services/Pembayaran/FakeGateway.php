<?php

declare(strict_types=1);

namespace App\Services\Pembayaran;

use App\Enums\MetodeBayar;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class FakeGateway implements PaymentGateway
{
    public function buatTagihan(Pesanan $pesanan): Pembayaran
    {
        $referensi = 'FAKE-' . $pesanan->kode . '-' . strtoupper(Str::random(4));
        $batasMenit = (int) config('sembada.batas_bayar_menit', 15);

        $nomorVa = match ($pesanan->metode_bayar) {
            MetodeBayar::VaBca => '827708' . substr(preg_replace('/\D/', '', $pesanan->telepon_pemesan) . '00000000', 0, 10),
            MetodeBayar::VaMandiri => '890220' . substr(preg_replace('/\D/', '', $pesanan->telepon_pemesan) . '00000000', 0, 10),
            MetodeBayar::VaBri => '888100' . substr(preg_replace('/\D/', '', $pesanan->telepon_pemesan) . '00000000', 0, 10),
            MetodeBayar::VaBni => '880812' . substr(preg_replace('/\D/', '', $pesanan->telepon_pemesan) . '00000000', 0, 10),
            default => null,
        };

        $qrString = in_array($pesanan->metode_bayar, [MetodeBayar::Qris, MetodeBayar::EwalletGopay], true)
            ? '00020101021226660016ID.CO.SEMBADA.WWW01189360091431234567890215' . $pesanan->kode . '52045812530336054' . strlen((string) $pesanan->total_akhir) . $pesanan->total_akhir . '5802ID5922SEMBADA CAFFE & EATERY6013JAKARTA TIMUR6304A1B2'
            : null;

        return Pembayaran::query()->create([
            'pesanan_id' => $pesanan->id,
            'referensi_eksternal' => $referensi,
            'provider' => 'fake',
            'metode' => $pesanan->metode_bayar->value,
            'status' => 'pending',
            'nominal' => $pesanan->total_akhir,
            'nomor_va' => $nomorVa,
            'qr_string' => $qrString,
            'kedaluwarsa_pada' => now()->addMinutes($batasMenit),
        ]);
    }

    public function verifikasiDanuraiWebhook(Request $request): DataWebhookPembayaran
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '200');
        $grossAmount = (string) $request->input('gross_amount', '0');
        $signatureKey = (string) $request->input('signature_key', '');
        $serverKey = (string) config('sembada.midtrans.server_key', 'fake-server-key-sembada');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!hash_equals($expectedSignature, $signatureKey)) {
            throw new AccessDeniedHttpException('Tanda tangan webhook pembayaran tidak sah.');
        }

        $statusTransaksi = (string) $request->input('transaction_status', 'settlement');
        $referensi = (string) $request->input('transaction_id', 'FAKE-' . $orderId);

        return new DataWebhookPembayaran(
            eventKey: $referensi . ':' . $statusTransaksi,
            referensiEksternal: $referensi,
            kodePesanan: $orderId,
            statusTransaksi: $statusTransaksi,
            nominalKotor: (int) round((float) $grossAmount),
            payloadMentah: $request->all()
        );
    }

    public function ajukanRefund(Pembayaran $pembayaran, string $alasan): bool
    {
        $pembayaran->update([
            'status' => 'refunded',
            'catatan_verifikasi' => trim(($pembayaran->catatan_verifikasi ? $pembayaran->catatan_verifikasi . ' | ' : '') . 'Refund otomatis: ' . $alasan),
        ]);

        return true;
    }

    public static function buatSignatureUntukSimulasi(string $kodePesanan, int $nominal, string $statusCode = '200'): string
    {
        $serverKey = (string) config('sembada.midtrans.server_key', 'fake-server-key-sembada');

        return hash('sha512', $kodePesanan . $statusCode . ((string) $nominal) . $serverKey);
    }
}
