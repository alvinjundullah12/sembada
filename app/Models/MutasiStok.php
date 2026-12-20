<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiStok extends Model
{
    use HasUlids;

    protected $table = 'mutasi_stok';
    public $timestamps = false;

    protected $fillable = [
        'bahan_baku_id',
        'jenis',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'referensi_tipe',
        'referensi_id',
        'user_id',
        'keterangan',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'float',
            'stok_sebelum' => 'float',
            'stok_sesudah' => 'float',
            'waktu' => 'datetime',
        ];
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
