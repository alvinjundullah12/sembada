<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class PiutangB2b extends Model
{
    use HasUlids;

    protected $table = 'piutang_b2b';

    protected $fillable = [
        'nomor_invoice',
        'nama_mitra',
        'kontak_mitra',
        'nominal',
        'jatuh_tempo',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'jatuh_tempo' => 'date',
        ];
    }
}
