<?php

declare(strict_types=1);

namespace App\Services\Pembayaran;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class MidtransGateway implements PaymentGateway
{
    public function __construct(
        private readonly FakeGateway $fallbackFakeGateway,
    ) {}

    public function buatTagihan(Pesanan $pesanan): Pembayaran
    {
        $serverKey = (string) config('sembada.midtrans.server_key');
        if ($serverKey === '' || $serverKey === 'fake-server-key-sembada') {
            return $this->fallbackFakeGateway->buatTagihan($pesanan);
        }

        $baseUrl = config('sembada.midtrans.is_production')
            ? 'https://api.midtrans.com/v2/charge'
            : 'https://api.sandbox.midtrans.com/v2/charge';

        $payload = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => $pesanan->kode,
                'gross_amount' => (int) $pesanan->total_akhir,
            ],
            'customer_details' => [
                'first_name' => $pesanan->nama_pemesan,
                'phone' => $pesanan->telepon_pemesan,
                'email' => $pesanan->email_pemesan,
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->timeout(10)
            ->post($baseUrl, $payload);

        if ($response->successful()) {
            $data = $response->json();

            return Pembayaran::query()->create([
                'pesanan_id' => $pesanan->id,
                'referensi_eksternal' => (string) ($data['transaction_id'] ?? ('MID-' . $pesanan->kode)),
                'provider' => 'midtrans',
                'metode' => $pesanan->metode_bayar->value,
                'status' => 'pending',
                'nominal' => $pesanan->total_akhir,
                'nomor_va' => $data['va_numbers'][0]['va_number'] ?? null,
                'qr_string' => $data['qr_string'] ?? null,
                'kedaluwarsa_pada' => now()->addMinutes((int) config('sembada.batas_bayar_menit', 15)),
            ]);
        }

        return $this->fallbackFakeGateway->buatTagihan($pesanan);
    }

    public function verifikasiDanuraiWebhook(Request $request): DataWebhookPembayaran
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');
        $serverKey = (string) config('sembada.midtrans.server_key');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!hash_equals($expectedSignature, $signatureKey)) {
            throw new AccessDeniedHttpException('Signature Midtrans tidak valid.');
        }

        $statusTransaksi = (string) $request->input('transaction_status', '');
        $referensi = (string) $request->input('transaction_id', $orderId);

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
        return $this->fallbackFakeGateway->ajukanRefund($pembayaran, $alasan);
    }
}
