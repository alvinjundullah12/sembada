<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pelanggan;

use App\Enums\LayananPesanan;
use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReservasiMejaRequest;
use App\Models\CounterKode;
use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Meja;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Reservasi;
use App\Models\TiketBantuan;
use App\Models\Ulasan;
use App\Models\Voucher;
use App\Services\Loyalitas\VoucherService;
use App\Services\Pembayaran\FakeGateway;
use App\Services\Pesanan\PembayaranWebhookService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HalamanPelangganController extends Controller
{
    public function beranda(): View
    {
        $menuUnggulan = Produk::with(['kategori', 'varian'])
            ->where('unggulan', true)
            ->where('tersedia', true)
            ->take(3)
            ->get();

        $produkPopuler = Produk::with(['kategori', 'varian'])
            ->where('tersedia', true)
            ->orderByDesc('total_terjual')
            ->take(8)
            ->get();

        $voucherPromo = Voucher::query()
            ->masihBerlaku()
            ->orderBy('min_belanja')
            ->take(3)
            ->get();

        $ulasanTerbaru = Ulasan::with(['user', 'produk'])
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('pelanggan.beranda', compact('menuUnggulan', 'produkPopuler', 'voucherPromo', 'ulasanTerbaru'));
    }

    public function katalog(Request $request): View
    {
        $kategoriList = Kategori::query()
            ->where('aktif', true)
            ->withCount('produk')
            ->orderBy('urutan')
            ->get();

        if ($request->filled('meja')) {
            $meja = Meja::query()->where('nomor_meja', $request->string('meja')->toString())->first();
            if ($meja !== null) {
                session(['meja_terpilih_id' => $meja->id, 'layanan_terpilih' => LayananPesanan::DineIn->value]);
            }
        }

        $kueri = Produk::with(['kategori', 'varian', 'resep.bahanBaku']);

        $kategoriSlugList = collect((array) $request->input('kategori_list', []))
            ->merge($request->filled('kategori') ? [$request->string('kategori')->toString()] : [])
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (!empty($kategoriSlugList)) {
            $kueri->whereHas('kategori', fn ($q) => $q->whereIn('slug', $kategoriSlugList));
        }

        if ($request->filled('cari')) {
            $kata = '%' . trim($request->string('cari')->toString()) . '%';
            $kueri->where(function ($q) use ($kata): void {
                $q->where('nama', 'like', $kata)
                    ->orWhere('deskripsi', 'like', $kata)
                    ->orWhere('origin', 'like', $kata);
            });
        }

        if ($request->filled('harga')) {
            match ($request->string('harga')->toString()) {
                'bawah-30' => $kueri->where('harga_dasar', '<', 30000),
                '30-45' => $kueri->whereBetween('harga_dasar', [30000, 45000]),
                'atas-45' => $kueri->where('harga_dasar', '>', 45000),
                default => null,
            };
        } elseif ($request->filled('harga_maks')) {
            $kueri->where('harga_dasar', '<=', (int) $request->input('harga_maks'));
        }

        if ($request->filled('rating_min')) {
            $kueri->where('rating_rata', '>=', (float) $request->input('rating_min'));
        }

        // GoFood Standard: Urutkan produk yang habis (tersedia = 0) ke urutan paling bawah
        $kueri->orderByRaw("CASE WHEN tersedia = 1 THEN 0 ELSE 1 END ASC");

        $urut = $request->string('urut', 'populer')->toString();
        match ($urut) {
            'harga_rendah' => $kueri->orderBy('harga_dasar'),
            'harga_tinggi' => $kueri->orderByDesc('harga_dasar'),
            'rating' => $kueri->orderByDesc('rating_rata'),
            default => $kueri->orderByDesc('unggulan')->orderByDesc('total_terjual'),
        };

        $produkList = $kueri->paginate(12)->withQueryString();
        // Pastikan dalam halaman ini, produk yang kehabisan bahan baku (BOM) juga berada di bagian bawah
        $produkList->setCollection(
            $produkList->getCollection()->sortBy(fn (Produk $p) => $p->apakahHabis() ? 1 : 0)->values()
        );

        $semuaProdukList = Produk::query()
            ->with(['kategori', 'resep.bahanBaku'])
            ->orderByRaw("CASE WHEN tersedia = 1 THEN 0 ELSE 1 END ASC")
            ->orderByDesc('unggulan')
            ->orderByDesc('total_terjual')
            ->get()
            ->map(function (Produk $p): array {
                $skuPrefix = strtoupper(substr((string) ($p->sku ?? ''), 0, 6));
                $katNama = strtolower((string) ($p->kategori?->nama ?? ''));
                $tagLabel = match (true) {
                    (bool) $p->unggulan => 'SIGNATURE',
                    str_starts_with($skuPrefix, 'SMB-BN') || str_contains($katNama, 'roastery') => 'ROASTERY',
                    str_contains($katNama, 'manual brew') => 'MANUAL BREW',
                    str_starts_with($skuPrefix, 'SMB-NC') || str_contains($katNama, 'non-kopi') => 'NON-KOPI',
                    str_starts_with($skuPrefix, 'SMB-TP') || str_contains($katNama, 'topping') => 'TOPPING',
                    str_starts_with($skuPrefix, 'SMB-PS') || str_contains($katNama, 'pastry') || str_contains($katNama, 'camilan') => 'CAMILAN',
                    str_starts_with($skuPrefix, 'SMB-FD') || str_contains($katNama, 'hidangan') || str_contains($katNama, 'makan') => 'EATERY',
                    default => 'SIGNATURE',
                };

                $habis = $p->apakahHabis();
                $stock = $p->hitungStokTersedia();

                return [
                    'id' => (string) $p->id,
                    'nama' => (string) $p->nama,
                    'slug' => (string) $p->slug,
                    'deskripsi' => (string) ($p->deskripsi ?? ''),
                    'harga' => (int) $p->harga_dasar,
                    'harga_format' => format_rupiah($p->harga_dasar),
                    'kategori' => (string) ($p->kategori?->nama ?? 'Sembada Signature'),
                    'tag' => $tagLabel,
                    'gambar' => (string) $p->urlGambar(),
                    'rating' => number_format((float) ($p->rating_rata ?: 4.8), 1),
                    'habis' => $habis,
                    'stock' => $stock,
                    'tersedia' => (bool) $p->tersedia,
                    'unggulan' => (bool) $p->unggulan,
                ];
            })
            ->sortBy(fn ($it) => ($it['stock'] === 0 || $it['habis']) ? 1 : 0)
            ->values();

        return view('pelanggan.katalog', compact('kategoriList', 'produkList', 'kategoriSlugList', 'semuaProdukList'));
    }

    public function cariMenuLive(Request $request): JsonResponse
    {
        $kata = trim((string) $request->input('q', ''));
        $kueri = Produk::query()->with(['kategori', 'resep.bahanBaku']);

        if ($kata !== '') {
            $wildcard = '%' . $kata . '%';
            $kueri->where(function ($q) use ($wildcard): void {
                $q->where('nama', 'like', $wildcard)
                    ->orWhere('deskripsi', 'like', $wildcard)
                    ->orWhere('origin', 'like', $wildcard);
            });
        }

        $items = $kueri->orderByRaw("CASE WHEN tersedia = 1 THEN 0 ELSE 1 END ASC")
            ->orderByDesc('unggulan')
            ->orderByDesc('total_terjual')
            ->limit(12)
            ->get()
            ->map(function (Produk $p): array {
                $skuPrefix = strtoupper(substr((string) ($p->sku ?? ''), 0, 6));
                $katNama = strtolower((string) ($p->kategori?->nama ?? ''));
                $tagLabel = match (true) {
                    (bool) $p->unggulan => 'SIGNATURE',
                    str_starts_with($skuPrefix, 'SMB-BN') || str_contains($katNama, 'roastery') => 'ROASTERY',
                    str_contains($katNama, 'manual brew') => 'MANUAL BREW',
                    str_starts_with($skuPrefix, 'SMB-NC') || str_contains($katNama, 'non-kopi') => 'NON-KOPI',
                    str_starts_with($skuPrefix, 'SMB-TP') || str_contains($katNama, 'topping') => 'TOPPING',
                    str_starts_with($skuPrefix, 'SMB-PS') || str_contains($katNama, 'pastry') || str_contains($katNama, 'camilan') => 'CAMILAN',
                    str_starts_with($skuPrefix, 'SMB-FD') || str_contains($katNama, 'hidangan') || str_contains($katNama, 'makan') => 'EATERY',
                    default => 'SIGNATURE',
                };

                $habis = $p->apakahHabis();
                $stock = $p->hitungStokTersedia();

                return [
                    'id' => (string) $p->id,
                    'nama' => (string) $p->nama,
                    'slug' => (string) $p->slug,
                    'deskripsi' => (string) ($p->deskripsi ?? ''),
                    'harga' => (int) $p->harga_dasar,
                    'harga_format' => format_rupiah($p->harga_dasar),
                    'kategori' => (string) ($p->kategori?->nama ?? 'Sembada Signature'),
                    'tag' => $tagLabel,
                    'gambar' => (string) $p->urlGambar(),
                    'rating' => number_format((float) ($p->rating_rata ?: 4.8), 1),
                    'habis' => $habis,
                    'stock' => $stock,
                    'tersedia' => (bool) $p->tersedia,
                    'unggulan' => (bool) $p->unggulan,
                ];
            })
            ->sortBy(fn ($it) => ($it['stock'] === 0 || $it['habis']) ? 1 : 0)
            ->values();

        return response()->json([
            'status' => 'success',
            'query' => $kata,
            'total' => count($items),
            'data' => $items,
        ]);
    }

    public function halamanPembayaran(string $kode): View
    {
        $pesanan = Pesanan::with(['items', 'pembayaran', 'meja', 'pengiriman'])
            ->where('kode', $kode)
            ->firstOrFail();

        return view('pelanggan.pembayaran', compact('pesanan'));
    }

    public function simulasiBayarGateway(Request $request, string $kode): RedirectResponse
    {
        $pesanan = Pesanan::with('pembayaran')->where('kode', $kode)->firstOrFail();
        $hasil = $request->string('hasil', 'settlement')->toString();

        $signature = FakeGateway::buatSignatureUntukSimulasi($pesanan->kode, (int) $pesanan->total_akhir, '200');

        $webhookRequest = Request::create('/api/webhooks/pembayaran', 'POST', [
            'transaction_id' => $pesanan->pembayaran?->referensi_eksternal ?? ('FAKE-' . $pesanan->kode),
            'order_id' => $pesanan->kode,
            'status_code' => '200',
            'gross_amount' => (string) $pesanan->total_akhir,
            'transaction_status' => $hasil,
            'signature_key' => $signature,
        ]);

        app(\App\Http\Controllers\Webhook\PembayaranWebhookController::class)->tangani($webhookRequest);

        if ($hasil === 'settlement') {
            return redirect()->route('pelanggan.konfirmasi', ['kode' => $pesanan->kode])
                ->with('sukses', 'Pembayaran berhasil dikonfirmasi secara real-time!');
        }

        return redirect()->route('pelanggan.pembayaran', ['kode' => $pesanan->kode])
            ->with('galat', 'Simulasi status pembayaran diperbarui menjadi: ' . strtoupper($hasil));
    }

    public function halamanKonfirmasi(string $kode): View
    {
        $pesanan = Pesanan::with(['items.produk', 'pembayaran', 'meja', 'pengiriman', 'riwayatStatus', 'voucher'])
            ->where('kode', $kode)
            ->firstOrFail();

        return view('pelanggan.konfirmasi', compact('pesanan'));
    }

    public function unduhStrukPdf(Request $request, string $kode): Response
    {
        $pesanan = Pesanan::with(['items', 'pembayaran', 'meja'])
            ->where('kode', $kode)
            ->firstOrFail();

        $pdf = Pdf::loadView('pelanggan.pdf.struk', compact('pesanan'))
            ->setPaper('a5', 'portrait');

        if ($request->boolean('preview') || $request->boolean('stream')) {
            return $pdf->stream("Struk-Sembada-{$pesanan->kode}.pdf");
        }

        return $pdf->download("Struk-Sembada-{$pesanan->kode}.pdf");
    }

    public function pesanLagi(Request $request, string $kode): RedirectResponse
    {
        $pesananLama = Pesanan::with('items.produk')->where('kode', $kode)->firstOrFail();

        $keranjang = Keranjang::query()->firstOrCreate([
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : $request->session()->getId(),
        ]);

        foreach ($pesananLama->items as $item) {
            if ($item->produk && $item->produk->tersedia) {
                $keranjang->items()->create([
                    'produk_id' => $item->produk_id,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->produk->harga_dasar,
                    'opsi_kustom' => $item->modifier_snapshot,
                    'catatan_item' => $item->catatan_item,
                ]);
            }
        }

        return redirect()->route('pelanggan.keranjang')->with('sukses', "Item dari pesanan {$pesananLama->kode} telah dimasukkan kembali ke keranjang.");
    }

    public function cerita(): View
    {
        return view('pelanggan.konten.cerita');
    }

    public function tentang(): View
    {
        return view('pelanggan.konten.tentang');
    }

    public function lokasi(): View
    {
        $daftarMeja = Meja::query()->orderBy('nomor_meja')->get();
        return view('pelanggan.konten.lokasi', compact('daftarMeja'));
    }

    public function simpanReservasi(ReservasiMejaRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user === null) {
            return redirect()->route('masuk')->with('galat', 'Silakan masuk atau daftar akun Member Sembada terlebih dahulu untuk melakukan reservasi meja.');
        }

        $data = $request->validated();
        $kode = CounterKode::buatKodeBerikutnya('RSV');
        $wajibDp = (int) $data['jumlah_orang'] >= 6;
        $catatanFinal = trim((string) ($data['catatan'] ?? ''));

        if ($wajibDp) {
            $infoDp = '[Wajib DP Rombongan Rp100.000 · Metode: ' . ($data['metode_dp'] ?? 'Transfer BCA') . ']';
            $catatanFinal = $catatanFinal !== '' ? "{$infoDp} {$catatanFinal}" : $infoDp;
        }

        Reservasi::query()->create([
            'kode_reservasi' => $kode,
            'user_id' => auth()->id(),
            'nama_tamu' => $data['nama_tamu'],
            'telepon_tamu' => $data['telepon_tamu'],
            'email_tamu' => $data['email_tamu'] ?? auth()->user()?->email,
            'tanggal' => $data['tanggal'],
            'jam_wib' => $data['jam_wib'],
            'jumlah_orang' => $data['jumlah_orang'],
            'area_pilihan' => $data['area_pilihan'],
            'catatan' => $catatanFinal !== '' ? $catatanFinal : null,
            'status' => 'terkonfirmasi',
        ]);

        $pesanSukses = $wajibDp
            ? "Reservasi rombongan berhasil tercatat dengan kode {$kode}. Mohon selesaikan/konfirmasi DP Rp100.000 via WhatsApp kafe sebelum jam kedatangan."
            : "Reservasi meja Anda berhasil tercatat dengan kode {$kode}. Meja ditahan maksimal 20 menit dari jam kedatangan!";

        return back()->with('sukses', $pesanSukses);
    }

    public function promo(Request $request): View
    {
        $daftarVoucher = Voucher::query()->masihBerlaku()->orderBy('min_belanja')->get();

        $user = $request->user()?->load('member');
        $memberPoin = (int) ($user?->member?->poin_aktif ?? 0);

        // Hanya member terautentikasi yang dapat memiliki status "Sudah Diklaim"
        // Tamu (guest) TIDAK PERNAH memiliki voucher terstatus "Sudah Diklaim"
        $voucherDiklaimIds = $user
            ? $user->voucherMember()->pluck('voucher_id')->all()
            : [];

        $voucherTerpakaiIds = $user
            ? $user->voucherMember()->where('status', 'terpakai')->pluck('voucher_id')->all()
            : [];

        $pesananSelesaiCount = $user
            ? Pesanan::query()
                ->where('user_id', $user->id)
                ->whereIn('status', [
                    StatusPesanan::Lunas->value,
                    StatusPesanan::Diproses->value,
                    StatusPesanan::SiapDiambil->value,
                    StatusPesanan::Selesai->value,
                ])
                ->count()
            : 0;

        $stampSaatIni = $user
            ? ($pesananSelesaiCount > 0 && $pesananSelesaiCount % 10 === 0 ? 10 : $pesananSelesaiCount % 10)
            : 0;

        return view('pelanggan.konten.promo', compact(
            'daftarVoucher',
            'stampSaatIni',
            'memberPoin',
            'voucherDiklaimIds',
            'voucherTerpakaiIds'
        ));
    }

    public function terapkanKodePromo(Request $request, VoucherService $voucherService): RedirectResponse
    {
        $validated = $request->validate([
            'kode_voucher' => ['required', 'string', 'max:40'],
        ], [
            'kode_voucher.required' => 'Masukkan kode voucher promo yang ingin diterapkan.',
        ]);

        $user = $request->user();
        if ($user === null) {
            return redirect()->route('masuk')->with('galat', 'Silakan masuk ke akun Member Sembada terlebih dahulu untuk menukarkan kupon voucher.');
        }

        $kode = strtoupper(trim($validated['kode_voucher']));
        $voucher = Voucher::query()->where('kode', $kode)->first();

        if ($voucher === null || !$voucher->masihBerlaku()) {
            return back()->withInput()->with('galat', "Kode voucher \"{$kode}\" tidak ditemukan, sudah kedaluwarsa, atau kuotanya telah habis.");
        }

        if ($voucher->harga_tukar_poin > 0) {
            return redirect()->route('akun.voucher')->with('sukses', "Voucher {$voucher->kode} membutuhkan {$voucher->harga_tukar_poin} Beans Poin. Silakan tukar di halaman Voucher Member.");
        }

        try {
            $voucherService->klaimVoucherUntukMember($user, $voucher);
            session(['kode_voucher_promo' => $voucher->kode]);

            return back()->with('sukses', "Voucher {$voucher->kode} ({$voucher->nama}) berhasil diklaim & tersimpan di akun Member Anda!");
        } catch (ValidationException $e) {
            $pesanError = collect($e->errors())->flatten()->first();
            if ($pesanError === 'Voucher telah digunakan.') {
                return back()->with('galat', "Voucher {$voucher->kode} telah digunakan.");
            }

            return back()->with('sukses', "Voucher {$voucher->kode} sudah pernah Anda klaim dan siap digunakan!");
        }
    }

    public function klaimPromo(Request $request, Voucher $voucher, VoucherService $voucherService): RedirectResponse
    {
        $user = $request->user();

        // KETENTUAN UTAMA: Pengunjung tamu (guest) TIDAK BISA mengklaim promo. Wajib login akun Member!
        if ($user === null) {
            return redirect()->route('masuk')->with('galat', "Silakan masuk atau daftar akun Member Sembada terlebih dahulu untuk mengklaim promo {$voucher->kode}.");
        }

        if ($voucher->harga_tukar_poin > 0) {
            return redirect()->route('akun.voucher')->with('info', "Voucher {$voucher->kode} memerlukan penukaran {$voucher->harga_tukar_poin} Beans Poin di Dompet Member Anda.");
        }

        try {
            $voucherService->klaimVoucherUntukMember($user, $voucher);
            session(['kode_voucher_promo' => $voucher->kode]);

            return back()->with('sukses', "Voucher {$voucher->kode} berhasil diklaim & tersimpan di akun Member Anda!");
        } catch (ValidationException $e) {
            $pesanError = collect($e->errors())->flatten()->first();
            if ($pesanError === 'Voucher telah digunakan.') {
                return back()->with('galat', "Voucher {$voucher->kode} telah digunakan.");
            }

            session(['kode_voucher_promo' => $voucher->kode]);

            return back()->with('sukses', "Voucher {$voucher->kode} sudah pernah Anda klaim dan siap digunakan di pesanan!");
        }
    }

    public function bantuan(): View
    {
        return view('pelanggan.konten.bantuan');
    }

    public function kirimTiketBantuan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:120'],
            'email_pengirim' => ['required', 'email', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'subjek' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $nomor = CounterKode::buatKodeBerikutnya('TKT');

        TiketBantuan::query()->create(array_merge($validated, [
            'nomor_tiket' => $nomor,
            'user_id' => auth()->id(),
            'status' => 'terbuka',
        ]));

        return back()->with('sukses', "Pesan bantuan Anda telah diterima dengan nomor tiket {$nomor}. Tim Sembada akan segera merespons.");
    }

    public function syaratKetentuan(): View
    {
        return view('pelanggan.legal.syarat');
    }

    public function kebijakanPrivasi(): View
    {
        return view('pelanggan.legal.privasi');
    }

    public function offline(): View
    {
        $produkCache = Produk::with('kategori')->where('tersedia', true)->take(6)->get();
        return view('pelanggan.offline', compact('produkCache'));
    }
}
