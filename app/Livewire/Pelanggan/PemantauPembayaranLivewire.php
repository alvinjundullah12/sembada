<?php

declare(strict_types=1);

namespace App\Livewire\Pelanggan;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PemantauPembayaranLivewire extends Component
{
    public string $kode;

    public function mount(string $kode): void
    {
        $this->kode = $kode;
    }

    public function cekStatus(): void
    {
        $pesanan = Pesanan::query()->where('kode', $this->kode)->first();
        if ($pesanan === null) {
            return;
        }

        if (in_array($pesanan->status, [
            StatusPesanan::Lunas,
            StatusPesanan::Diproses,
            StatusPesanan::SiapDiambil,
            StatusPesanan::Dikirim,
            StatusPesanan::Selesai,
        ], true)) {
            $this->redirectRoute('pelanggan.konfirmasi', ['kode' => $pesanan->kode]);
            return;
        }

        if (in_array($pesanan->status, [
            StatusPesanan::Dibatalkan,
            StatusPesanan::Kedaluwarsa,
        ], true)) {
            $this->redirectRoute('pelanggan.pembayaran', ['kode' => $pesanan->kode]);
        }
    }

    public function render(): View
    {
        return view('livewire.pelanggan.pemantau-pembayaran-livewire');
    }
}
