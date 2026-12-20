<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TiketBantuan extends Model
{
    use HasUlids;

    protected $table = 'tiket_bantuan';

    protected $fillable = [
        'nomor_tiket',
        'user_id',
        'nama_pengirim',
        'email_pengirim',
        'kategori',
        'subjek',
        'pesan',
        'status',
        'balasan_admin',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
