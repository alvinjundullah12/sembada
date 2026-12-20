<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Notifikasi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class KirimNotifikasiJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $userId,
        public readonly string $kategori,
        public readonly string $judul,
        public readonly string $pesan,
        public readonly ?string $tautan = null,
    ) {}

    public function handle(): void
    {
        Notifikasi::query()->create([
            'user_id' => $this->userId,
            'kategori' => $this->kategori,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'tautan' => $this->tautan,
        ]);
    }
}
