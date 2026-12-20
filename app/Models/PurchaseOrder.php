<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use HasUlids;

    protected $table = 'purchase_order';

    protected $fillable = [
        'nomor_po',
        'supplier_id',
        'dibuat_oleh',
        'status',
        'total_biaya',
        'catatan',
        'diterima_pada',
    ];

    protected function casts(): array
    {
        return [
            'total_biaya' => 'integer',
            'diterima_pada' => 'datetime',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemPo::class);
    }
}
