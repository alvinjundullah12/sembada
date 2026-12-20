<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TiketRetur extends Model
{
    use HasUlids;

    protected $table = 'tiket_retur';

    protected $fillable = [
        'nomor_rma',
        'pesanan_id',
        'user_id',
        'alasan',
        'deskripsi_kendala',
        'foto_bukti_path',
        'opsi_penyelesaian',
        'status',
        'nominal_refund',
        'ditinjau_oleh',
        'catatan_admin',
        'ditinjau_pada',
    ];

    protected function casts(): array
    {
        return [
            'nominal_refund' => 'integer',
            'ditinjau_pada' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }
}
