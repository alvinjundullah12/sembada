<?php

declare(strict_types=1);

namespace App\Livewire\Pelanggan;

use App\Enums\LayananPesanan;
use App\Enums\StatusPesanan;
use App\Models\AuditLog;
use App\Models\Pesanan;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PanelKonfirmasiLivewire extends Component
{
    public string $kode;

    public function mount(string $kode): void
    {
        $this->kode = $kode;
    }

    public function segarkan(): void
    {
        // Trigger re-render untuk mengambil status terbaru dari database
    }

    public function konfirmasiPesananDiterima(): void
    {
        $pesanan = Pesanan::with('pengiriman')
            ->where('kode', $this->kode)
            ->firstOrFail();

        if (
            $pesanan->jenis_layanan === LayananPesanan::Delivery
            && $pesanan->status === StatusPesanan::Dikirim
            && $pesanan->pengiriman !== null
            && $pesanan->pengiriman->status !== 'tiba'
        ) {
            $pesanan->pengiriman->update([
                'status' => 'tiba',
                'tiba_pada' => now(),
            ]);

            AuditLog::catat(
                aksi: 'pelanggan_konfirmasi_delivery_diterima',
                objekTipe: 'pesanan',
                objekId: $pesanan->id,
                alasan: "Pelanggan mengonfirmasi pesanan delivery #{$pesanan->kode} telah diterima."
            );
        }
    }

    public function render(): View
    {
        $pesanan = Pesanan::with([
            'items.produk',
            'pembayaran',
            'meja',
            'pengiriman',
            'riwayatStatus',
            'voucher',
            'user.member',
        ])
            ->where('kode', $this->kode)
            ->firstOrFail();

        $sudahFinal = in_array($pesanan->status, [
            StatusPesanan::Selesai,
            StatusPesanan::Dibatalkan,
            StatusPesanan::Kedaluwarsa,
        ], true);

        return view('livewire.pelanggan.panel-konfirmasi-livewire', [
            'pesanan' => $pesanan,
            'sudahFinal' => $sudahFinal,
        ]);
    }
}
