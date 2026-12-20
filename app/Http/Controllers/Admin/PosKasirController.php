<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Enums\TierMember;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CounterKode;
use App\Models\ItemPesanan;
use App\Models\Kategori;
use App\Models\Meja;
use App\Models\Member;
use App\Models\MutasiKas;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Outlet;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Reservasi;
use App\Models\ShiftKasir;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PosKasirController extends Controller
{
    private function ambilOutletAktif(): Outlet
    {
        return Outlet::query()->first() ?? Outlet::query()->create([
            'kode' => 'OUT-001',
            'nama' => 'Sembada Caffe & Eatery - Outlet Utama',
            'slug' => 'outlet-utama',
            'alamat' => 'Jl. Kaliurang KM 5.2 No. 18, Sleman, D.I. Yogyakarta',
            'telepon' => '0274-889911',
            'aktif' => true,
        ]);
    }

    private function ambilShiftAktif(Outlet $outlet): ?ShiftKasir
    {
        return ShiftKasir::query()
            ->where('outlet_id', $outlet->id)
            ->where('status', 'buka')
            ->latest('waktu_buka')
            ->first();
    }

    public function formBukaShift(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $outlet = $this->ambilOutletAktif();

        if ($this->ambilShiftAktif($outlet) !== null) {
            return redirect()->route('admin.pos.kasir');
        }

        $riwayatShift = ShiftKasir::query()
            ->with('kasir')
            ->where('outlet_id', $outlet->id)
            ->where('status', '!=', 'buka')
            ->latest('waktu_tutup')
            ->take(3)
            ->get();

        return view('admin.pos.buka-shift', [
            'kasirUser' => $user,
            'outlet' => $outlet,
            'riwayatShift' => $riwayatShift,
        ]);
    }

    public function kasir(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            return redirect()->route('admin.pos.shift.buka.form');
        }

        $daftarKategori = Kategori::query()->orderBy('urutan')->get();

        $daftarProduk = Produk::with(['kategori', 'varian', 'resep.bahanBaku'])
            ->orderByRaw("CASE WHEN tersedia = 1 THEN 0 ELSE 1 END ASC")
            ->orderBy('kategori_id')
            ->orderBy('nama')
            ->get()
            ->map(function (Produk $p) {
                $sku = strtoupper((string) ($p->sku ?? ''));
                $nama = strtolower((string) ($p->nama ?? ''));
                $katNama = strtolower((string) ($p->kategori?->nama ?? ''));

                $tipeKategori = match (true) {
                    str_starts_with($sku, 'SMB-FD') || str_contains($katNama, 'hidangan') || str_contains($katNama, 'makan') => 'makanan',
                    str_starts_with($sku, 'SMB-PS') || str_starts_with($sku, 'SMB-TP') || str_contains($katNama, 'pastry') || str_contains($katNama, 'camilan') || str_contains($katNama, 'topping') => 'camilan',
                    str_starts_with($sku, 'SMB-NC') || str_contains($katNama, 'non-kopi') || str_contains($nama, 'matcha') || str_contains($nama, 'hojicha') || str_contains($nama, 'tea') || (str_contains($nama, 'susu') && !str_contains($nama, 'kopi')) => 'non_coffee',
                    default => 'coffee',
                };

                $kategoriBadge = match ($tipeKategori) {
                    'makanan' => 'Makanan',
                    'camilan' => 'Camilan',
                    'non_coffee' => 'Non-coffee',
                    default => 'Coffee',
                };

                $stock = $p->hitungStokTersedia();
                $habis = $p->apakahHabis();

                $arr = $p->toArray();
                $arr['gambar_url'] = $p->urlGambar();
                $arr['tipe_kategori'] = $tipeKategori;
                $arr['kategori_badge'] = $kategoriBadge;
                $arr['harga_format'] = 'Rp' . number_format($p->harga_dasar, 0, ',', '.');
                $arr['stock'] = $stock;
                $arr['habis'] = $habis;
                $arr['tersedia'] = (bool) $p->tersedia;
                return $arr;
            })
            ->sortBy(fn ($item) => ($item['stock'] === 0 || $item['habis'] || !$item['tersedia']) ? 1 : 0)
            ->values();

        $pesananTersimpan = Pesanan::with(['items.produk'])
            ->where('status', StatusPesanan::MenungguPembayaran->value)
            ->whereDate('created_at', now()->today())
            ->latest()
            ->get();

        $daftarMeja = Meja::query()->orderBy('nomor_meja')->get();

        $pesananDiedit = null;
        $editId = $request->input('edit_pesanan_id', $request->input('pesanan_id'));
        if (!empty($editId)) {
            $pesananDiedit = Pesanan::with(['items.produk', 'user.member', 'meja'])
                ->find($editId);
        }

        return view('admin.pos.kasir', [
            'shiftAktif' => $shiftAktif,
            'daftarKategori' => $daftarKategori,
            'daftarProduk' => $daftarProduk,
            'pesananTersimpan' => $pesananTersimpan,
            'daftarMeja' => $daftarMeja,
            'kasirUser' => $user,
            'outlet' => $outlet,
            'pesananDiedit' => $pesananDiedit,
        ]);
    }

    public function pesanan(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            return redirect()->route('admin.pos.shift.buka.form');
        }

        $filterStatus = $request->input('status', 'semua');
        $filterTanggal = $request->input('tanggal', 'hari_ini');
        $cari = trim((string) $request->input('q', ''));

        $query = Pesanan::with(['items.produk', 'pembayaran', 'meja', 'user.member', 'pengiriman']);

        if ($filterTanggal === 'hari_ini') {
            $query->whereDate('created_at', now()->today());
        } elseif ($filterTanggal === 'kemarin') {
            $query->whereDate('created_at', now()->subDay()->toDateString());
        } elseif ($filterTanggal === '7_hari') {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        if ($filterStatus === 'belum_bayar') {
            $query->where('status', StatusPesanan::MenungguPembayaran->value);
        } elseif ($filterStatus === 'lunas') {
            $query->where('status', StatusPesanan::Lunas->value);
        } elseif ($filterStatus === 'diproses') {
            $query->where('status', StatusPesanan::Diproses->value);
        } elseif ($filterStatus === 'siap') {
            $query->where('status', StatusPesanan::SiapDiambil->value);
        } elseif ($filterStatus === 'selesai') {
            $query->where('status', StatusPesanan::Selesai->value);
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari): void {
                $q->where('kode', 'like', "%{$cari}%")
                    ->orWhere('nama_pemesan', 'like', "%{$cari}%")
                    ->orWhere('telepon_pemesan', 'like', "%{$cari}%")
                    ->orWhereHas('meja', fn ($m) => $m->where('nomor_meja', 'like', "%{$cari}%"));
            });
        }

        $daftarPesanan = $query->latest()->get();

        // Top KPI counts today
        $kpiBelumBayar = Pesanan::whereDate('created_at', now()->today())
            ->where('status', StatusPesanan::MenungguPembayaran->value)
            ->count();
        $kpiLunas = Pesanan::whereDate('created_at', now()->today())
            ->where('status', StatusPesanan::Lunas->value)
            ->count();
        $kpiDiproses = Pesanan::whereDate('created_at', now()->today())
            ->where('status', StatusPesanan::Diproses->value)
            ->count();
        $kpiSiap = Pesanan::whereDate('created_at', now()->today())
            ->where('status', StatusPesanan::SiapDiambil->value)
            ->count();
        $kpiSelesai = Pesanan::whereDate('created_at', now()->today())
            ->where('status', StatusPesanan::Selesai->value)
            ->count();
        $totalSemua = $daftarPesanan->count();

        // Selected order for inspector pane
        $selectedId = $request->input('selected_id');
        $selectedPesanan = null;
        if ($selectedId) {
            $selectedPesanan = $daftarPesanan->firstWhere('id', $selectedId);
        }
        if (!$selectedPesanan && $daftarPesanan->isNotEmpty()) {
            $selectedPesanan = $daftarPesanan->first();
        }

        return view('admin.pos.pesanan', [
            'shiftAktif' => $shiftAktif,
            'kasirUser' => $user,
            'outlet' => $outlet,
            'daftarPesanan' => $daftarPesanan,
            'selectedPesanan' => $selectedPesanan,
            'filterStatus' => $filterStatus,
            'filterTanggal' => $filterTanggal,
            'cari' => $cari,
            'kpiBelumBayar' => $kpiBelumBayar,
            'kpiLunas' => $kpiLunas,
            'kpiDiproses' => $kpiDiproses,
            'kpiSiap' => $kpiSiap,
            'kpiSelesai' => $kpiSelesai,
            'totalSemua' => $totalSemua,
        ]);
    }

    public function notifPesananOnline(): JsonResponse
    {
        $orders = Pesanan::query()
            ->whereNull('kasir_id')
            ->where('status', StatusPesanan::Lunas->value)
            ->whereDate('created_at', now()->today())
            ->latest('dibayar_pada')
            ->latest('created_at')
            ->get(['id', 'kode', 'nama_pemesan', 'jenis_layanan', 'total_akhir', 'dibayar_pada', 'created_at'])
            ->map(function (Pesanan $p): array {
                $layanan = $p->jenis_layanan instanceof LayananPesanan
                    ? $p->jenis_layanan->label()
                    : ucfirst((string) $p->jenis_layanan);

                return [
                    'id' => $p->id,
                    'kode' => $p->kode,
                    'nama_pemesan' => $p->nama_pemesan,
                    'jenis_layanan' => $layanan,
                    'total_akhir' => (int) $p->total_akhir,
                    'waktu' => ($p->dibayar_pada ?? $p->created_at)?->format('H.i') ?? now()->format('H.i'),
                    'url' => route('admin.pos.pesanan', ['selected_id' => $p->id]),
                ];
            })
            ->values();

        return response()->json([
            'count' => $orders->count(),
            'orders' => $orders,
        ]);
    }

    public function dashboard(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            return redirect()->route('admin.pos.shift.buka.form');
        }

        $statusValid = [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Selesai->value,
        ];

        // 1. KPI Cards
        $pesananHariIni = Pesanan::whereDate('created_at', now()->today())->get();
        $pesananSukses = $pesananHariIni->whereIn('status', $statusValid);

        $pendapatanHariIni = (int) $pesananSukses->sum('total_akhir');
        $pesananSelesaiCount = $pesananHariIni->where('status', StatusPesanan::Selesai->value)->count();
        $aov = $pesananSelesaiCount > 0 ? (int) round($pendapatanHariIni / max(1, $pesananSukses->count())) : 0;

        $itemTerjualHariIni = (int) ItemPesanan::query()
            ->whereHas('pesanan', fn ($q) => $q->whereDate('created_at', now()->today())->whereIn('status', $statusValid))
            ->sum('qty');

        $pesananBelumSelesaiCount = $pesananHariIni->whereNotIn('status', [StatusPesanan::Selesai->value, StatusPesanan::Dibatalkan->value])->count();

        // 2. Breakdown Layanan (Dine-in, Take away, Delivery)
        $layananDineIn = $pesananSukses->where('jenis_layanan', LayananPesanan::DineIn->value);
        $layananTakeAway = $pesananSukses->where('jenis_layanan', LayananPesanan::PickUp->value);
        $layananDelivery = $pesananSukses->where('jenis_layanan', LayananPesanan::Delivery->value);

        $totalOmzetSukses = max(1, $pendapatanHariIni);
        $statLayanan = [
            'dine_in' => [
                'label' => 'Dine-in',
                'jumlah' => $layananDineIn->count(),
                'omzet' => (int) $layananDineIn->sum('total_akhir'),
                'persen' => round(($layananDineIn->sum('total_akhir') / $totalOmzetSukses) * 100),
            ],
            'take_away' => [
                'label' => 'Take away',
                'jumlah' => $layananTakeAway->count(),
                'omzet' => (int) $layananTakeAway->sum('total_akhir'),
                'persen' => round(($layananTakeAway->sum('total_akhir') / $totalOmzetSukses) * 100),
            ],
            'delivery' => [
                'label' => 'Delivery',
                'jumlah' => $layananDelivery->count(),
                'omzet' => (int) $layananDelivery->sum('total_akhir'),
                'persen' => round(($layananDelivery->sum('total_akhir') / $totalOmzetSukses) * 100),
            ],
        ];

        // 3. Hourly Sales (Penjualan per jam) 13.00 - 23.00
        $jamPenjualan = [];
        $jamSekarang = (int) now()->format('H');
        for ($jam = 13; $jam <= 23; $jam++) {
            $label = sprintf('%02d.00', $jam);
            if ($jam <= $jamSekarang) {
                $orderJam = $pesananSukses->filter(function ($p) use ($jam) {
                    return (int) Carbon::parse($p->created_at)->format('H') === $jam;
                });
                $omzetJam = (int) $orderJam->sum('total_akhir');
                $countJam = $orderJam->count();
                $jamPenjualan[] = [
                    'jam' => $label,
                    'omzet' => $omzetJam,
                    'jumlah' => $countJam,
                    'aktif' => true,
                ];
            } else {
                $jamPenjualan[] = [
                    'jam' => $label,
                    'omzet' => 0,
                    'jumlah' => 0,
                    'aktif' => false,
                ];
            }
        }

        // 4. Menu Terlaris Hari Ini
        $menuTerlarisRaw = ItemPesanan::query()
            ->selectRaw('produk_id, nama_produk_snapshot, SUM(qty) as total_qty, SUM(subtotal) as total_omzet')
            ->whereHas('pesanan', fn ($q) => $q->whereDate('created_at', now()->today())->whereIn('status', $statusValid))
            ->groupBy('produk_id', 'nama_produk_snapshot')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $maxQty = max(1, (int) $menuTerlarisRaw->max('total_qty'));
        $menuTerlaris = $menuTerlarisRaw->map(function ($it) use ($maxQty) {
            $prod = $it->produk_id ? Produk::find($it->produk_id) : null;
            return (object) [
                'nama' => $it->nama_produk_snapshot,
                'nama_produk_snapshot' => $it->nama_produk_snapshot,
                'total_qty' => (int) $it->total_qty,
                'total_omzet' => (int) $it->total_omzet,
                'persen' => round(($it->total_qty / $maxQty) * 100),
                'gambar_url' => $prod ? $prod->urlGambar() : asset('assets/images/kopi-arenian.jpg'),
            ];
        });

        // 5. Metode Pembayaran Breakdown
        $pembayaranTunai = (int) $pesananSukses->where('metode_bayar', MetodeBayar::BayarDiKasir->value)->sum('total_akhir');
        $pembayaranQris = (int) $pesananSukses->where('metode_bayar', MetodeBayar::Qris->value)->sum('total_akhir');
        $pembayaranKartu = (int) $pesananSukses->filter(fn ($p) => str_starts_with((string) $p->metode_bayar, 'va_'))->sum('total_akhir');
        $pembayaranTransfer = (int) $pesananSukses->where('metode_bayar', MetodeBayar::EwalletGopay->value)->sum('total_akhir');

        $statMetodeBayar = [
            ['nama' => 'Tunai', 'nominal' => $pembayaranTunai, 'persen' => round(($pembayaranTunai / $totalOmzetSukses) * 100)],
            ['nama' => 'QRIS', 'nominal' => $pembayaranQris, 'persen' => round(($pembayaranQris / $totalOmzetSukses) * 100)],
            ['nama' => 'Kartu', 'nominal' => $pembayaranKartu, 'persen' => round(($pembayaranKartu / $totalOmzetSukses) * 100)],
            ['nama' => 'Transfer', 'nominal' => $pembayaranTransfer, 'persen' => round(($pembayaranTransfer / $totalOmzetSukses) * 100)],
        ];

        // 6. Status Pesanan Hari Ini
        $statStatus = [
            'selesai' => $pesananHariIni->where('status', StatusPesanan::Selesai->value)->count(),
            'berjalan' => $pesananHariIni->whereIn('status', [StatusPesanan::Diproses->value, StatusPesanan::SiapDiambil->value])->count(),
            'disimpan' => $pesananHariIni->where('status', StatusPesanan::MenungguPembayaran->value)->count(),
            'dibatalkan' => $pesananHariIni->where('status', StatusPesanan::Dibatalkan->value)->count(),
        ];

        // 7. Pesanan Terbaru
        $pesananTerbaru = Pesanan::with(['meja', 'user'])
            ->whereDate('created_at', now()->today())
            ->latest()
            ->take(6)
            ->get();

        return view('admin.pos.dashboard', [
            'shiftAktif' => $shiftAktif,
            'kasirUser' => $user,
            'outlet' => $outlet,
            'pendapatanHariIni' => $pendapatanHariIni,
            'pesananSelesaiCount' => $pesananSelesaiCount,
            'pesananBelumSelesaiCount' => $pesananBelumSelesaiCount,
            'aov' => $aov,
            'itemTerjualHariIni' => $itemTerjualHariIni,
            'statLayanan' => $statLayanan,
            'jamPenjualan' => $jamPenjualan,
            'menuTerlaris' => $menuTerlaris,
            'statMetodeBayar' => $statMetodeBayar,
            'statStatus' => $statStatus,
            'pesananTerbaru' => $pesananTerbaru,
        ]);
    }

    public function shift(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            return redirect()->route('admin.pos.shift.buka.form');
        }

        $shiftAktif->load(['mutasiKas' => fn ($q) => $q->latest()]);

        // Transactions during this active shift
        $pesananShift = Pesanan::query()
            ->where('outlet_id', $outlet->id)
            ->where('created_at', '>=', $shiftAktif->waktu_buka)
            ->get();

        $transaksiDibayar = $pesananShift->whereIn('status', [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Selesai->value,
        ]);

        $pesananBelumBayar = $pesananShift->where('status', StatusPesanan::MenungguPembayaran->value);

        $totalPenerimaan = (int) $transaksiDibayar->sum('total_akhir');

        // Breakdown per payment method
        $tunai = (int) $transaksiDibayar->where('metode_bayar', MetodeBayar::BayarDiKasir->value)->sum('total_akhir');
        $tunaiCount = $transaksiDibayar->where('metode_bayar', MetodeBayar::BayarDiKasir->value)->count();

        $qris = (int) $transaksiDibayar->where('metode_bayar', MetodeBayar::Qris->value)->sum('total_akhir');
        $qrisCount = $transaksiDibayar->where('metode_bayar', MetodeBayar::Qris->value)->count();

        $kartu = (int) $transaksiDibayar->filter(fn ($p) => str_starts_with((string) $p->metode_bayar, 'va_'))->sum('total_akhir');
        $kartuCount = $transaksiDibayar->filter(fn ($p) => str_starts_with((string) $p->metode_bayar, 'va_'))->count();

        // Mutasi Kas
        $totalKasMasuk = (int) $shiftAktif->mutasiKas->where('jenis', 'masuk')->where('kategori', '!=', 'Modal awal · Buka shift')->sum('nominal');
        $totalKasKeluar = (int) $shiftAktif->mutasiKas->where('jenis', 'keluar')->sum('nominal');

        // Kas Seharusnya di Laci = Modal Awal + Tunai + Kas Masuk - Kas Keluar
        $kasSeharusnya = (int) ($shiftAktif->modal_awal + $tunai + $totalKasMasuk - $totalKasKeluar);

        // Riwayat Shift Terakhir
        $riwayatShift = ShiftKasir::query()
            ->with('kasir')
            ->where('id', '!=', $shiftAktif->id)
            ->where('status', '!=', 'buka')
            ->latest('waktu_buka')
            ->take(5)
            ->get();

        return view('admin.pos.shift', [
            'shiftAktif' => $shiftAktif,
            'kasirUser' => $user,
            'outlet' => $outlet,
            'totalPenerimaan' => $totalPenerimaan,
            'transaksiDibayarCount' => $transaksiDibayar->count(),
            'pesananBelumBayarCount' => $pesananBelumBayar->count(),
            'tunai' => $tunai,
            'tunaiCount' => $tunaiCount,
            'qris' => $qris,
            'qrisCount' => $qrisCount,
            'kartu' => $kartu,
            'kartuCount' => $kartuCount,
            'totalKasMasuk' => $totalKasMasuk,
            'totalKasKeluar' => $totalKasKeluar,
            'kasSeharusnya' => $kasSeharusnya,
            'riwayatShift' => $riwayatShift,
        ]);
    }

    public function simpanPesanan(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'edit_pesanan_id' => ['nullable', 'string'],
            'jenis_layanan' => ['required', 'string'],
            'meja_id' => ['nullable', 'string'],
            'nomor_meja_input' => ['nullable', 'string'],
            'tipe_pelanggan' => ['required', 'string'], // non_member, member
            'member_id' => ['nullable', 'string'],
            'nama_pemesan' => ['required', 'string', 'max:120'],
            'telepon_pemesan' => ['nullable', 'string', 'max:30'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.harga_satuan' => ['required', 'integer', 'min:0'],
            'items.*.catatan_item' => ['nullable', 'string'],
            'items.*.nama_varian' => ['nullable', 'string'],
            'metode_bayar' => ['required', 'string'],
            'aksi' => ['required', 'string'], // bayar, simpan
            'uang_diterima' => ['nullable', 'numeric'],
        ]);

        /** @var User $kasir */
        $kasir = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'pesan' => 'Belum ada shift kasir yang aktif. Silakan buka shift terlebih dahulu.',
                ], 422);
            }

            return redirect()->route('admin.pos.shift.buka.form')
                ->with('status', 'Silakan buka shift kasir terlebih dahulu.');
        }

        $pesanan = DB::transaction(function () use ($validated, $kasir, $outlet, $shiftAktif): Pesanan {
            $isEdit = !empty($validated['edit_pesanan_id']);
            $pesananExisting = $isEdit ? Pesanan::query()->find($validated['edit_pesanan_id']) : null;
            $kode = $pesananExisting ? $pesananExisting->kode : CounterKode::buatKodeBerikutnya('POS');

            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $itemInput) {
                $produk = Produk::query()->findOrFail($itemInput['produk_id']);
                $qty = (int) $itemInput['qty'];
                $hargaSatuan = (int) $itemInput['harga_satuan'];
                $lineSubtotal = $qty * $hargaSatuan;
                $subtotal += $lineSubtotal;

                $itemsData[] = [
                    'produk' => $produk,
                    'qty' => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $lineSubtotal,
                    'catatan_item' => $itemInput['catatan_item'] ?? null,
                    'nama_varian' => $itemInput['nama_varian'] ?? null,
                ];
            }

            // Member discount if applicable
            $diskon = 0;
            $userId = null;
            $member = null;
            if ($validated['tipe_pelanggan'] === 'member' && !empty($validated['member_id'])) {
                $member = Member::with('user')->find($validated['member_id']);
                if ($member) {
                    $userId = $member->user_id;
                    $diskonPersen = match ($member->tier) {
                        TierMember::Gold => 10,
                        TierMember::Silver => 5,
                        TierMember::Bronze => 0,
                    };
                    $diskon = (int) round(($subtotal * $diskonPersen) / 100);
                }
            }

            $pajak = (int) round((($subtotal - $diskon) * 10) / 100);
            $totalAkhir = ($subtotal - $diskon) + $pajak;

            $statusAwal = ($validated['aksi'] === 'bayar')
                ? StatusPesanan::Lunas->value
                : StatusPesanan::MenungguPembayaran->value;

            $metodeBayarEnum = match ($validated['metode_bayar']) {
                'qris' => MetodeBayar::Qris,
                'kartu' => MetodeBayar::VaBca,
                'transfer' => MetodeBayar::EwalletGopay,
                default => MetodeBayar::BayarDiKasir,
            };

            $jenisLayananEnum = match ($validated['jenis_layanan']) {
                'take_away', 'pick_up' => LayananPesanan::PickUp,
                'delivery' => LayananPesanan::Delivery,
                default => LayananPesanan::DineIn,
            };

            // Table assignment
            $mejaId = $validated['meja_id'] ?? null;
            if (!$mejaId && !empty($validated['nomor_meja_input'])) {
                $mejaObj = Meja::where('nomor_meja', $validated['nomor_meja_input'])->first();
                $mejaId = $mejaObj?->id;
            }

            $dataPesanan = [
                'user_id' => $userId,
                'outlet_id' => $outlet->id,
                'meja_id' => $mejaId,
                'kasir_id' => $kasir->id,
                'nama_pemesan' => $validated['nama_pemesan'],
                'telepon_pemesan' => $validated['telepon_pemesan'] ?? ($member?->user?->telepon ?? '081200000000'),
                'email_pemesan' => $member?->user?->email,
                'jenis_layanan' => $jenisLayananEnum->value,
                'status' => $statusAwal,
                'metode_bayar' => $metodeBayarEnum->value,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'pajak' => $pajak,
                'biaya_layanan' => 0,
                'biaya_pengiriman' => 0,
                'total_akhir' => $totalAkhir,
                'poin_didapat' => (int) floor($totalAkhir / 10000),
                'catatan' => $validated['catatan'] ?? null,
                'stok_sudah_dipotong' => ($statusAwal === StatusPesanan::Lunas->value),
            ];

            if ($pesananExisting) {
                $pesananExisting->update($dataPesanan);
                $pesananExisting->items()->delete();
                $targetPesanan = $pesananExisting;
            } else {
                $dataPesanan['kode'] = $kode;
                $targetPesanan = Pesanan::query()->create($dataPesanan);
            }

            foreach ($itemsData as $it) {
                ItemPesanan::query()->create([
                    'pesanan_id' => $targetPesanan->id,
                    'produk_id' => $it['produk']->id,
                    'nama_produk_snapshot' => $it['produk']->nama,
                    'sku_snapshot' => $it['produk']->sku,
                    'nama_varian_snapshot' => $it['nama_varian'],
                    'qty' => $it['qty'],
                    'harga_satuan' => $it['harga_satuan'],
                    'subtotal' => $it['subtotal'],
                    'catatan_item' => $it['catatan_item'],
                ]);
            }

            if ($statusAwal === StatusPesanan::Lunas->value) {
                // Potong stok bahan baku secara otomatis via resep BOM
                try {
                    app(\App\Services\Stok\KurangiStokDariResep::class)->eksekusiUntukPesanan($targetPesanan);
                } catch (\Throwable $e) {
                    // Fail-safe jika bahan baku belum diset di resep
                }

                // Record Payment
                Pembayaran::query()->create([
                    'pesanan_id' => $targetPesanan->id,
                    'referensi_eksternal' => 'POS-PAY-' . $kode . '-' . Str::random(6),
                    'provider' => 'pos_terminal',
                    'metode' => $metodeBayarEnum->value,
                    'status' => 'sukses',
                    'nominal' => $totalAkhir,
                    'dibayar_pada' => now(),
                    'kedaluwarsa_pada' => now()->addMinutes(15),
                ]);

                // Update shift totals
                $shiftAktif->increment('total_penjualan_sistem', $totalAkhir);
                if ($metodeBayarEnum === MetodeBayar::BayarDiKasir) {
                    $shiftAktif->increment('total_tunai_sistem', $totalAkhir);
                } elseif ($metodeBayarEnum === MetodeBayar::Qris) {
                    $shiftAktif->increment('total_qris_sistem', $totalAkhir);
                }

                // Member loyalty reward
                if ($member) {
                    $poin = (int) floor($totalAkhir / 10000);
                    $member->increment('poin_aktif', $poin);
                    $member->increment('total_belanja_rupiah', $totalAkhir);
                    $member->increment('frekuensi_transaksi', 1);
                    $member->update(['terakhir_transaksi_pada' => now()]);
                }

                AuditLog::catat(
                    aksi: 'pos_transaksi_sukses',
                    objekTipe: 'pesanan',
                    objekId: $targetPesanan->id,
                    alasan: "Transaksi POS {$kode} senilai Rp " . number_format($totalAkhir, 0, ',', '.') . " berhasil diselesaikan oleh kasir {$kasir->nama}."
                );
            } else {
                AuditLog::catat(
                    aksi: $pesananExisting ? 'pos_pesanan_diubah' : 'pos_pesanan_disimpan',
                    objekTipe: 'pesanan',
                    objekId: $targetPesanan->id,
                    alasan: ($pesananExisting ? "Perubahan pesanan POS {$kode}" : "Pesanan POS {$kode} disimpan") . " senilai Rp " . number_format($totalAkhir, 0, ',', '.') . " untuk meja / antrean."
                );
            }

            return $targetPesanan;
        });

        if ($request->wantsJson()) {
            return response()->json([
                'sukses' => true,
                'pesanan' => $pesanan->load(['items.produk', 'pembayaran', 'meja']),
                'pesan' => ($validated['aksi'] === 'bayar')
                    ? 'Pembayaran berhasil diproses!'
                    : (!empty($validated['edit_pesanan_id']) ? "Pesanan #{$pesanan->kode} berhasil diperbarui!" : 'Pesanan berhasil disimpan ke antrean!'),
            ]);
        }

        return redirect()->route('admin.pos.pesanan', ['selected_id' => $pesanan->id])
            ->with('status', 'Transaksi POS berhasil diproses!');
    }

    public function cariMember(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            $members = Member::with('user')->latest()->take(6)->get();
        } else {
            $members = Member::with('user')
                ->where('kode_member', 'like', "%{$q}%")
                ->orWhereHas('user', function ($u) use ($q): void {
                    $u->where('nama', 'like', "%{$q}%")
                        ->orWhere('telepon', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                })
                ->take(10)
                ->get();
        }

        $hasil = $members->map(function (Member $m) {
            $diskonPersen = match ($m->tier) {
                TierMember::Gold => 10,
                TierMember::Silver => 5,
                TierMember::Bronze => 0,
            };

            return [
                'id' => $m->id,
                'user_id' => $m->user_id,
                'kode_member' => $m->kode_member,
                'nama' => $m->user?->nama ?? 'Member',
                'telepon' => $m->user?->telepon ?? '-',
                'email' => $m->user?->email ?? '-',
                'tier' => $m->tier->value,
                'tier_label' => ucfirst($m->tier->value),
                'poin' => $m->poin_aktif,
                'diskon_persen' => $diskonPersen,
                'total_belanja' => $m->total_belanja_rupiah,
            ];
        });

        return response()->json(['sukses' => true, 'data' => $hasil]);
    }

    public function tambahMember(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'telepon' => ['required', 'string', 'max:30', 'unique:users,telepon'],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email'],
        ]);

        $member = DB::transaction(function () use ($validated): Member {
            $user = User::query()->create([
                'nama' => $validated['nama'],
                'telepon' => $validated['telepon'],
                'email' => $validated['email'] ?? (Str::slug($validated['nama']) . rand(100, 999) . '@guest.sembada.id'),
                'password' => Hash::make('Sembada#Member2026'),
                'peran' => Peran::Pelanggan,
                'aktif' => true,
                'email_verified_at' => now(),
            ]);

            $nomorUrut = Member::count() + 1;
            $kodeMember = sprintf('MBR-2026-%04d', $nomorUrut);

            $memberBaru = Member::query()->create([
                'user_id' => $user->id,
                'kode_member' => $kodeMember,
                'tier' => TierMember::Bronze,
                'poin_aktif' => 50, // Welcome points
                'poin_tertahan' => 0,
                'poin_12_bulan' => 50,
                'total_belanja_rupiah' => 0,
                'frekuensi_transaksi' => 0,
                'tanggal_lahir' => null,
                'preferensi_notifikasi' => [
                    'pesanan' => true,
                    'promo' => true,
                    'whatsapp' => true,
                    'email' => true,
                ],
                'terakhir_transaksi_pada' => now(),
            ]);

            AuditLog::catat(
                aksi: 'member_terdaftar_pos',
                objekTipe: 'users',
                objekId: $user->id,
                alasan: "Member baru {$user->nama} ({$kodeMember}) didaftarkan langsung oleh kasir melalui Terminal POS."
            );

            return $memberBaru;
        });

        return response()->json([
            'sukses' => true,
            'member' => [
                'id' => $member->id,
                'kode_member' => $member->kode_member,
                'nama' => $member->user->nama,
                'telepon' => $member->user->telepon,
                'tier' => $member->tier->value,
                'tier_label' => ucfirst($member->tier->value),
                'poin' => $member->poin_aktif,
                'diskon_persen' => 0,
            ],
            'pesan' => "Member {$member->user->nama} berhasil didaftarkan dan mendapatkan 50 Welcome Poin!",
        ]);
    }

    public function updateStatusPesanan(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $statusTarget = $request->input('status');
        /** @var User $kasir */
        $kasir = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            return redirect()->route('admin.pos.shift.buka.form')
                ->with('status', 'Silakan buka shift kasir terlebih dahulu.');
        }

        if ($statusTarget === 'lunas' || $statusTarget === 'bayar') {
            $pesanan->update([
                'status' => StatusPesanan::Lunas->value,
                'stok_sudah_dipotong' => true,
            ]);

            if (!$pesanan->pembayaran) {
                Pembayaran::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'referensi_eksternal' => 'POS-PAY-' . $pesanan->kode . '-' . Str::random(6),
                    'provider' => 'pos_terminal',
                    'metode' => $pesanan->metode_bayar,
                    'status' => 'sukses',
                    'nominal' => $pesanan->total_akhir,
                    'dibayar_pada' => now(),
                    'kedaluwarsa_pada' => now()->addMinutes(15),
                ]);
            }

            $shiftAktif->increment('total_penjualan_sistem', $pesanan->total_akhir);
            if ($pesanan->metode_bayar === MetodeBayar::BayarDiKasir->value) {
                $shiftAktif->increment('total_tunai_sistem', $pesanan->total_akhir);
            }

            AuditLog::catat(aksi: 'pos_pesanan_dibayar', objekTipe: 'pesanan', objekId: $pesanan->id, alasan: "Pesanan {$pesanan->kode} diselesaikan pembayarannya di POS.");
        } elseif ($statusTarget === 'diproses') {
            $pesanan->update(['status' => StatusPesanan::Diproses->value, 'diproses_pada' => now()]);
        } elseif ($statusTarget === 'siap' || $statusTarget === 'siap_diambil') {
            $pesanan->update(['status' => StatusPesanan::SiapDiambil->value, 'siap_pada' => now()]);
        } elseif ($statusTarget === 'dikirim') {
            $pesanan->update(['status' => StatusPesanan::Dikirim->value, 'dikirim_pada' => now()]);
        } elseif ($statusTarget === 'selesai') {
            if ($pesanan->jenis_layanan === LayananPesanan::Delivery && $pesanan->pengiriman?->status !== 'tiba') {
                return redirect()->route('admin.pos.pesanan', ['selected_id' => $pesanan->id])
                    ->with('status', 'Pelanggan belum mengonfirmasi bahwa pesanan delivery sudah diterima.');
            }
            $pesanan->update(['status' => StatusPesanan::Selesai->value, 'selesai_pada' => now()]);
        } elseif ($statusTarget === 'dibatalkan') {
            $pesanan->update(['status' => StatusPesanan::Dibatalkan->value]);
            AuditLog::catat(aksi: 'pos_pesanan_batal', objekTipe: 'pesanan', objekId: $pesanan->id, alasan: "Pesanan {$pesanan->kode} dibatalkan oleh kasir.");
        }

        return redirect()->route('admin.pos.pesanan', ['selected_id' => $pesanan->id])
            ->with('status', "Status pesanan {$pesanan->kode} diperbarui menjadi " . strtoupper($statusTarget));
    }

    public function tambahMutasi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:masuk,keluar'],
            'kategori' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'integer', 'min:1000'],
            'keterangan' => ['nullable', 'string'],
        ]);

        /** @var User $kasir */
        $kasir = Auth::user();
        $outlet = $this->ambilOutletAktif();
        $shiftAktif = $this->ambilShiftAktif($outlet);
        if ($shiftAktif === null) {
            return redirect()->route('admin.pos.shift.buka.form')
                ->with('status', 'Silakan buka shift kasir terlebih dahulu.');
        }

        MutasiKas::query()->create([
            'shift_kasir_id' => $shiftAktif->id,
            'kasir_id' => $kasir->id,
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'nominal' => $validated['nominal'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        AuditLog::catat(
            aksi: 'mutasi_kas_dicatat',
            objekTipe: 'shift_kasir',
            objekId: $shiftAktif->id,
            alasan: "Mutasi kas {$validated['jenis']} sebesar Rp " . number_format($validated['nominal'], 0, ',', '.') . " ({$validated['kategori']}) dicatat oleh {$kasir->nama}."
        );

        return redirect()->route('admin.pos.shift')
            ->with('status', 'Mutasi kas berhasil dicatat!');
    }

    public function tutupShift(Request $request, ShiftKasir $shift): RedirectResponse
    {
        $validated = $request->validate([
            'uang_fisik_disetor' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $shift->load(['mutasiKas']);

        $transaksiDibayar = Pesanan::query()
            ->where('outlet_id', $shift->outlet_id)
            ->where('created_at', '>=', $shift->waktu_buka)
            ->whereIn('status', [
                StatusPesanan::Lunas->value,
                StatusPesanan::Diproses->value,
                StatusPesanan::SiapDiambil->value,
                StatusPesanan::Selesai->value,
            ])
            ->get();

        $tunai = (int) $transaksiDibayar->where('metode_bayar', MetodeBayar::BayarDiKasir->value)->sum('total_akhir');
        $totalKasMasuk = (int) $shift->mutasiKas->where('jenis', 'masuk')->where('kategori', '!=', 'Modal awal · Buka shift')->sum('nominal');
        $totalKasKeluar = (int) $shift->mutasiKas->where('jenis', 'keluar')->sum('nominal');
        $kasSeharusnya = (int) ($shift->modal_awal + $tunai + $totalKasMasuk - $totalKasKeluar);

        $uangFisik = (int) $validated['uang_fisik_disetor'];
        $selisih = $uangFisik - $kasSeharusnya;

        $shift->update([
            'uang_fisik_disetor' => $uangFisik,
            'selisih' => $selisih,
            'status' => 'ditutup',
            'waktu_tutup' => now(),
            'catatan' => $validated['catatan'] ?? $shift->catatan,
        ]);

        /** @var User $kasir */
        $kasir = Auth::user();
        AuditLog::catat(
            aksi: 'shift_kasir_ditutup',
            objekTipe: 'shift_kasir',
            objekId: $shift->id,
            alasan: "Shift {$shift->nama_shift} ditutup oleh {$kasir->nama}. Uang fisik disetor Rp " . number_format($uangFisik, 0, ',', '.') . " (Selisih: Rp " . number_format($selisih, 0, ',', '.') . ")."
        );

        return redirect()->route('admin.pos.shift.buka.form')
            ->with('status', 'Shift kasir berhasil ditutup dan direkonsiliasi!');
    }

    public function bukaShiftBaru(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_shift' => ['required', 'string', 'max:60'],
            'modal_awal' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var User $kasir */
        $kasir = Auth::user();
        $outlet = $this->ambilOutletAktif();

        if ($this->ambilShiftAktif($outlet) !== null) {
            return redirect()->route('admin.pos.kasir')
                ->with('status', 'Shift kasir sudah aktif.');
        }

        $shift = ShiftKasir::query()->create([
            'kasir_id' => $kasir->id,
            'outlet_id' => $outlet->id,
            'nama_shift' => $validated['nama_shift'],
            'waktu_buka' => now(),
            'modal_awal' => $validated['modal_awal'],
            'status' => 'buka',
            'catatan' => $validated['catatan'] ?: ('Shift dibuka oleh ' . $kasir->nama . ' di Terminal POS 01.'),
        ]);

        MutasiKas::query()->create([
            'shift_kasir_id' => $shift->id,
            'kasir_id' => $kasir->id,
            'jenis' => 'masuk',
            'kategori' => 'Modal awal · Buka shift',
            'nominal' => $validated['modal_awal'],
            'keterangan' => 'Kas awal laci kasir terminal 01',
        ]);

        AuditLog::catat(
            aksi: 'shift_kasir_dibuka',
            objekTipe: 'shift_kasir',
            objekId: $shift->id,
            alasan: "Shift {$shift->nama_shift} dibuka oleh {$kasir->nama} dengan modal awal Rp " . number_format((int) $validated['modal_awal'], 0, ',', '.') . '.'
        );

        return redirect()->route('admin.pos.kasir')
            ->with('status', 'Shift kasir berhasil dibuka! Selamat bertugas.');
    }

    public function reservasi(Request $request): View|RedirectResponse
    {
        $outlet = $this->ambilOutletAktif();
        if ($this->ambilShiftAktif($outlet) === null) {
            return redirect()->route('admin.pos.shift.buka.form');
        }

        Reservasi::lepaskanYangLewatBatas();

        $filterStatus = (string) $request->query('status', 'semua');
        $filterTanggal = (string) $request->query('tanggal', 'semua');
        $cari = trim((string) $request->query('q', ''));

        $query = Reservasi::with(['meja', 'user'])
            ->orderBy('tanggal')
            ->orderBy('jam_wib');

        if ($filterTanggal === 'hari_ini') {
            $query->whereDate('tanggal', now()->today());
        } elseif ($filterTanggal === 'mendatang') {
            $query->whereDate('tanggal', '>=', now()->today());
        }

        if ($filterStatus !== 'semua') {
            $query->where('status', $filterStatus);
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari): void {
                $q->where('kode_reservasi', 'like', "%{$cari}%")
                    ->orWhere('nama_tamu', 'like', "%{$cari}%")
                    ->orWhere('telepon_tamu', 'like', "%{$cari}%");
            });
        }

        $daftarReservasi = $query->paginate(15)->withQueryString();
        $daftarMeja = Meja::query()->orderBy('nomor_meja')->get();

        $ringkasanReservasi = [
            'hari_ini' => Reservasi::query()->whereDate('tanggal', now()->today())->count(),
            'menunggu' => Reservasi::query()->where('status', 'terkonfirmasi')->count(),
            'hadir' => Reservasi::query()->where('status', 'hadir')->count(),
            'batal' => Reservasi::query()->whereIn('status', ['tidak_hadir', 'dibatalkan'])->count(),
        ];

        return view('admin.pos.reservasi', compact(
            'daftarReservasi',
            'daftarMeja',
            'ringkasanReservasi',
            'filterStatus',
            'filterTanggal',
            'cari'
        ));
    }

    public function perbaruiStatusReservasi(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:terkonfirmasi,hadir,selesai,tidak_hadir,dibatalkan'],
            'meja_id' => ['nullable', 'exists:meja,id'],
        ]);

        $statusLama = $reservasi->status;
        $reservasi->update([
            'status' => $validated['status'],
            'meja_id' => $validated['meja_id'] ?? $reservasi->meja_id,
        ]);

        AuditLog::catat(
            aksi: 'perbarui_status_reservasi',
            objekTipe: 'reservasi',
            objekId: $reservasi->id,
            sebelum: ['status' => $statusLama],
            sesudah: ['status' => $validated['status'], 'meja_id' => $reservasi->meja_id],
            alasan: "Status reservasi {$reservasi->kode_reservasi} ({$reservasi->nama_tamu}) diubah menjadi {$validated['status']} oleh kasir."
        );

        if ($reservasi->user_id !== null) {
            $pesanNotif = match ($validated['status']) {
                'hadir' => "Check-in reservasi #{$reservasi->kode_reservasi} berhasil dicatat. Selamat menikmati hidangan Sembada!",
                'selesai' => "Terima kasih telah berkunjung dengan reservasi #{$reservasi->kode_reservasi}.",
                'tidak_hadir' => "Reservasi #{$reservasi->kode_reservasi} ditandai tidak hadir karena melewati batas waktu tunggu.",
                'dibatalkan' => "Reservasi #{$reservasi->kode_reservasi} telah dibatalkan oleh tim Sembada.",
                default => "Status reservasi #{$reservasi->kode_reservasi} diperbarui.",
            };

            Notifikasi::query()->create([
                'user_id' => $reservasi->user_id,
                'kategori' => 'reservasi',
                'judul' => 'Pembaruan Reservasi Meja',
                'pesan' => $pesanNotif,
                'tautan' => route('pelanggan.akun.riwayat'),
            ]);
        }

        return back()->with('status', "Status reservasi {$reservasi->kode_reservasi} berhasil diperbarui!");
    }
}
