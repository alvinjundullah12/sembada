<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasUlids;

    protected $table = 'supplier';

    protected $fillable = [
        'kode',
        'nama',
        'kontak_person',
        'telepon',
        'email',
        'alamat',
    ];

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function purchaseOrder(): HasMany
    {
        return $this->purchaseOrders();
    }
}
