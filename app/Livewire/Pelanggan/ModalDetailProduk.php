<?php

declare(strict_types=1);

namespace App\Livewire\Pelanggan;

use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalDetailProduk extends Component
{
    public bool $terbuka = false;
    public bool $lihatUlasan = false;
    public ?Produk $produk = null;
    public int $galeriIndex = 0;
    public ?string $varianId = null;
    public int $qty = 1;
    public string $gilingan = 'Biji Utuh (Whole Bean)';
    public string $jenisSusu = 'Fresh Milk Full Cream';
    public string $takaranEs = 'Normal Ice';
    public string $takaranGula = 'Normal Aren';
    public string $catatanItem = '';

    #[On('buka-detail-produk')]
    public function bukaModal(string $produkId): void
    {
        $this->produk = Produk::with(['kategori', 'varian', 'resep.bahanBaku'])->find($produkId);
        if ($this->produk === null) {
            return;
        }

        $varianDefault = $this->produk->varian->firstWhere('default_dipilih', true) ?? $this->produk->varian->first();
        $this->varianId = $varianDefault?->id;
        $this->galeriIndex = 0;
        $this->qty = 1;
        $this->gilingan = 'Biji Utuh (Whole Bean)';
        $this->jenisSusu = 'Fresh Milk Full Cream';
        $this->takaranEs = 'Normal Ice';
        $this->takaranGula = 'Normal Aren';
        $this->catatanItem = '';
        $this->lihatUlasan = false;
        $this->terbuka = true;
    }

    public function pilihFoto(int $index): void
    {
        if ($index >= 0 && $index <= 3) {
            $this->galeriIndex = $index;
        }
    }

    public function getGaleriFotoProperty(): array
    {
        if ($this->produk !== null) {
            return $this->produk->galeriUrls();
        }

        return [
            asset('assets/images/menu/es-kopi-susu-arenian.jpg'),
            asset('assets/images/menu/uji-matcha-latte.jpg'),
            asset('assets/images/menu/salted-caramel-macchiato.jpg'),
            asset('assets/images/menu/hojicha-latte.jpg'),
        ];
    }

    public function getFotoAktifUrlProperty(): string
    {
        $galeri = $this->galeriFoto;

        return $galeri[$this->galeriIndex] ?? $galeri[0];
    }

    public function getUlasanProdukProperty(): Collection
    {
        if ($this->produk === null) {
            return collect();
        }

        return Ulasan::with('user')
            ->where('produk_id', $this->produk->id)
            ->latest()
            ->take(10)
            ->get();
    }

    public function tutupModal(): void
    {
        $this->terbuka = false;
    }

    public function tambahQty(): void
    {
        if ($this->qty < 25) {
            $this->qty++;
        }
    }

    public function kurangQty(): void
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    public function getHargaSatuanAktifProperty(): int
    {
        if ($this->produk === null) {
            return 0;
        }

        $harga = (int) $this->produk->harga_dasar;

        if ($this->varianId !== null) {
            $varian = $this->produk->varian->firstWhere('id', $this->varianId);
            if ($varian !== null) {
                $harga += (int) $varian->selisih_harga;
            }
        }

        if ($this->produk->bisa_kustom_minuman && $this->jenisSusu === 'Oat Milk Premium') {
            $harga += 6000;
        }

        return $harga;
    }

    public function masukkanKeKeranjang(): void
    {
        if ($this->produk === null || !$this->produk->stokResepMencukupi($this->qty)) {
            $this->dispatch('toast', pesan: 'Maaf, stok bahan baku menu ini sedang habis.', tipe: 'galat');
            return;
        }

        $keranjang = Keranjang::query()->firstOrCreate([
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : session()->getId(),
        ], [
            'jenis_layanan' => session('layanan_terpilih', 'dine_in'),
            'meja_id' => session('meja_terpilih_id'),
        ]);

        $opsiKustom = [];
        if ($this->produk->bisa_gilingan) {
            $opsiKustom['gilingan'] = $this->gilingan;
        }
        if ($this->produk->bisa_kustom_minuman) {
            $opsiKustom['susu'] = $this->jenisSusu;
            $opsiKustom['es'] = $this->takaranEs;
            $opsiKustom['gula'] = $this->takaranGula;
        }

        ItemKeranjang::query()->create([
            'keranjang_id' => $keranjang->id,
            'produk_id' => $this->produk->id,
            'varian_produk_id' => $this->varianId,
            'qty' => $this->qty,
            'harga_satuan' => $this->hargaSatuanAktif,
            'opsi_kustom' => $opsiKustom,
            'catatan_item' => trim($this->catatanItem) !== '' ? trim($this->catatanItem) : null,
        ]);

        $this->terbuka = false;
        $totalQty = (int) $keranjang->items()->sum('qty');
        $this->dispatch('keranjang-diperbarui', jumlah: $totalQty);
        $this->dispatch('toast', pesan: "{$this->qty}x {$this->produk->nama} ditambahkan ke keranjang.", tipe: 'sukses');
    }

    public function render(): View
    {
        return view('livewire.pelanggan.modal-detail-produk');
    }
}
