<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasUlids;

    protected $table = 'voucher';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'tipe_potongan',
        'nilai_potongan',
        'maks_potongan',
        'min_belanja',
        'khusus_tier',
        'kuota_total',
        'kuota_terpakai',
        'batas_per_user',
        'harga_tukar_poin',
        'berlaku_mulai',
        'berlaku_sampai',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'nilai_potongan' => 'integer',
            'maks_potongan' => 'integer',
            'min_belanja' => 'integer',
            'kuota_total' => 'integer',
            'kuota_terpakai' => 'integer',
            'batas_per_user' => 'integer',
            'harga_tukar_poin' => 'integer',
            'berlaku_mulai' => 'datetime',
            'berlaku_sampai' => 'datetime',
            'aktif' => 'boolean',
        ];
    }

    public function scopeMasihBerlaku(Builder $query): Builder
    {
        $sekarang = now();

        return $query
            ->where('aktif', true)
            ->whereColumn('kuota_terpakai', '<', 'kuota_total')
            ->where(function (Builder $q) use ($sekarang) {
                $q->whereNull('berlaku_mulai')->orWhere('berlaku_mulai', '<=', $sekarang);
            })
            ->where(function (Builder $q) use ($sekarang) {
                $q->whereNull('berlaku_sampai')->orWhere('berlaku_sampai', '>=', $sekarang);
            });
    }

    public function sudahKedaluwarsa(): bool
    {
        return $this->berlaku_sampai !== null && now()->gt($this->berlaku_sampai);
    }

    public function masihBerlaku(): bool
    {
        if (!$this->aktif || $this->kuota_terpakai >= $this->kuota_total) {
            return false;
        }
        $sekarang = now();
        if ($this->berlaku_mulai && $sekarang->lt($this->berlaku_mulai)) {
            return false;
        }
        if ($this->berlaku_sampai && $sekarang->gt($this->berlaku_sampai)) {
            return false;
        }

        return true;
    }

    public function hitungPotongan(int $subtotal): int
    {
        if ($subtotal < $this->min_belanja) {
            return 0;
        }

        if ($this->tipe_potongan === 'persen') {
            $potongan = (int) round($subtotal * ($this->nilai_potongan / 100));
            if ($this->maks_potongan !== null && $potongan > $this->maks_potongan) {
                $potongan = (int) $this->maks_potongan;
            }
            return min($potongan, $subtotal);
        }

        return min((int) $this->nilai_potongan, $subtotal);
    }
}
