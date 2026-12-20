<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keranjang extends Model
{
    use HasUlids;

    protected $table = 'keranjang';

    protected $fillable = [
        'user_id',
        'session_id',
        'jenis_layanan',
        'meja_id',
        'alamat_id',
        'voucher_id',
        'catatan_pesanan',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ItemKeranjang::class);
    }

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    public function alamat(): BelongsTo
    {
        return $this->belongsTo(Alamat::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }
}
