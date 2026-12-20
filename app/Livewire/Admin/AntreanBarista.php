<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Services\Pesanan\UbahStatusPesanan;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class AntreanBarista extends Component
{
    public string $filterLayanan = '';

    public function majukanStatus(string $pesananId, string $statusTarget, UbahStatusPesanan $service): void
    {
        abort_if(auth()->user()?->adalahOwner(), 403, 'Akses dikunci: Owner hanya memiliki izin lihat saja (read-only).');

        $pesanan = Pesanan::findOrFail($pesananId);
        $statusBaru = StatusPesanan::from($statusTarget);

        $service->eksekusi(
            pesanan: $pesanan,
            statusBaru: $statusBaru,
            catatan: 'Diperbarui dari layar Antrean Barista oleh ' . (auth()->user()?->nama ?? 'Barista')
        );

        $this->dispatch('toast', pesan: "Tiket {$pesanan->kode} diubah ke {$statusBaru->label()}.");
    }

    public function render(): View
    {
        $antrean = Pesanan::with(['items', 'meja'])
            ->whereIn('status', [
                StatusPesanan::Lunas->value,
                StatusPesanan::Diproses->value,
                StatusPesanan::SiapDiambil->value,
            ])
            ->when($this->filterLayanan !== '', fn ($q) => $q->where('jenis_layanan', $this->filterLayanan))
            ->orderBy('dibuat_pada')
            ->get();

        return view('livewire.admin.antrean-barista', [
            'antrean' => $antrean,
        ]);
    }
}
