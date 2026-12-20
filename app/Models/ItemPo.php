<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemPo extends Model
{
    use HasUlids;

    protected $table = 'item_po';

    protected $fillable = [
        'purchase_order_id',
        'bahan_baku_id',
        'jumlah_pesan',
        'jumlah_diterima',
        'harga_satuan',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_pesan' => 'float',
            'jumlah_diterima' => 'float',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class);
    }
}
