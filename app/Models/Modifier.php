<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Modifier extends Model
{
    use HasUlids;

    protected $table = 'modifier';

    protected $fillable = [
        'grup',
        'nama',
        'tambahan_harga',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'tambahan_harga' => 'integer',
            'aktif' => 'boolean',
        ];
    }
}
