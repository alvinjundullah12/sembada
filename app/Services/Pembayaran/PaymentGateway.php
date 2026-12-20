<?php

declare(strict_types=1);

namespace App\Services\Pembayaran;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;

interface PaymentGateway
{
    public function buatTagihan(Pesanan $pesanan): Pembayaran;

    public function verifikasiDanuraiWebhook(Request $request): DataWebhookPembayaran;

    public function ajukanRefund(Pembayaran $pembayaran, string $alasan): bool;
}
