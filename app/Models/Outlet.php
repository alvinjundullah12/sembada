<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outlet extends Model
{
    use HasUlids;

    protected $table = 'outlet';

    protected $fillable = [
        'kode',
        'nama',
        'alamat',
        'telepon',
        'jam_buka',
        'jam_tutup',
        'utama',
    ];

    protected function casts(): array
    {
        return [
            'utama' => 'boolean',
        ];
    }

    public function meja(): HasMany
    {
        return $this->hasMany(Meja::class);
    }
}
