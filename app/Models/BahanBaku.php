<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    use HasUlids;

    protected $table = 'bahan_baku';

    protected $fillable = [
        'sku',
        'nama',
        'satuan',
        'stok_saat_ini',
        'stok_minimum',
        'harga_beli_per_satuan',
    ];

    protected function casts(): array
    {
        return [
            'stok_saat_ini' => 'float',
            'stok_minimum' => 'float',
            'harga_beli_per_satuan' => 'integer',
        ];
    }

    public function mutasi(): HasMany
    {
        return $this->hasMany(MutasiStok::class);
    }

    public function apakahKritis(): bool
    {
        return (float) $this->stok_saat_ini <= (float) $this->stok_minimum;
    }
}
