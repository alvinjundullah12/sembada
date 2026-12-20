<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    use HasUlids;

    protected $table = 'pengiriman';

    protected $fillable = [
        'pesanan_id',
        'nama_kurir',
        'telepon_kurir',
        'nomor_resi',
        'status',
        'jarak_km',
        'biaya',
        'estimasi_menit',
        'dikirim_pada',
        'tiba_pada',
    ];

    protected function casts(): array
    {
        return [
            'jarak_km' => 'float',
            'biaya' => 'integer',
            'estimasi_menit' => 'integer',
            'dikirim_pada' => 'datetime',
            'tiba_pada' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }
}
