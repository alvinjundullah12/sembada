<?php

declare(strict_types=1);

use App\Models\Pengaturan;
use Carbon\Carbon;
use Carbon\CarbonInterface;

if (!function_exists('format_rupiah')) {
    function format_rupiah(int|float|string|null $nominal, bool $denganPrefix = true): string
    {
        $angka = (int) round((float) ($nominal ?? 0));
        $negatif = $angka < 0;
        $terformat = number_format(abs($angka), 0, ',', '.');
        $prefix = $denganPrefix ? 'Rp ' : '';

        return ($negatif ? '-' : '') . $prefix . $terformat;
    }
}

if (!function_exists('waktu_wib')) {
    function waktu_wib(CarbonInterface|string|null $waktu, string $format = 'd M Y, H:i \W\I\B'): string
    {
        if ($waktu === null || $waktu === '') {
            return '-';
        }

        $objek = $waktu instanceof CarbonInterface
            ? $waktu->copy()
            : Carbon::parse($waktu, 'UTC');

        return $objek->timezone(config('sembada.zona_waktu_tampil', 'Asia/Jakarta'))
            ->locale('id')
            ->translatedFormat($format);
    }
}

if (!function_exists('pengaturan_situs')) {
    function pengaturan_situs(string $kunci, mixed $default = null): mixed
    {
        try {
            return Pengaturan::ambil($kunci, $default ?? config("sembada.default_pengaturan.{$kunci}"));
        } catch (\Throwable) {
            return $default ?? config("sembada.default_pengaturan.{$kunci}");
        }
    }
}
