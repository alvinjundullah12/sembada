<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'sku',
        'nama',
        'slug',
        'deskripsi',
        'harga_dasar',
        'hpp',
        'gambar_utama',
        'galeri',
        'origin',
        'tingkat_sangrai',
        'catatan_rasa',
        'bisa_gilingan',
        'bisa_kustom_minuman',
        'tersedia',
        'unggulan',
        'rating_rata',
        'jumlah_ulasan',
        'total_terjual',
    ];

    protected function casts(): array
    {
        return [
            'harga_dasar' => 'integer',
            'hpp' => 'integer',
            'galeri' => 'array',
            'catatan_rasa' => 'array',
            'bisa_gilingan' => 'boolean',
            'bisa_kustom_minuman' => 'boolean',
            'tersedia' => 'boolean',
            'unggulan' => 'boolean',
            'rating_rata' => 'float',
            'jumlah_ulasan' => 'integer',
            'total_terjual' => 'integer',
        ];
    }

    protected $appends = [
        'habis',
        'stock',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function varian(): HasMany
    {
        return $this->hasMany(VarianProduk::class);
    }

    public function resep(): HasMany
    {
        return $this->hasMany(Resep::class);
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    public function urlGambar(): string
    {
        if (!empty($this->gambar_utama)) {
            if (str_starts_with($this->gambar_utama, 'http')) {
                return $this->gambar_utama;
            }
            if (file_exists(public_path($this->gambar_utama))) {
                return asset($this->gambar_utama);
            }
            if (file_exists(public_path('storage/' . $this->gambar_utama))) {
                return asset('storage/' . $this->gambar_utama);
            }
        }

        $skuMap = [
            'SMB-FD-001' => 'assets/images/menu/nasi-kulit-crispy.jpg',
            'SMB-FD-002' => 'assets/images/menu/sei-sapi-asap.jpg',
            'SMB-FD-003' => 'assets/images/menu/spaghetti-aglio-olio.jpg',
            'SMB-BV-001' => 'assets/images/menu/uji-matcha-latte.jpg',
            'SMB-BV-002' => 'assets/images/menu/es-kopi-susu-arenian.jpg',
            'SMB-BV-003' => 'assets/images/menu/v60-pour-over.jpg',
            'SMB-BV-004' => 'assets/images/menu/salted-caramel-macchiato.jpg',
            'SMB-BV-005' => 'assets/images/menu/hojicha-latte.jpg',
            'SMB-PS-001' => 'assets/images/menu/almond-croissant.jpg',
            'SMB-PS-002' => 'assets/images/menu/pain-au-chocolat.jpg',
            'SMB-BN-001' => 'assets/images/menu/biji-kopi-gayo.jpg',
            'SMB-BN-002' => 'assets/images/menu/biji-kopi-toraja.jpg',
        ];

        $sku = strtoupper((string) ($this->sku ?? ''));
        if (isset($skuMap[$sku]) && file_exists(public_path($skuMap[$sku]))) {
            return asset($skuMap[$sku]);
        }

        $nama = strtolower($this->nama ?? '');
        $kat = strtolower($this->kategori?->nama ?? '');

        $keywordMap = [
            'nasi kulit' => 'assets/images/menu/nasi-kulit-crispy.jpg',
            'sei sapi' => 'assets/images/menu/sei-sapi-asap.jpg',
            'spaghetti' => 'assets/images/menu/spaghetti-aglio-olio.jpg',
            'aglio olio' => 'assets/images/menu/spaghetti-aglio-olio.jpg',
            'katsu' => 'assets/images/menu/spaghetti-aglio-olio.jpg',
            'matcha' => 'assets/images/menu/uji-matcha-latte.jpg',
            'hojicha' => 'assets/images/menu/hojicha-latte.jpg',
            'v60' => 'assets/images/menu/v60-pour-over.jpg',
            'pour over' => 'assets/images/menu/v60-pour-over.jpg',
            'caramel' => 'assets/images/menu/salted-caramel-macchiato.jpg',
            'macchiato' => 'assets/images/menu/salted-caramel-macchiato.jpg',
            'almond' => 'assets/images/menu/almond-croissant.jpg',
            'croissant' => 'assets/images/menu/almond-croissant.jpg',
            'pain au chocolat' => 'assets/images/menu/pain-au-chocolat.jpg',
            'chocolat' => 'assets/images/menu/pain-au-chocolat.jpg',
            'gayo' => 'assets/images/menu/biji-kopi-gayo.jpg',
            'toraja' => 'assets/images/menu/biji-kopi-toraja.jpg',
            'biji kopi' => 'assets/images/menu/biji-kopi-gayo.jpg',
            'aren' => 'assets/images/menu/es-kopi-susu-arenian.jpg',
        ];

        foreach ($keywordMap as $needle => $relPath) {
            if (str_contains($nama, $needle) && file_exists(public_path($relPath))) {
                return asset($relPath);
            }
        }

        if (str_contains($kat, 'pastry') && file_exists(public_path('assets/images/menu/almond-croissant.jpg'))) {
            return asset('assets/images/menu/almond-croissant.jpg');
        }
        if ((str_contains($kat, 'hidangan') || str_contains($kat, 'makanan')) && file_exists(public_path('assets/images/menu/nasi-kulit-crispy.jpg'))) {
            return asset('assets/images/menu/nasi-kulit-crispy.jpg');
        }
        if (str_contains($kat, 'roastery') && file_exists(public_path('assets/images/menu/v60-pour-over.jpg'))) {
            return asset('assets/images/menu/v60-pour-over.jpg');
        }

        if (file_exists(public_path('assets/images/menu/es-kopi-susu-arenian.jpg'))) {
            return asset('assets/images/menu/es-kopi-susu-arenian.jpg');
        }

        return asset('assets/images/kopi-arenian.jpg');
    }

    /**
     * Mengembalikan 4 URL galeri yang relevan secara kategori untuk modal detail produk.
     *
     * @return array<int, string>
     */
    public function galeriUrls(): array
    {
        $utama = $this->urlGambar();
        $hasil = [$utama];

        if (is_array($this->galeri)) {
            foreach ($this->galeri as $item) {
                if (!is_string($item) || trim($item) === '') {
                    continue;
                }
                $url = str_starts_with($item, 'http')
                    ? $item
                    : (file_exists(public_path($item)) ? asset($item) : null);
                if ($url && !in_array($url, $hasil, true)) {
                    $hasil[] = $url;
                }
            }
        }

        $kat = strtolower((string) ($this->kategori?->slug ?? $this->kategori?->nama ?? ''));
        $cadanganKategori = match (true) {
            str_contains($kat, 'hidangan') || str_contains($kat, 'makan') => [
                'assets/images/menu/nasi-kulit-crispy.jpg',
                'assets/images/menu/sei-sapi-asap.jpg',
                'assets/images/menu/spag-carbonara.jpg',
                'assets/images/menu/mie-goreng-spesial.jpg',
            ],
            str_contains($kat, 'pastry') || str_contains($kat, 'camilan') => [
                'assets/images/menu/almond-croissant.jpg',
                'assets/images/menu/pain-au-chocolat.jpg',
                'assets/images/menu/churros.jpg',
                'assets/images/menu/rot-bak.jpg',
            ],
            str_contains($kat, 'topping') => [
                'assets/images/menu/topping-sosis.jpg',
                'assets/images/menu/topping-telur.jpg',
                'assets/images/menu/topping-nasi.jpg',
                'assets/images/menu/nasi-kulit-crispy.jpg',
            ],
            str_contains($kat, 'non-kopi') || str_contains($kat, 'teh') || str_contains($kat, 'soda') => [
                'assets/images/menu/kakao.jpg',
                'assets/images/menu/taro-lah.jpg',
                'assets/images/menu/red-velvet.jpg',
                'assets/images/menu/te-mon-dingin.jpg',
            ],
            str_contains($kat, 'manual') || str_contains($kat, 'roastery') => [
                'assets/images/menu/biji-kopi-gayo.jpg',
                'assets/images/menu/biji-kopi-toraja.jpg',
                'assets/images/menu/v60-pour-over.jpg',
                'assets/images/menu/japs-manual-brew.jpg',
            ],
            default => [
                'assets/images/menu/es-kopi-susu-arenian.jpg',
                'assets/images/menu/uji-matcha-latte.jpg',
                'assets/images/menu/salted-caramel-macchiato.jpg',
                'assets/images/menu/spanish-latte.jpg',
            ],
        };

        foreach ($cadanganKategori as $rel) {
            if (count($hasil) >= 4) {
                break;
            }
            if (file_exists(public_path($rel))) {
                $url = asset($rel);
                if (!in_array($url, $hasil, true)) {
                    $hasil[] = $url;
                }
            }
        }

        while (count($hasil) < 4) {
            $hasil[] = $utama;
        }

        return array_slice($hasil, 0, 4);
    }

    public function stokResepMencukupi(int $qty = 1): bool
    {
        if (!$this->tersedia) {
            return false;
        }

        $daftarResep = $this->relationLoaded('resep') ? $this->resep : $this->resep()->with('bahanBaku')->get();
        foreach ($daftarResep as $itemResep) {
            $bahan = $itemResep->relationLoaded('bahanBaku') ? $itemResep->bahanBaku : $itemResep->bahanBaku()->first();
            if ($bahan && (float) $bahan->stok_saat_ini < ((float) $itemResep->takaran * $qty)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Menghitung estimasi sisa porsi/stok produk berdasarkan ketersediaan bahan baku resep (BOM).
     */
    public function hitungStokTersedia(): int
    {
        if (!$this->tersedia) {
            return 0;
        }

        $daftarResep = $this->relationLoaded('resep') ? $this->resep : $this->resep()->with('bahanBaku')->get();
        if ($daftarResep->isEmpty()) {
            return $this->tersedia ? 99 : 0;
        }

        $maksimalPorsi = PHP_INT_MAX;
        foreach ($daftarResep as $itemResep) {
            $bahan = $itemResep->relationLoaded('bahanBaku') ? $itemResep->bahanBaku : $itemResep->bahanBaku()->first();
            $takaran = (float) $itemResep->takaran;
            if ($takaran <= 0) {
                continue;
            }
            if (!$bahan || (float) $bahan->stok_saat_ini <= 0) {
                return 0;
            }
            $stokBahan = (float) $bahan->stok_saat_ini;
            $porsi = (int) floor($stokBahan / $takaran);
            if ($porsi < $maksimalPorsi) {
                $maksimalPorsi = $porsi;
            }
        }

        return $maksimalPorsi === PHP_INT_MAX ? ($this->tersedia ? 99 : 0) : max(0, $maksimalPorsi);
    }

    /**
     * Memeriksa apakah produk habis (stok = 0 atau tidak tersedia).
     */
    public function apakahHabis(): bool
    {
        if (!$this->tersedia) {
            return true;
        }

        return !$this->stokResepMencukupi(1);
    }

    public function getHabisAttribute(): bool
    {
        return $this->apakahHabis();
    }

    public function getStokAttribute(): int
    {
        return $this->hitungStokTersedia();
    }

    public function getStockAttribute(): int
    {
        return $this->hitungStokTersedia();
    }
}
