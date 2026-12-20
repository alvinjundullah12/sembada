<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TierMember;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasUlids;

    protected $table = 'member';

    protected $fillable = [
        'user_id',
        'kode_member',
        'tier',
        'poin_aktif',
        'poin_tertahan',
        'poin_12_bulan',
        'total_belanja_rupiah',
        'frekuensi_transaksi',
        'tanggal_lahir',
        'preferensi_notifikasi',
        'terakhir_transaksi_pada',
    ];

    protected function casts(): array
    {
        return [
            'tier' => TierMember::class,
            'poin_aktif' => 'integer',
            'poin_tertahan' => 'integer',
            'poin_12_bulan' => 'integer',
            'total_belanja_rupiah' => 'integer',
            'frekuensi_transaksi' => 'integer',
            'tanggal_lahir' => 'date',
            'preferensi_notifikasi' => 'array',
            'terakhir_transaksi_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bukuPoin(): HasMany
    {
        return $this->hasMany(BukuPoin::class);
    }

    public static function buatUntukUser(User $user): self
    {
        if ($user->member) {
            return $user->member;
        }

        $kode = CounterKode::buatKodeBerikutnya('MBR');

        return static::query()->create([
            'user_id' => $user->id,
            'kode_member' => $kode,
            'tier' => TierMember::Bronze,
            'poin_aktif' => 0,
            'poin_tertahan' => 0,
            'poin_12_bulan' => 0,
            'total_belanja_rupiah' => 0,
            'frekuensi_transaksi' => 0,
        ]);
    }
}
