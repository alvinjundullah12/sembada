<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alamat extends Model
{
    use HasUlids;
    use SoftDeletes;

    protected $table = 'alamat';

    protected $fillable = [
        'user_id',
        'label',
        'nama_penerima',
        'telepon_penerima',
        'alamat_lengkap',
        'kecamatan',
        'kota',
        'kode_pos',
        'patokan',
        'latitude',
        'longitude',
        'estimasi_jarak_km',
        'utama',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_jarak_km' => 'float',
            'utama' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
