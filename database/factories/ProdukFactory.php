<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    public function definition(): array
    {
        $nama = 'Kopi Sembada ' . fake()->unique()->word();

        return [
            'kategori_id' => Kategori::factory(),
            'sku' => 'SMB-' . strtoupper(Str::random(5)),
            'nama' => ucfirst($nama),
            'slug' => Str::slug($nama),
            'deskripsi' => 'Seduhan kopi artisan khas Sembada Caffe & Eatery.',
            'harga_dasar' => 28000,
            'hpp' => 11000,
            'origin' => 'Gayo, Aceh',
            'tingkat_sangrai' => 'Medium',
            'catatan_rasa' => ['Brown Sugar', 'Dark Chocolate'],
            'bisa_gilingan' => false,
            'bisa_kustom_minuman' => true,
            'tersedia' => true,
            'unggulan' => false,
            'rating_rata' => 4.85,
            'jumlah_ulasan' => 24,
        ];
    }
}
