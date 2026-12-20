<?php

declare(strict_types=1);

use App\Jobs\BatalkanPesananKedaluwarsa;
use App\Jobs\EvaluasiTierBulananJob;
use App\Jobs\KedaluwarsaPoinJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new BatalkanPesananKedaluwarsa())->everyMinute();
Schedule::job(new KedaluwarsaPoinJob())->dailyAt('00:10');
Schedule::job(new EvaluasiTierBulananJob())->monthlyOn(1, '01:00');
