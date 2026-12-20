<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasUlids;

    protected $table = 'audit_log';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'aksi',
        'objek_tipe',
        'objek_id',
        'nilai_sebelum',
        'nilai_sesudah',
        'alasan',
        'ip_address',
        'user_agent',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'nilai_sebelum' => 'array',
            'nilai_sesudah' => 'array',
            'waktu' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function catat(
        string $aksi,
        string $objekTipe,
        ?string $objekId = null,
        ?array $sebelum = null,
        ?array $sesudah = null,
        ?string $alasan = null,
        ?string $userId = null
    ): self {
        return self::query()->create([
            'user_id' => $userId ?? auth()->id(),
            'aksi' => $aksi,
            'objek_tipe' => $objekTipe,
            'objek_id' => $objekId,
            'nilai_sebelum' => $sebelum,
            'nilai_sesudah' => $sesudah,
            'alasan' => $alasan,
            'ip_address' => request()?->ip(),
            'user_agent' => substr((string) request()?->userAgent(), 0, 250),
            'waktu' => now(),
        ]);
    }
}
