<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenerimaKampanye extends Model
{
    use HasUlids;

    protected $table = 'penerima_kampanye';

    protected $fillable = [
        'kampanye_id',
        'user_id',
        'status_kirim',
        'dibuka_pada',
    ];

    protected function casts(): array
    {
        return [
            'dibuka_pada' => 'datetime',
        ];
    }

    public function kampanye(): BelongsTo
    {
        return $this->belongsTo(Kampanye::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
