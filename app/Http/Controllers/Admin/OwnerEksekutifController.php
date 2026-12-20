<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\LayananPesanan;
use App\Enums\MetodeBayar;
use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BahanBaku;
use App\Models\CatatanKeuangan;
use App\Models\ItemPesanan;
use App\Models\Kategori;
use App\Models\MutasiStok;
use App\Models\Outlet;
use App\Models\PengajuanApproval;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\PurchaseOrder;
use App\Models\ShiftKasir;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OwnerEksekutifController extends Controller
{
    /**
     * Dashboard Ringkasan Eksekutif (Helicopter View & Keuangan Bisnis).
     */
    public function dashboard(Request $request): View
    {
        $rentang = (string) $request->query('rentang', 'bulan_ini');
        $outletId = (string) $request->query('outlet_id', 'semua');
        $customMulai = $request->query('tgl_mulai');
        $customSelesai = $request->query('tgl_selesai');

        // 1. Parsing Rentang Tanggal & Periode Komparasi
        switch ($rentang) {
            case 'hari_ini':
                $mulai = Carbon::today();
                $selesai = Carbon::now()->endOfDay();
                $mulaiLalu = Carbon::yesterday();
                $selesaiLalu = Carbon::yesterday()->endOfDay();
                $labelPeriode = 'Hari Ini (' . $mulai->translatedFormat('d M Y') . ')';
                $labelLalu = 'Kemarin';
                break;
            case '7_hari':
                $mulai = Carbon::now()->subDays(6)->startOfDay();
                $selesai = Carbon::now()->endOfDay();
                $mulaiLalu = Carbon::now()->subDays(13)->startOfDay();
                $selesaiLalu = Carbon::now()->subDays(7)->endOfDay();
                $labelPeriode = '7 Hari Terakhir';
                $labelLalu = '7 Hari Sebelumnya';
                break;
            case 'bulan_lalu':
                $mulai = Carbon::now()->subMonth()->startOfMonth();
                $selesai = Carbon::now()->subMonth()->endOfMonth();
                $mulaiLalu = Carbon::now()->subMonths(2)->startOfMonth();
                $selesaiLalu = Carbon::now()->subMonths(2)->endOfMonth();
                $labelPeriode = 'Bulan Lalu (' . $mulai->translatedFormat('F Y') . ')';
                $labelLalu = '2 Bulan Lalu';
                break;
            case 'custom':
                $mulai = $customMulai ? Carbon::parse($customMulai)->startOfDay() : Carbon::now()->startOfMonth();
                $selesai = $customSelesai ? Carbon::parse($customSelesai)->endOfDay() : Carbon::now()->endOfDay();
                $selisihHari = max(1, (int) $mulai->diffInDays($selesai));
                $mulaiLalu = $mulai->copy()->subDays($selisihHari)->startOfDay();
                $selesaiLalu = $mulai->copy()->subSecond();
                $labelPeriode = $mulai->translatedFormat('d M Y') . ' - ' . $selesai->translatedFormat('d M Y');
                $labelLalu = 'Periode Sebelumnya';
                break;
            case 'bulan_ini':
            default:
                $rentang = 'bulan_ini';
                $mulai = Carbon::now()->startOfMonth();
                $selesai = Carbon::now()->endOfDay();
                $mulaiLalu = Carbon::now()->subMonth()->startOfMonth();
                $selesaiLalu = Carbon::now()->subMonth()->endOfMonth();
                $labelPeriode = 'Bulan Ini (' . $mulai->translatedFormat('F Y') . ')';
                $labelLalu = 'Bulan Lalu';
                break;
        }

        // Multi-Cabang / Outlet Data
        $daftarOutlet = Outlet::query()->orderByDesc('utama')->orderBy('nama')->get();
        $outletAktif = null;
        if ($outletId !== 'semua') {
            $outletAktif = $daftarOutlet->firstWhere('id', $outletId);
        }

        // 2. Query Transaksi Periode Berjalan
        $queryPesanan = Pesanan::query()
            ->with(['items.produk', 'kasir'])
            ->whereIn('status', [
                StatusPesanan::Selesai->value,
                StatusPesanan::Lunas->value,
                StatusPesanan::SiapDiambil->value,
                StatusPesanan::Dikirim->value,
                StatusPesanan::Diproses->value,
            ])
            ->whereBetween('dibuat_pada', [$mulai, $selesai]);

        if ($outletId !== 'semua') {
            $queryPesanan->where('outlet_id', $outletId);
        }

        $daftarPesanan = $queryPesanan->get();

        // Query Transaksi Periode Sebelumnya (Untuk Komparasi %)
        $queryPesananLalu = Pesanan::query()
            ->with(['items.produk'])
            ->whereIn('status', [
                StatusPesanan::Selesai->value,
                StatusPesanan::Lunas->value,
                StatusPesanan::SiapDiambil->value,
                StatusPesanan::Dikirim->value,
                StatusPesanan::Diproses->value,
            ])
            ->whereBetween('dibuat_pada', [$mulaiLalu, $selesaiLalu]);

        if ($outletId !== 'semua') {
            $queryPesananLalu->where('outlet_id', $outletId);
        }

        $daftarPesananLalu = $queryPesananLalu->get();

        // 3. Kalkulasi 6 KPI Summary Cards
        // KPI 1: Omzet Kotor (Gross Sales)
        $omzetKotor = (int) $daftarPesanan->sum('subtotal');
        $omzetKotorLalu = (int) $daftarPesananLalu->sum('subtotal');
        $pertumbuhanOmzetKotor = $this->hitungPertumbuhan($omzetKotor, $omzetKotorLalu);

        // KPI 2: Pendapatan Bersih (Net Revenue = Total Akhir - Potongan/Void)
        $totalDiskon = (int) $daftarPesanan->sum('diskon');
        $pendapatanBersih = (int) $daftarPesanan->sum('total_akhir');
        $pendapatanBersihLalu = (int) $daftarPesananLalu->sum('total_akhir');
        $pertumbuhanPendapatanBersih = $this->hitungPertumbuhan($pendapatanBersih, $pendapatanBersihLalu);

        // KPI 3: Estimasi Laba Kotor & Gross Margin %
        $totalHpp = 0;
        foreach ($daftarPesanan as $pesanan) {
            foreach ($pesanan->items as $item) {
                $hppUnit = $item->produk?->hpp ?? 0;
                if ($hppUnit <= 0) {
                    $hppUnit = (int) round($item->harga_satuan * 0.38);
                }
                $totalHpp += (int) ($hppUnit * $item->qty);
            }
        }

        $totalHppLalu = 0;
        foreach ($daftarPesananLalu as $pesanan) {
            foreach ($pesanan->items as $item) {
                $hppUnit = $item->produk?->hpp ?? 0;
                if ($hppUnit <= 0) {
                    $hppUnit = (int) round($item->harga_satuan * 0.38);
                }
                $totalHppLalu += (int) ($hppUnit * $item->qty);
            }
        }

        $labaKotor = max(0, $pendapatanBersih - $totalHpp);
        $labaKotorLalu = max(0, $pendapatanBersihLalu - $totalHppLalu);
        $marginKotorPersen = $pendapatanBersih > 0 ? round(($labaKotor / $pendapatanBersih) * 100, 1) : 0.0;
        $pertumbuhanLabaKotor = $this->hitungPertumbuhan($labaKotor, $labaKotorLalu);

        // KPI 4: Total Transaksi & AOV (Average Order Value)
        $totalTransaksi = $daftarPesanan->count();
        $totalTransaksiLalu = $daftarPesananLalu->count();
        $pertumbuhanTransaksi = $this->hitungPertumbuhan($totalTransaksi, $totalTransaksiLalu);
        $aov = $totalTransaksi > 0 ? (int) round($pendapatanBersih / $totalTransaksi) : 0;
        $aovLalu = $totalTransaksiLalu > 0 ? (int) round($pendapatanBersihLalu / $totalTransaksiLalu) : 0;
        $pertumbuhanAov = $this->hitungPertumbuhan($aov, $aovLalu);

        // KPI 5: Total Belanja Restock / Procurement
        $queryPo = PurchaseOrder::query()->whereIn('status', ['disetujui', 'diterima']);
        $queryPo->whereBetween('created_at', [$mulai, $selesai]);
        $totalBelanjaPo = (int) $queryPo->sum('total_biaya');

        $queryPoLalu = PurchaseOrder::query()->whereIn('status', ['disetujui', 'diterima']);
        $queryPoLalu->whereBetween('created_at', [$mulaiLalu, $selesaiLalu]);
        $totalBelanjaPoLalu = (int) $queryPoLalu->sum('total_biaya');
        $pertumbuhanBelanjaPo = $this->hitungPertumbuhan($totalBelanjaPo, $totalBelanjaPoLalu);

        // KPI 6: Total Kerugian Waste & Selisih Stok
        $mutasiWaste = MutasiStok::with('bahanBaku')
            ->whereIn('jenis', ['waste', 'rusak', 'selisih_kurang'])
            ->whereBetween('waktu', [$mulai, $selesai])
            ->get();

        $totalKerugianWaste = 0;
        foreach ($mutasiWaste as $mw) {
            $hargaBeli = $mw->bahanBaku?->harga_beli_per_satuan ?? 50;
            $totalKerugianWaste += (int) round(abs($mw->jumlah) * $hargaBeli);
        }

        $mutasiWasteLalu = MutasiStok::with('bahanBaku')
            ->whereIn('jenis', ['waste', 'rusak', 'selisih_kurang'])
            ->whereBetween('waktu', [$mulaiLalu, $selesaiLalu])
            ->get();

        $totalKerugianWasteLalu = 0;
        foreach ($mutasiWasteLalu as $mw) {
            $hargaBeli = $mw->bahanBaku?->harga_beli_per_satuan ?? 50;
            $totalKerugianWasteLalu += (int) round(abs($mw->jumlah) * $hargaBeli);
        }
        $pertumbuhanKerugianWaste = $this->hitungPertumbuhan($totalKerugianWaste, $totalKerugianWasteLalu);

        // 4. Data Visualisasi Grafik
        // Grafik 1: Tren Harian Pendapatan Bersih vs HPP vs Laba Kotor
        $dataTren = $this->buatDataTrenGrafik($mulai, $selesai, $outletId);

        // Grafik 2: Komposisi Channel Penjualan (Dine-in vs Online)
        $distribusiLayanan = [
            'dine_in' => ['label' => 'Dine-In (POS Kasir)', 'jumlah' => 0, 'omzet' => 0, 'warna' => '#D5B588'],
            'takeaway' => ['label' => 'Pick Up / Takeaway', 'jumlah' => 0, 'omzet' => 0, 'warna' => '#78533B'],
            'delivery' => ['label' => 'Online Delivery Kurir', 'jumlah' => 0, 'omzet' => 0, 'warna' => '#10B981'],
        ];

        foreach ($daftarPesanan as $pesanan) {
            $key = match ($pesanan->jenis_layanan) {
                LayananPesanan::DineIn => 'dine_in',
                LayananPesanan::PickUp => 'takeaway',
                LayananPesanan::Delivery => 'delivery',
                default => 'dine_in',
            };
            $distribusiLayanan[$key]['jumlah']++;
            $distribusiLayanan[$key]['omzet'] += (int) $pesanan->total_akhir;
        }

        // Grafik 3: Komposisi Metode Pembayaran
        $metodeBayarStats = [
            'qris' => ['label' => 'QRIS Dinamis', 'nominal' => 0, 'transaksi' => 0, 'persen' => 0],
            'transfer_va' => ['label' => 'Virtual Account / Bank', 'nominal' => 0, 'transaksi' => 0, 'persen' => 0],
            'ewallet' => ['label' => 'E-Wallet', 'nominal' => 0, 'transaksi' => 0, 'persen' => 0],
            'tunai' => ['label' => 'Tunai Kasir', 'nominal' => 0, 'transaksi' => 0, 'persen' => 0],
        ];

        foreach ($daftarPesanan as $pesanan) {
            $metode = strtolower($pesanan->metode_bayar?->value ?? 'qris');
            $kategori = match (true) {
                str_contains($metode, 'qris') => 'qris',
                str_contains($metode, 'va') || str_contains($metode, 'bca') || str_contains($metode, 'mandiri') || str_contains($metode, 'bni') || str_contains($metode, 'bri') => 'transfer_va',
                str_contains($metode, 'gopay') || str_contains($metode, 'ovo') || str_contains($metode, 'dana') || str_contains($metode, 'shopeepay') => 'ewallet',
                default => 'tunai',
            };
            $metodeBayarStats[$kategori]['nominal'] += (int) $pesanan->total_akhir;
            $metodeBayarStats[$kategori]['transaksi']++;
        }

        $totalNominalBayar = max(1, array_sum(array_column($metodeBayarStats, 'nominal')));
        foreach ($metodeBayarStats as &$mb) {
            $mb['persen'] = round(($mb['nominal'] / $totalNominalBayar) * 100, 1);
        }
        unset($mb);

        // Grafik 4: Analisis Jam Sibuk (Peak Hours 13:00 - 23:00)
        $slotJam = [];
        for ($jam = 13; $jam <= 21; $jam += 2) {
            $jamAkhir = min(23, $jam + 2);
            $label = sprintf('%02d:00 - %02d:00', $jam, $jamAkhir);
            $slotJam[$jam] = [
                'jam' => $label,
                'pesanan' => 0,
                'omzet' => 0,
            ];
        }

        foreach ($daftarPesanan as $pesanan) {
            $jamWib = (int) ($pesanan->dibuat_pada?->copy()->timezone('Asia/Jakarta')->format('G') ?? 14);
            $bucket = (int) (floor(($jamWib - 13) / 2) * 2 + 13);
            $bucket = max(13, min(21, $bucket));
            if (!isset($slotJam[$bucket])) {
                $bucket = 13;
            }
            $slotJam[$bucket]['pesanan']++;
            $slotJam[$bucket]['omzet'] += (int) $pesanan->total_akhir;
        }

        $maksPesananJam = max(1, max(array_column($slotJam, 'pesanan')));
        $maksOmzetJam = max(1, max(array_column($slotJam, 'omzet')));
        foreach ($slotJam as &$slot) {
            $slot['persen_pesanan'] = (int) round(($slot['pesanan'] / $maksPesananJam) * 100);
            $slot['persen_omzet'] = (int) round(($slot['omzet'] / $maksOmzetJam) * 100);
        }
        unset($slot);

        // 5. Analisis Profitabilitas Menu (Menu Engineering Tabs)
        $semuaProduk = Produk::with(['kategori', 'resep.bahanBaku'])
            ->where('tersedia', true)
            ->get();

        $produkAnalisis = $semuaProduk->map(function (Produk $p) {
            $hpp = $p->hpp > 0 ? $p->hpp : (int) round($p->harga_dasar * 0.38);
            $marginRp = max(0, $p->harga_dasar - $hpp);
            $marginPersen = $p->harga_dasar > 0 ? round(($marginRp / $p->harga_dasar) * 100, 1) : 0.0;
            $terjual = (int) $p->total_terjual;
            $omzetTotal = $p->harga_dasar * $terjual;
            $profitTotal = $marginRp * $terjual;

            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'kategori' => $p->kategori?->nama ?? 'Menu',
                'harga' => $p->harga_dasar,
                'hpp' => $hpp,
                'margin_rp' => $marginRp,
                'margin_persen' => $marginPersen,
                'terjual' => $terjual,
                'omzet_total' => $omzetTotal,
                'profit_total' => $profitTotal,
                'gambar' => $p->urlGambar(),
            ];
        });

        // Tab 1: Top 10 Terlaris (Best Sellers)
        $top10Menu = $produkAnalisis->sortByDesc('terjual')->take(10)->values();

        // Tab 2: Margin Tertinggi vs Terendah
        $topMarginTertinggi = $produkAnalisis->sortByDesc('margin_persen')->take(5)->values();
        $topMarginTerendah = $produkAnalisis->sortBy('margin_persen')->take(5)->values();

        // Tab 3: Slow-Moving Items (Terendah / Evaluasi Bundling)
        $slowMovingMenu = $produkAnalisis->sortBy('terjual')->take(8)->values();

        // 6. Pusat Audit, Pengawasan Aset & Fraud Prevention
        // A. Valuasi Aset Inventaris Saat Ini
        $totalValuasiGudang = (int) BahanBaku::query()
            ->selectRaw('SUM(stok_saat_ini * harga_beli_per_satuan) as total')
            ->value('total');

        $top5BahanValuasi = BahanBaku::query()
            ->selectRaw('id, nama, satuan, stok_saat_ini, harga_beli_per_satuan, (stok_saat_ini * harga_beli_per_satuan) as nilai_total')
            ->orderByDesc('nilai_total')
            ->take(5)
            ->get();

        $daftarBahanKritis = BahanBaku::query()
            ->whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->orderBy('stok_saat_ini')
            ->take(6)
            ->get();
        $bahanKritisCount = $daftarBahanKritis->count();

        // B. Log Audit Shift & Selisih Kas (Shift Kasir Reconciliation)
        $queryShift = ShiftKasir::with(['kasir', 'outlet'])->latest('waktu_buka');
        if ($outletId !== 'semua') {
            $queryShift->where('outlet_id', $outletId);
        }
        $riwayatShiftKasir = $queryShift->take(8)->get();

        // C. Log Transaksi Dibatalkan (Void / Refund) & Log Waste Bahan Baku
        $daftarVoid = Pesanan::with(['kasir', 'user'])
            ->where('status', StatusPesanan::Dibatalkan->value)
            ->whereNotNull('dibatalkan_pada')
            ->latest('dibatalkan_pada')
            ->take(6)
            ->get();

        $daftarWaste = MutasiStok::with(['bahanBaku', 'user'])
            ->whereIn('jenis', ['waste', 'rusak', 'selisih_kurang'])
            ->latest('waktu')
            ->take(6)
            ->get();

        // 7. Manajemen Strategis: Approval Center & Staff Management
        $pendingApprovals = PengajuanApproval::with('pemohon')
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $daftarStaf = User::query()
            ->whereIn('peran', [Peran::Admin->value, Peran::Kasir->value, Peran::Owner->value])
            ->orderBy('peran')
            ->orderBy('nama')
            ->get();

        // 8. Ringkasan Laporan Laba Rugi Sederhana (P&L Statement)
        $pnl = [
            'gross_sales' => $omzetKotor,
            'diskon' => $totalDiskon,
            'net_revenue' => $pendapatanBersih,
            'cogs_hpp' => $totalHpp,
            'gross_profit' => $labaKotor,
            'gross_margin_pct' => $marginKotorPersen,
            'biaya_restock' => $totalBelanjaPo,
            'kerugian_waste' => $totalKerugianWaste,
            'biaya_operasional' => (int) round($pendapatanBersih * 0.12), // 12% overhead utilitas, sewa & operasional
            'operating_net_profit' => max(0, $labaKotor - $totalKerugianWaste - (int) round($pendapatanBersih * 0.12)),
        ];

        return view('admin.owner.dashboard', compact(
            'rentang',
            'outletId',
            'customMulai',
            'customSelesai',
            'mulai',
            'selesai',
            'labelPeriode',
            'labelLalu',
            'daftarOutlet',
            'outletAktif',
            'omzetKotor',
            'pertumbuhanOmzetKotor',
            'pendapatanBersih',
            'pertumbuhanPendapatanBersih',
            'totalHpp',
            'labaKotor',
            'marginKotorPersen',
            'pertumbuhanLabaKotor',
            'totalTransaksi',
            'pertumbuhanTransaksi',
            'aov',
            'pertumbuhanAov',
            'totalBelanjaPo',
            'pertumbuhanBelanjaPo',
            'totalKerugianWaste',
            'pertumbuhanKerugianWaste',
            'dataTren',
            'distribusiLayanan',
            'metodeBayarStats',
            'slotJam',
            'top10Menu',
            'topMarginTertinggi',
            'topMarginTerendah',
            'slowMovingMenu',
            'totalValuasiGudang',
            'top5BahanValuasi',
            'daftarBahanKritis',
            'bahanKritisCount',
            'riwayatShiftKasir',
            'daftarVoid',
            'daftarWaste',
            'pendingApprovals',
            'daftarStaf',
            'pnl'
        ));
    }

    /**
     * Helper perhitungan persentase kenaikan / penurunan (+X% / -X%).
     */
    private function hitungPertumbuhan(int|float $sekarang, int|float $sebelum): array
    {
        if ($sebelum <= 0) {
            return [
                'nilai' => $sekarang > 0 ? 100.0 : 0.0,
                'arah' => 'naik',
                'teks' => $sekarang > 0 ? '+100%' : '0%',
                'warna' => 'emerald',
            ];
        }

        $persen = round((($sekarang - $sebelum) / $sebelum) * 100, 1);
        $arah = $persen >= 0 ? 'naik' : 'turun';

        return [
            'nilai' => abs($persen),
            'arah' => $arah,
            'teks' => ($persen >= 0 ? '+' : '') . $persen . '%',
            'warna' => $persen >= 0 ? 'emerald' : 'rose',
        ];
    }

    /**
     * Helper pembuatan titik data grafik tren multi-line / area.
     */
    private function buatDataTrenGrafik(Carbon $mulai, Carbon $selesai, string $outletId): array
    {
        $selisihHari = max(1, (int) $mulai->diffInDays($selesai));
        $titik = [];

        // Buat rentang per hari (maksimal 31 titik)
        $langkah = max(1, (int) ceil($selisihHari / 14));
        $saatIni = $mulai->copy();

        while ($saatIni <= $selesai) {
            $ujungHari = $saatIni->copy()->endOfDay();
            $label = $saatIni->translatedFormat('d M');

            $query = Pesanan::query()
                ->whereIn('status', [StatusPesanan::Selesai->value, StatusPesanan::Lunas->value, StatusPesanan::Diproses->value])
                ->whereBetween('dibuat_pada', [$saatIni, $ujungHari]);

            if ($outletId !== 'semua') {
                $query->where('outlet_id', $outletId);
            }

            $pesananHari = $query->with('items.produk')->get();
            $net = (int) $pesananHari->sum('total_akhir');

            $hpp = 0;
            foreach ($pesananHari as $p) {
                foreach ($p->items as $item) {
                    $uHpp = $item->produk?->hpp ?? (int) round($item->harga_satuan * 0.38);
                    $hpp += (int) ($uHpp * $item->qty);
                }
            }
            $gross = max(0, $net - $hpp);

            $titik[] = [
                'tanggal' => $label,
                'net_revenue' => $net,
                'hpp' => $hpp,
                'laba_kotor' => $gross,
            ];

            $saatIni->addDays($langkah);
        }

        // Hitung skala maksimum untuk rendering SVG Chart
        $maksNilai = max(1, max(array_column($titik, 'net_revenue') ?: [1]));
        foreach ($titik as &$t) {
            $t['pct_net'] = round(($t['net_revenue'] / $maksNilai) * 100);
            $t['pct_hpp'] = round(($t['hpp'] / $maksNilai) * 100);
            $t['pct_gross'] = round(($t['laba_kotor'] / $maksNilai) * 100);
        }
        unset($t);

        return [
            'titik' => $titik,
            'maks_nilai' => $maksNilai,
        ];
    }

    /**
     * Ekspor Laporan Eksekutif (CSV / Excel & Print View).
     */
    public function exportLaporan(Request $request): StreamedResponse|View
    {
        $tipe = (string) $request->query('format', 'excel');
        $rentang = (string) $request->query('rentang', 'bulan_ini');
        $outletId = (string) $request->query('outlet_id', 'semua');

        $mulai = match ($rentang) {
            'hari_ini' => Carbon::today(),
            '7_hari' => Carbon::now()->subDays(6)->startOfDay(),
            'bulan_lalu' => Carbon::now()->subMonth()->startOfMonth(),
            default => Carbon::now()->startOfMonth(),
        };
        $selesai = $rentang === 'bulan_lalu' ? Carbon::now()->subMonth()->endOfMonth() : Carbon::now()->endOfDay();

        $query = Pesanan::query()
            ->with(['items.produk', 'kasir'])
            ->whereIn('status', [StatusPesanan::Selesai->value, StatusPesanan::Lunas->value])
            ->whereBetween('dibuat_pada', [$mulai, $selesai]);

        if ($outletId !== 'semua') {
            $query->where('outlet_id', $outletId);
        }

        $daftarPesanan = $query->get();

        if ($tipe === 'print') {
            return view('admin.owner.laporan-print', compact('daftarPesanan', 'mulai', 'selesai', 'rentang'));
        }

        // Export CSV untuk Excel dengan UTF-8 BOM
        $namaFile = 'Laporan-Eksekutif-Sembada-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($daftarPesanan, $mulai, $selesai): void {
            $handle = fopen('php://output', 'w');
            // Tulis UTF-8 BOM agar Excel membaca karakter dan aksen dengan benar
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['SEMBADA COFFEE & EATERY - LAPORAN EKSEKUTIF KINERJA OUTLET']);
            fputcsv($handle, ['Periode', $mulai->format('d/m/Y') . ' s/d ' . $selesai->format('d/m/Y')]);
            fputcsv($handle, ['Dicetak Pada', now()->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') . ' WIB']);
            fputcsv($handle, []);

            fputcsv($handle, ['No', 'Kode Pesanan', 'Waktu Transaksi', 'Jenis Layanan', 'Metode Bayar', 'Subtotal (Rp)', 'Diskon (Rp)', 'Pajak (Rp)', 'Total Akhir (Rp)', 'Kasir']);

            $no = 1;
            foreach ($daftarPesanan as $p) {
                fputcsv($handle, [
                    $no++,
                    $p->kode,
                    $p->dibuat_pada?->format('d/m/Y H:i') ?? '-',
                    $p->jenis_layanan?->value ?? '-',
                    $p->metode_bayar?->value ?? 'QRIS',
                    $p->subtotal,
                    $p->diskon,
                    $p->pajak,
                    $p->total_akhir,
                    $p->kasir?->nama ?? 'Kasir Online',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['RINGKASAN TOTAL']);
            fputcsv($handle, ['Total Transaksi', $daftarPesanan->count()]);
            fputcsv($handle, ['Total Omzet Kotor', (int) $daftarPesanan->sum('subtotal')]);
            fputcsv($handle, ['Total Potongan Diskon', (int) $daftarPesanan->sum('diskon')]);
            fputcsv($handle, ['Total Pendapatan Bersih', (int) $daftarPesanan->sum('total_akhir')]);

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ]);
    }

    /**
     * Keputusan Approval Strategis oleh Owner (Setujui / Tolak).
     */
    public function putuskanApproval(Request $request, PengajuanApproval $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $statusLama = $pengajuan->status;
        $pengajuan->update([
            'status' => $validated['keputusan'],
            'catatan_owner' => $validated['catatan'] ?? null,
            'diputuskan_oleh' => auth()->id(),
            'diputuskan_pada' => now(),
        ]);

        // Jika pengajuan adalah PO, sinkronkan ke tabel purchase_order
        if ($pengajuan->tipe === 'purchase_order' && $pengajuan->referensi_id) {
            $po = PurchaseOrder::find($pengajuan->referensi_id);
            if ($po) {
                $statusBaru = $validated['keputusan'] === 'disetujui' ? 'disetujui' : 'dibatalkan';
                $po->update(['status' => $statusBaru]);
            }
        }

        // Catat di Audit Log
        AuditLog::catat(
            aksi: 'keputusan_approval_owner',
            objekTipe: 'pengajuan_approval',
            objekId: $pengajuan->id,
            sebelum: ['status' => $statusLama],
            sesudah: ['status' => $validated['keputusan'], 'catatan' => $validated['catatan'] ?? null],
            alasan: "Keputusan Owner atas pengajuan '{$pengajuan->judul}': {$validated['keputusan']}"
        );

        $teksKeputusan = $validated['keputusan'] === 'disetujui' ? 'berhasil disetujui' : 'telah ditolak';

        return back()->with('sukses', "Pengajuan '{$pengajuan->judul}' {$teksKeputusan} oleh Owner.");
    }

    /**
     * Tambah Staf Baru Khusus Manajemen (Admin / Kasir).
     */
    public function tambahStaf(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'peran' => ['required', 'in:kasir,admin'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::query()->create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'telepon' => $validated['telepon'] ?? null,
            'peran' => Peran::from($validated['peran']),
            'password' => Hash::make($validated['password']),
            'aktif' => true,
        ]);

        AuditLog::catat(
            aksi: 'tambah_staf_owner',
            objekTipe: 'users',
            objekId: $user->id,
            sebelum: null,
            sesudah: ['nama' => $user->nama, 'email' => $user->email, 'peran' => $user->peran->value],
            alasan: "Owner menambahkan staf baru: {$user->nama} ({$user->peran->label()})"
        );

        return back()->with('sukses', "Staf baru {$user->nama} ({$user->peran->label()}) berhasil ditambahkan ke sistem.");
    }

    /**
     * Ubah Peran Staf (Admin <-> Kasir).
     */
    public function ubahPeranStaf(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'peran' => ['required', 'in:kasir,admin'],
        ]);

        if ($user->adalahOwner()) {
            return back()->with('galat', 'Peran akun Owner Utama tidak dapat diubah.');
        }

        $peranLama = $user->peran->value;
        $user->update(['peran' => Peran::from($validated['peran'])]);

        AuditLog::catat(
            aksi: 'ubah_peran_staf_owner',
            objekTipe: 'users',
            objekId: $user->id,
            sebelum: ['peran' => $peranLama],
            sesudah: ['peran' => $validated['peran']],
            alasan: "Owner mengubah peran staf {$user->nama} dari {$peranLama} menjadi {$validated['peran']}"
        );

        return back()->with('sukses', "Hak akses staf {$user->nama} berhasil diubah menjadi {$user->peran->label()}.");
    }

    /**
     * Ubah Status Keaktifan Akun Staf (Aktif / Nonaktifkan).
     */
    public function ubahStatusStaf(Request $request, User $user): RedirectResponse
    {
        if ($user->adalahOwner()) {
            return back()->with('galat', 'Akun Owner Utama tidak dapat dinonaktifkan.');
        }

        $statusLama = $user->aktif;
        $statusBaru = !$statusLama;
        $user->update(['aktif' => $statusBaru]);

        $label = $statusBaru ? 'diaktifkan kembali' : 'dinonaktifkan (akses dicabut)';

        AuditLog::catat(
            aksi: 'ubah_status_staf_owner',
            objekTipe: 'users',
            objekId: $user->id,
            sebelum: ['aktif' => $statusLama],
            sesudah: ['aktif' => $statusBaru],
            alasan: "Owner mengubah status staf {$user->nama}: {$label}"
        );

        return back()->with('sukses', "Akun staf {$user->nama} berhasil {$label}.");
    }

    /**
     * Reset Password Akun Staf oleh Owner.
     */
    public function resetPasswordStaf(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password_baru' => ['required', 'string', 'min:6'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        AuditLog::catat(
            aksi: 'reset_password_staf_owner',
            objekTipe: 'users',
            objekId: $user->id,
            sebelum: null,
            sesudah: ['password_reset' => true],
            alasan: "Owner mereset kredensial password untuk staf {$user->nama}"
        );

        return back()->with('sukses', "Password staf {$user->nama} berhasil diperbarui.");
    }

    /**
     * Menu Engineering Matrix (BCG / Kasavana & Smith Matrix).
     */
    public function menuEngineering(Request $request): View
    {
        $kategoriTerpilih = (string) $request->query('kategori', 'semua');

        $query = Produk::with(['kategori', 'resep.bahanBaku']);
        if ($kategoriTerpilih !== 'semua') {
            $query->where('kategori_id', $kategoriTerpilih);
        }
        $produkList = $query->get();

        $kategoriList = Kategori::query()->orderBy('urutan')->get();

        // Olah data matriks
        $matrixData = $produkList->map(function (Produk $p) {
            $hpp = $p->hpp > 0 ? $p->hpp : (int) round($p->harga_dasar * 0.38);
            $marginRp = max(0, $p->harga_dasar - $hpp);
            $marginPersen = $p->harga_dasar > 0 ? round(($marginRp / $p->harga_dasar) * 100, 1) : 0.0;
            $volume = (int) $p->total_terjual;
            $omzetTotal = $p->harga_dasar * $volume;
            $profitTotal = $marginRp * $volume;

            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'sku' => $p->sku,
                'kategori' => $p->kategori?->nama ?? 'Menu',
                'harga' => $p->harga_dasar,
                'hpp' => $hpp,
                'margin_rp' => $marginRp,
                'margin_persen' => $marginPersen,
                'volume' => $volume,
                'omzet_total' => $omzetTotal,
                'profit_total' => $profitTotal,
                'tersedia' => $p->tersedia,
                'unggulan' => $p->unggulan,
                'resep_count' => $p->resep->count(),
                'gambar' => $p->urlGambar(),
            ];
        });

        // Hitung Ambang Batas (Benchmark Kasavana & Smith 70% Popularity Rule)
        $avgVol = $matrixData->avg('volume') ?? 250;
        $benchmarkVolume = max(100, (int) round(0.7 * $avgVol));
        $benchmarkMargin = 19500;

        // Klasifikasi Kuadran Kasavana & Smith
        $matrixData = $matrixData->map(function (array $item) use ($benchmarkMargin, $benchmarkVolume): array {
            $highMargin = $item['margin_rp'] >= $benchmarkMargin;
            $highVolume = $item['volume'] >= $benchmarkVolume;

            if ($highMargin && $highVolume) {
                $item['kuadran'] = 'star';
                $item['badge'] = '⭐ Star';
                $item['warna'] = 'emerald';
                $item['rekomendasi'] = 'Pertahankan rasa & SOP konsisten, jaga supply chain bahan baku agar tidak pernah out of stock.';
            } elseif (!$highMargin && $highVolume) {
                $item['kuadran'] = 'workhorse';
                $item['badge'] = '🐎 Workhorse (Plowhorse)';
                $item['warna'] = 'amber';
                $item['rekomendasi'] = 'Favorit pelanggan namun margin tipis. Rekomendasi: Naikkan harga bertahap Rp 1.500 atau optimasi takaran HPP tanpa menurunkan rasa.';
            } elseif ($highMargin && !$highVolume) {
                $item['kuadran'] = 'puzzle';
                $item['badge'] = '🧩 Puzzle (Opportunity)';
                $item['warna'] = 'indigo';
                $item['rekomendasi'] = 'Sangat menguntungkan tapi kurang populer. Rekomendasi: Pasang banner promosi di etalase, buat bundle hemat, edukasi kasir untuk upselling.';
            } else {
                $item['kuadran'] = 'dog';
                $item['badge'] = '🐕 Dog';
                $item['warna'] = 'rose';
                $item['rekomendasi'] = 'Margin rendah dan volume sepi. Beban inventaris. Pertimbangkan reformulasi resep baru atau ganti menu.';
            }

            return $item;
        });

        $stars = $matrixData->filter(fn ($i) => $i['kuadran'] === 'star')->values();
        $workhorses = $matrixData->filter(fn ($i) => $i['kuadran'] === 'workhorse')->values();
        $puzzles = $matrixData->filter(fn ($i) => $i['kuadran'] === 'puzzle')->values();
        $dogs = $matrixData->filter(fn ($i) => $i['kuadran'] === 'dog')->values();

        $totalOmzetSemua = $matrixData->sum('omzet_total');
        $totalProfitSemua = $matrixData->sum('profit_total');

        return view('admin.owner.menu-engineering', compact(
            'matrixData',
            'benchmarkMargin',
            'benchmarkVolume',
            'stars',
            'workhorses',
            'puzzles',
            'dogs',
            'kategoriList',
            'kategoriTerpilih',
            'totalOmzetSemua',
            'totalProfitSemua',
        ));
    }

    /**
     * Valuasi Aset Inventori & Rantai Pasok (Supply Chain Intelligence).
     */
    public function valuasiAset(Request $request): View
    {
        $daftarBahan = BahanBaku::query()
            ->withCount('mutasi')
            ->orderByRaw('(stok_saat_ini * harga_beli_per_satuan) DESC')
            ->get();

        // 1. Kategorisasi Aset Bahan Baku Kafe
        $kategoriAset = [
            'biji_kopi' => ['label' => 'Biji Kopi Specialty (Beans)', 'items' => collect(), 'total_nilai' => 0, 'warna' => '#78533B'],
            'dairy_susu' => ['label' => 'Dairy & Susu Segar', 'items' => collect(), 'total_nilai' => 0, 'warna' => '#3B82F6'],
            'sirup_bubuk' => ['label' => 'Sirup, Gula & Pure Powder', 'items' => collect(), 'total_nilai' => 0, 'warna' => '#10B981'],
            'protein_makanan' => ['label' => 'Bahan Masakan & Protein', 'items' => collect(), 'total_nilai' => 0, 'warna' => '#F59E0B'],
            'pastry_kemasan' => ['label' => 'Pastry, Adonan & Kemasan', 'items' => collect(), 'total_nilai' => 0, 'warna' => '#8B5CF6'],
        ];

        $totalValuasiGudang = 0;
        $totalItemKritis = 0;

        foreach ($daftarBahan as $bahan) {
            $nilaiItem = (int) round($bahan->stok_saat_ini * $bahan->harga_beli_per_satuan);
            $totalValuasiGudang += $nilaiItem;

            if ($bahan->apakahKritis()) {
                $totalItemKritis++;
            }

            $nama = strtolower($bahan->nama);
            $kelompok = match (true) {
                str_contains($nama, 'kopi') || str_contains($nama, 'arabika') || str_contains($nama, 'robusta') || str_contains($nama, 'bean') => 'biji_kopi',
                str_contains($nama, 'susu') || str_contains($nama, 'dairy') || str_contains($nama, 'cream') => 'dairy_susu',
                str_contains($nama, 'gula') || str_contains($nama, 'sirup') || str_contains($nama, 'matcha') || str_contains($nama, 'powder') => 'sirup_bubuk',
                str_contains($nama, 'ayam') || str_contains($nama, 'daging') || str_contains($nama, 'beras') || str_contains($nama, 'minyak') => 'protein_makanan',
                default => 'pastry_kemasan',
            };

            $bahan->nilai_rupiah = $nilaiItem;
            $kategoriAset[$kelompok]['items']->push($bahan);
            $kategoriAset[$kelompok]['total_nilai'] += $nilaiItem;
        }

        // Hitung persentase nilai per kelompok aset
        foreach ($kategoriAset as &$kat) {
            $kat['persen'] = $totalValuasiGudang > 0 ? round(($kat['total_nilai'] / $totalValuasiGudang) * 100, 1) : 0.0;
        }
        unset($kat);

        // 2. Data Supplier & Riwayat Purchase Order
        $daftarSupplier = Supplier::withCount('purchaseOrders')->get();
        $daftarPo = PurchaseOrder::with(['supplier', 'items.bahanBaku', 'pembuat'])
            ->latest()
            ->take(10)
            ->get();

        $totalBelanjaPo = (int) PurchaseOrder::query()->whereIn('status', ['disetujui', 'diterima'])->sum('total_biaya');

        return view('admin.owner.valuasi-aset', compact(
            'daftarBahan',
            'kategoriAset',
            'totalValuasiGudang',
            'totalItemKritis',
            'daftarSupplier',
            'daftarPo',
            'totalBelanjaPo',
        ));
    }

    /**
     * Integritas Operasional & Audit Trail Staf Kafe.
     */
    public function auditTim(Request $request): View
    {
        $filterAksi = (string) $request->query('aksi', 'semua');

        $queryAudit = AuditLog::with('user')->latest('waktu');

        if ($filterAksi !== 'semua') {
            $queryAudit->where('aksi', $filterAksi);
        }

        $daftarAudit = $queryAudit->paginate(25)->withQueryString();

        // Metrik Staf: Pembagian Peran & Aktivitas Transaksi Kasir
        $totalPengguna = User::query()->count();
        $penggunaPerPeran = [
            'owner' => User::query()->where('peran', Peran::Owner->value)->count(),
            'admin' => User::query()->where('peran', Peran::Admin->value)->count(),
            'kasir' => User::query()->where('peran', Peran::Kasir->value)->count(),
            'pelanggan' => User::query()->where('peran', Peran::Pelanggan->value)->count(),
        ];

        // Performa Tim Operasional Kasir
        $performaKasir = User::query()
            ->whereIn('peran', [Peran::Kasir->value, Peran::Admin->value])
            ->get()
            ->map(function (User $u) {
                $pesananDitangani = Pesanan::query()
                    ->where('kasir_id', $u->id)
                    ->whereIn('status', [StatusPesanan::Selesai->value, StatusPesanan::Lunas->value])
                    ->get();

                return [
                    'id' => $u->id,
                    'nama' => $u->nama,
                    'email' => $u->email,
                    'peran' => $u->peran->label(),
                    'total_transaksi' => $pesananDitangani->count(),
                    'total_nominal' => (int) $pesananDitangani->sum('total_akhir'),
                    'login_terakhir' => AuditLog::query()
                        ->where('user_id', $u->id)
                        ->where('aksi', 'login_berhasil')
                        ->latest('waktu')
                        ->value('waktu'),
                ];
            });

        // Daftar aksi yang tersedia untuk filter
        $opsiAksi = AuditLog::query()
            ->select('aksi')
            ->distinct()
            ->pluck('aksi')
            ->all();

        // Metrik Ringkasan Audit
        $totalLog = AuditLog::query()->count();
        $logHariIni = AuditLog::query()->whereDate('waktu', Carbon::today())->count();
        $tindakanKritisCount = AuditLog::query()->whereIn('aksi', [
            'ubah_peran_staf_owner',
            'reset_password_staf_owner',
            'keputusan_approval_owner',
            'verifikasi_pembayaran_manual',
            'ubah_status_staf_owner',
        ])->count();
        $totalStafAktif = User::query()->whereIn('peran', [Peran::Admin->value, Peran::Kasir->value])->where('aktif', true)->count();

        return view('admin.owner.audit', compact(
            'daftarAudit',
            'filterAksi',
            'opsiAksi',
            'totalPengguna',
            'penggunaPerPeran',
            'performaKasir',
            'totalLog',
            'logHariIni',
            'tindakanKritisCount',
            'totalStafAktif',
        ));
    }
}
