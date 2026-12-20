<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CounterKode extends Model
{
    protected $table = 'counter_kode';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = ['prefix', 'tanggal', 'nomor_terakhir'];

    public static function buatKodeBerikutnya(string $prefix): string
    {
        $tanggalWib = now()->timezone('Asia/Jakarta')->format('Ymd');

        return DB::transaction(function () use ($prefix, $tanggalWib): string {
            $baris = DB::table('counter_kode')
                ->where('prefix', $prefix)
                ->where('tanggal', $tanggalWib)
                ->lockForUpdate()
                ->first();

            if ($baris === null) {
                $nomor = 1;
                DB::table('counter_kode')->insert([
                    'prefix' => $prefix,
                    'tanggal' => $tanggalWib,
                    'nomor_terakhir' => $nomor,
                ]);
            } else {
                $nomor = ((int) $baris->nomor_terakhir) + 1;
                DB::table('counter_kode')
                    ->where('prefix', $prefix)
                    ->where('tanggal', $tanggalWib)
                    ->update(['nomor_terakhir' => $nomor]);
            }

            return sprintf('%s-%s-%04d', $prefix, $tanggalWib, $nomor);
        });
    }
}
