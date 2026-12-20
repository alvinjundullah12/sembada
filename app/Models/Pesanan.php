<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    use HasUlids;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode',
        'user_id',
        'outlet_id',
        'meja_id',
        'alamat_id',
        'voucher_id',
        'kasir_id',
        'nama_pemesan',
        'telepon_pemesan',
        'email_pemesan',
        'jenis_layanan',
        'status',
        'metode_bayar',
        'subtotal',
        'diskon',
        'pajak',
        'biaya_layanan',
        'biaya_pengiriman',
        'total_akhir',
        'poin_didapat',
        'waktu_ambil',
        'alamat_pengiriman_snapshot',
        'catatan',
        'stok_sudah_dipotong',
        'dibuat_pada',
        'batas_bayar_pada',
        'dibayar_pada',
        'diproses_pada',
        'siap_pada',
        'dikirim_pada',
        'selesai_pada',
        'dibatalkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'jenis_layanan' => LayananPesanan::class,
            'status' => StatusPesanan::class,
            'metode_bayar' => MetodeBayar::class,
            'subtotal' => 'integer',
            'diskon' => 'integer',
            'pajak' => 'integer',
            'biaya_layanan' => 'integer',
            'biaya_pengiriman' => 'integer',
            'total_akhir' => 'integer',
            'poin_didapat' => 'integer',
            'stok_sudah_dipotong' => 'boolean',
            'dibuat_pada' => 'datetime',
            'batas_bayar_pada' => 'datetime',
            'dibayar_pada' => 'datetime',
            'diproses_pada' => 'datetime',
            'siap_pada' => 'datetime',
            'dikirim_pada' => 'datetime',
            'selesai_pada' => 'datetime',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    public function alamat(): BelongsTo
    {
        return $this->belongsTo(Alamat::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemPesanan::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function pengiriman(): HasOne
    {
        return $this->hasOne(Pengiriman::class);
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('waktu');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    public function tiketRetur(): HasOne
    {
        return $this->hasOne(TiketRetur::class);
    }

    public function masihBisaAjukanRetur(): bool
    {
        if ($this->status !== StatusPesanan::Selesai || $this->selesai_pada === null) {
            return false;
        }

        $batasJam = (int) config('sembada.batas_retur_jam', 2);

        return now()->lte($this->selesai_pada->copy()->addHours($batasJam));
    }
}
