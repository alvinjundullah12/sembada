<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VarianProduk extends Model
{
    use HasUlids;

    protected $table = 'varian_produk';

    protected $fillable = [
        'produk_id',
        'nama',
        'tipe',
        'selisih_harga',
        'default_dipilih',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'selisih_harga' => 'integer',
            'default_dipilih' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
