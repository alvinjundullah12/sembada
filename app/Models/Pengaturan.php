<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'kunci';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kunci', 'nilai', 'grup'];

    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        return Cache::remember("pengaturan.{$kunci}", 300, function () use ($kunci, $default): mixed {
            $baris = self::query()->find($kunci);
            return $baris !== null ? $baris->nilai : $default;
        });
    }

    public static function disetel(string $kunci, ?string $nilai, string $grup = 'umum'): self
    {
        $item = self::query()->updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai, 'grup' => $grup]
        );
        Cache::forget("pengaturan.{$kunci}");

        return $item;
    }
}
