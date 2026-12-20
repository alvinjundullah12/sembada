<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasUlids;

    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'referensi_eksternal',
        'provider',
        'metode',
        'status',
        'nominal',
        'nomor_va',
        'qr_string',
        'bukti_bayar_path',
        'diverifikasi_oleh',
        'catatan_verifikasi',
        'perlu_refund_otomatis',
        'kedaluwarsa_pada',
        'dibayar_pada',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'perlu_refund_otomatis' => 'boolean',
            'kedaluwarsa_pada' => 'datetime',
            'dibayar_pada' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
