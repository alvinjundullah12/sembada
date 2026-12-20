<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kampanye extends Model
{
    use HasUlids;

    protected $table = 'kampanye';

    protected $fillable = [
        'judul',
        'segmen_tier',
        'saluran',
        'isi_pesan',
        'voucher_id',
        'status',
        'total_penerima',
        'dijadwalkan_pada',
        'dikirim_pada',
    ];

    protected function casts(): array
    {
        return [
            'total_penerima' => 'integer',
            'dijadwalkan_pada' => 'datetime',
            'dikirim_pada' => 'datetime',
        ];
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function penerima(): HasMany
    {
        return $this->hasMany(PenerimaKampanye::class);
    }
}
