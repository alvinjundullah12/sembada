<?php

declare(strict_types=1);

namespace App\Livewire\Pelanggan;

use App\Enums\LayananPesanan;
use App\Enums\StatusPesanan;
use App\Models\AuditLog;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Ulasan;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.pelanggan')]
#[Title('Lacak Pesanan Real-Time · Sembada Caffe & Eatery')]
class LacakPesananLivewire extends Component
{
    public string $kodeCari = '';
    public string $teleponVerifikasi = '';
    public ?Pesanan $pesanan = null;
    public string $pesanGalat = '';
    public array $ratingInput = [];
    public array $komentarInput = [];
    public ?string $pesanUlasanSukses = null;

    public function mount(): void
    {
        $kodeUrl = request()->query('kode');
        if (is_string($kodeUrl) && trim($kodeUrl) !== '') {
            $this->kodeCari = ltrim(strtoupper(trim($kodeUrl)), '# ');
            $this->muatPesanan();
            return;
        }

        if (auth()->check()) {
            $pesananTerakhir = Pesanan::with(['items.produk', 'pembayaran', 'meja', 'pengiriman', 'alamat', 'riwayatStatus', 'ulasan'])
                ->where('user_id', auth()->id())
                ->orderByDesc('dibuat_pada')
                ->orderByDesc('id')
                ->first();

            if ($pesananTerakhir !== null) {
                $this->pesanan = $pesananTerakhir;
                $this->kodeCari = $pesananTerakhir->kode;
                $this->siapkanInputUlasan();
            }
        }
    }

    private function siapkanInputUlasan(): void
    {
        if ($this->pesanan === null) {
            return;
        }

        $ulasanByProduk = $this->pesanan->ulasan->keyBy('produk_id');
        foreach ($this->pesanan->items as $item) {
            $pid = (string) $item->produk_id;
            if ($pid === '') {
                continue;
            }
            $existing = $ulasanByProduk->get($pid);
            if (!array_key_exists($pid, $this->ratingInput)) {
                $this->ratingInput[$pid] = $existing ? (int) $existing->rating : 5;
            }
            if (!array_key_exists($pid, $this->komentarInput)) {
                $this->komentarInput[$pid] = $existing ? (string) $existing->komentar : '';
            }
        }
    }

    public function cariPesanan(): void
    {
        $this->kodeCari = ltrim(strtoupper(trim($this->kodeCari)), '# ');
        $this->muatPesanan();
    }

    public function muatPesanan(): void
    {
        $this->pesanGalat = '';
        $kodeBersih = ltrim(strtoupper(trim($this->kodeCari)), '# ');

        if ($kodeBersih === '') {
            $this->pesanan = null;
            return;
        }

        $temuan = Pesanan::with(['items.produk', 'pembayaran', 'meja', 'pengiriman', 'alamat', 'riwayatStatus', 'ulasan'])
            ->where('kode', $kodeBersih)
            ->first();

        if ($temuan === null) {
            $this->pesanan = null;
            $this->pesanGalat = "Pesanan dengan kode #{$kodeBersih} tidak ditemukan. Pastikan kode sesuai nota Anda.";
            return;
        }

        $user = auth()->user();
        $adalahPemilikAtauStaf = $user !== null && ($user->id === $temuan->user_id || $user->adalahAdminAtauKasir());

        if (!$adalahPemilikAtauStaf && $this->teleponVerifikasi !== '') {
            $empatDigit = substr(preg_replace('/\D/', '', $temuan->telepon_pemesan), -4);
            $inputDigit = substr(preg_replace('/\D/', '', $this->teleponVerifikasi), -4);
            if ($empatDigit !== $inputDigit) {
                $this->pesanan = null;
                $this->pesanGalat = '4 digit terakhir nomor telepon pemesan tidak cocok.';
                return;
            }
        }

        $this->pesanan = $temuan;
        $this->siapkanInputUlasan();
    }

    public function konfirmasiPesananDiterima(): void
    {
        if ($this->pesanan === null) {
            return;
        }

        $pesanan = Pesanan::with('pengiriman')->find($this->pesanan->id);
        if (
            $pesanan !== null
            && $pesanan->jenis_layanan === LayananPesanan::Delivery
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

            $this->muatPesanan();
        }
    }

    public function kirimUlasan(string $produkId, int $rating = 5, string $komentar = ''): void
    {
        if (!auth()->check() || $this->pesanan === null || $this->pesanan->user_id !== auth()->id()) {
            return;
        }

        if ($this->pesanan->status !== StatusPesanan::Selesai) {
            return;
        }

        $this->pesanan->loadMissing('items');
        if (!$this->pesanan->items->contains('produk_id', $produkId)) {
            return;
        }

        $rating = max(1, min(5, $rating));
        $komentar = trim($komentar);

        if (mb_strlen($komentar) < 5) {
            $this->addError("komentarInput.{$produkId}", 'Tuliskan ulasan minimal 5 karakter mengenai cita rasa atau penyajian.');
            return;
        }

        $this->ratingInput[$produkId] = $rating;
        $this->komentarInput[$produkId] = $komentar;

        DB::transaction(function () use ($produkId, $rating, $komentar): void {
            Ulasan::query()->updateOrCreate(
                [
                    'pesanan_id' => $this->pesanan->id,
                    'produk_id' => $produkId,
                    'user_id' => auth()->id(),
                ],
                [
                    'rating' => $rating,
                    'komentar' => $komentar,
                ]
            );

            $produk = Produk::query()->find($produkId);
            if ($produk !== null) {
                $stats = Ulasan::query()
                    ->where('produk_id', $produk->id)
                    ->selectRaw('AVG(rating) as rata, COUNT(*) as jumlah')
                    ->first();

                $produk->update([
                    'rating_rata' => round((float) ($stats->rata ?? 5), 2),
                    'jumlah_ulasan' => (int) ($stats->jumlah ?? 1),
                ]);
            }
        });

        $this->pesanan->refresh()->load(['items.produk', 'pembayaran', 'meja', 'pengiriman', 'alamat', 'riwayatStatus', 'ulasan']);
        $this->pesanUlasanSukses = 'Ulasan tersimpan!';
        $this->dispatch('toast', pesan: 'Terima kasih! Rating & ulasan Anda berhasil disimpan.', tipe: 'sukses');
    }

    public function render(): View
    {
        return view('livewire.pelanggan.lacak-pesanan');
    }
}
