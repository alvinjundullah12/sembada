<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasUlids;

    protected $table = 'webhook_log';
    public $timestamps = false;

    protected $fillable = [
        'provider',
        'event_key',
        'referensi_eksternal',
        'payload',
        'status_proses',
        'diterima_pada',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'diterima_pada' => 'datetime',
        ];
    }
}
