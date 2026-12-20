<?php

declare(strict_types=1);

namespace App\Services\Pembayaran;

readonly class DataWebhookPembayaran
{
    public function __construct(
        public string $eventKey,
        public string $referensiEksternal,
        public string $kodePesanan,
        public string $statusTransaksi,
        public int $nominalKotor,
        public array $payloadMentah,
    ) {}
}
