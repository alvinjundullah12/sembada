<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\Loyalitas\LoyalitasService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EvaluasiTierBulananJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(LoyalitasService $loyalitasService): void
    {
        $loyalitasService->evaluasiTierSeluruhMember();
    }
}
