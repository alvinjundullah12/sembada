<?php

declare(strict_types=1);

namespace App\Livewire\Pelanggan;

use App\Enums\LayananPesanan;
use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Services\Loyalitas\VoucherService;
use App\Services\Pesanan\HitungTotal;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.pelanggan')]
#[Title('Keranjang Belanja · Sembada Caffe & Eatery')]
class KeranjangBelanja extends Component
{
    public string $kodeVoucher = '';
    public string $catatanPesanan = '';
    public string $pesanVoucher = '';
    public array $itemDipilih = [];

    public function mount(): void
    {
        $keranjang = $this->ambilKeranjang();
        $this->catatanPesanan = (string) ($keranjang->catatan_pesanan ?? '');
        $this->itemDipilih = $keranjang->items->pluck('id')->map(fn ($id) => (string) $id)->values()->all();

        if ($keranjang->voucher) {
            $this->kodeVoucher = $keranjang->voucher->kode;
        } elseif (session()->has('kode_voucher_promo')) {
            $this->kodeVoucher = (string) session('kode_voucher_promo');
        }
    }

    public function togglePilihItem(string $itemId): void
    {
        if (in_array($itemId, $this->itemDipilih, true)) {
            $this->itemDipilih = array_values(array_diff($this->itemDipilih, [$itemId]));
        } else {
            $this->itemDipilih[] = $itemId;
            $this->itemDipilih = array_values(array_unique($this->itemDipilih));
        }
    }

    public function togglePilihSemua(): void
    {
        $semuaIds = $this->ambilKeranjang()->items->pluck('id')->map(fn ($id) => (string) $id)->values()->all();
        if (count($this->itemDipilih) === count($semuaIds) && count($semuaIds) > 0) {
            $this->itemDipilih = [];
        } else {
            $this->itemDipilih = $semuaIds;
        }
    }

    public function ambilKeranjang(): Keranjang
    {
        $keranjang = Keranjang::with(['items.produk', 'items.varian', 'voucher'])
            ->firstOrCreate([
                'user_id' => auth()->id(),
                'session_id' => auth()->check() ? null : session()->getId(),
            ], [
                'jenis_layanan' => session('layanan_terpilih', 'dine_in'),
            ]);

        session(['keranjang_id' => $keranjang->id]);

        return $keranjang;
    }

    public function ubahQty(string $itemId, int $delta): void
    {
        $item = ItemKeranjang::query()->find($itemId);
        if ($item === null) {
            return;
        }

        $qtyBaru = (int) $item->qty + $delta;
        if ($qtyBaru <= 0) {
            $item->delete();
            $this->itemDipilih = array_values(array_diff($this->itemDipilih, [$itemId]));
        } elseif ($qtyBaru <= 25) {
            $item->update(['qty' => $qtyBaru]);
        }

        $totalQty = (int) $this->ambilKeranjang()->items()->sum('qty');
        $this->dispatch('keranjang-diperbarui', jumlah: $totalQty);
    }

    public function hapusItem(string $itemId): void
    {
        ItemKeranjang::query()->where('id', $itemId)->delete();
        $this->itemDipilih = array_values(array_diff($this->itemDipilih, [$itemId]));
        $totalQty = (int) $this->ambilKeranjang()->items()->sum('qty');
        $this->dispatch('keranjang-diperbarui', jumlah: $totalQty);
        $this->dispatch('toast', pesan: 'Item dihapus dari keranjang.', tipe: 'info');
    }

    public function hapusItemTerpilih(): void
    {
        $keranjang = $this->ambilKeranjang();
        if (empty($this->itemDipilih)) {
            $this->dispatch('toast', pesan: 'Pilih minimal 1 menu untuk dihapus.', tipe: 'galat');
            return;
        }

        $keranjang->items()->whereIn('id', $this->itemDipilih)->delete();
        $this->itemDipilih = [];

        $totalQty = (int) $keranjang->items()->sum('qty');
        $this->dispatch('keranjang-diperbarui', jumlah: $totalQty);
        $this->dispatch('toast', pesan: 'Item terpilih berhasil dihapus dari keranjang.', tipe: 'info');
    }

    public function terapkanVoucher(VoucherService $voucherService): void
    {
        $this->resetErrorBag('kodeVoucher');
        $keranjang = $this->ambilKeranjang();
        $itemsAktif = $keranjang->items->filter(fn (ItemKeranjang $i) => in_array((string) $i->id, $this->itemDipilih, true));
        $subtotal = (int) ($itemsAktif->isNotEmpty() ? $itemsAktif : $keranjang->items)->sum(fn (ItemKeranjang $i) => $i->subtotal());

        try {
            $voucher = $voucherService->validasiKode($this->kodeVoucher, $subtotal, auth()->user());
            $keranjang->update(['voucher_id' => $voucher->id]);
            $this->pesanVoucher = "Voucher {$voucher->kode} berhasil diterapkan!";
        } catch (ValidationException $e) {
            $keranjang->update(['voucher_id' => null]);
            $this->addError('kodeVoucher', collect($e->errors())->flatten()->first() ?? 'Voucher tidak valid.');
        }
    }

    public function lanjutCheckout(): void
    {
        $keranjang = $this->ambilKeranjang();
        if ($keranjang->items->isEmpty()) {
            $this->dispatch('toast', pesan: 'Keranjang belanja Anda masih kosong.', tipe: 'galat');
            return;
        }

        if (empty($this->itemDipilih)) {
            $this->dispatch('toast', pesan: 'Centang minimal 1 produk sebelum melanjutkan ke Checkout.', tipe: 'galat');
            return;
        }

        if (count($this->itemDipilih) < $keranjang->items->count()) {
            $this->dispatch('toast', pesan: 'Mohon centang semua produk atau hapus item yang tidak ingin dipesan sebelum checkout.', tipe: 'info');
            return;
        }

        $keranjang->update(['catatan_pesanan' => $this->catatanPesanan]);

        $this->redirectRoute('pelanggan.checkout');
    }

    public function render(HitungTotal $hitungTotal): View
    {
        $keranjang = $this->ambilKeranjang();
        $semuaIds = $keranjang->items->pluck('id')->map(fn ($id) => (string) $id)->values()->all();
        $this->itemDipilih = array_values(array_intersect($this->itemDipilih, $semuaIds));

        $itemsTerpilih = $keranjang->items->filter(fn (ItemKeranjang $i) => in_array((string) $i->id, $this->itemDipilih, true));
        $subtotal = (int) $itemsTerpilih->sum(fn (ItemKeranjang $i) => $i->subtotal());
        $jumlahBarangTerpilih = (int) $itemsTerpilih->sum('qty');
        $diskon = ($subtotal > 0 && $keranjang->voucher && $keranjang->voucher->min_belanja <= $subtotal)
            ? $keranjang->voucher->hitungPotongan($subtotal)
            : 0;

        $rincian = $hitungTotal->hitung(
            subtotalProduk: $subtotal,
            jenisLayanan: LayananPesanan::tryFrom($keranjang->jenis_layanan) ?? LayananPesanan::DineIn,
            diskonVoucher: $diskon,
            ongkosKirim: 0,
            tierMember: auth()->user()?->member?->tier
        );

        return view('livewire.pelanggan.keranjang-belanja', compact('keranjang', 'rincian', 'jumlahBarangTerpilih'));
    }
}
