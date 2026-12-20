<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class ZonaPengiriman extends Model
{
    use HasUlids;

    protected $table = 'zona_pengiriman';

    protected $fillable = [
        'nama_zona',
        'jarak_min_km',
        'jarak_maks_km',
        'tarif_ongkir',
        'estimasi_menit',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'jarak_min_km' => 'float',
            'jarak_maks_km' => 'float',
            'tarif_ongkir' => 'integer',
            'estimasi_menit' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public static function hitungOngkirUntukJarak(float $jarakKm): int
    {
        $batasDasarKm = (float) Pengaturan::ambil('ongkir_batas_dasar_km', 3);
        $tarifDasar = (int) Pengaturan::ambil('ongkir_dasar_3km', 10000);
        $tarifPerKm = (int) Pengaturan::ambil('ongkir_per_km', 5000);

        if ($jarakKm <= $batasDasarKm) {
            return $tarifDasar;
        }

        $kmTambahan = (int) ceil(round($jarakKm - $batasDasarKm, 2));

        return $tarifDasar + ($kmTambahan * $tarifPerKm);
    }
}
