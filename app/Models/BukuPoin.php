<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BukuPoin extends Model
{
    use HasUlids;

    protected $table = 'buku_poin';
    public $timestamps = false;

    protected $fillable = [
        'member_id',
        'pesanan_id',
        'jenis',
        'jumlah',
        'saldo_akhir',
        'keterangan',
        'kedaluwarsa_pada',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'saldo_akhir' => 'integer',
            'kedaluwarsa_pada' => 'datetime',
            'waktu' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }
}
