<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanApproval extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'pengajuan_approval';

    protected $fillable = [
        'nomor_pengajuan',
        'tipe',
        'judul',
        'diajukan_oleh',
        'referensi_tipe',
        'referensi_id',
        'nominal',
        'data_sebelum',
        'data_sesudah',
        'alasan',
        'status',
        'catatan_owner',
        'diputuskan_oleh',
        'diputuskan_pada',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'data_sebelum' => 'array',
            'data_sesudah' => 'array',
            'diputuskan_pada' => 'datetime',
        ];
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function pemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }

    public function apakahMenunggu(): bool
    {
        return $this->status === 'menunggu';
    }
}
