<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShiftKasir extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'shift_kasir';

    protected $fillable = [
        'kasir_id',
        'outlet_id',
        'nama_shift',
        'waktu_buka',
        'waktu_tutup',
        'modal_awal',
        'total_penjualan_sistem',
        'total_tunai_sistem',
        'total_qris_sistem',
        'uang_fisik_disetor',
        'selisih',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_buka' => 'datetime',
            'waktu_tutup' => 'datetime',
            'modal_awal' => 'integer',
            'total_penjualan_sistem' => 'integer',
            'total_tunai_sistem' => 'integer',
            'total_qris_sistem' => 'integer',
            'uang_fisik_disetor' => 'integer',
            'selisih' => 'integer',
        ];
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class, 'outlet_id');
    }

    public function mutasiKas(): HasMany
    {
        return $this->hasMany(MutasiKas::class, 'shift_kasir_id')->latest();
    }

    public function apakahSelisihMinus(): bool
    {
        return $this->selisih < 0;
    }
}
