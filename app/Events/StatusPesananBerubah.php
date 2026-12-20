<?php

declare(strict_types=1);

namespace App\Events;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StatusPesananBerubah
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public readonly Pesanan $pesanan,
        public readonly StatusPesanan $statusLama,
        public readonly StatusPesanan $statusBaru,
        public readonly ?string $catatan = null,
    ) {}
}
