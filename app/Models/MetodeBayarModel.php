<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MetodeBayarModel extends Model
{
    use HasUlids;

    protected $table = 'metode_bayar';

    protected $fillable = [
        'user_id',
        'jenis',
        'provider',
        'token_gateway',
        'masked_number',
        'nama_pemegang',
        'bulan_kedaluwarsa',
        'tahun_kedaluwarsa',
        'utama',
    ];

    protected function casts(): array
    {
        return [
            'utama' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
