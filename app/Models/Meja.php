<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meja extends Model
{
    use HasUlids;

    protected $table = 'meja';

    protected $fillable = [
        'outlet_id',
        'nomor_meja',
        'area',
        'kapasitas',
        'token_qr',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }
}
