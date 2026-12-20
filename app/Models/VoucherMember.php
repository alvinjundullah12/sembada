<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherMember extends Model
{
    use HasUlids;

    protected $table = 'voucher_member';

    protected $fillable = [
        'user_id',
        'voucher_id',
        'status',
        'pesanan_id',
        'diklaim_pada',
        'dipakai_pada',
    ];

    protected function casts(): array
    {
        return [
            'diklaim_pada' => 'datetime',
            'dipakai_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }
}
