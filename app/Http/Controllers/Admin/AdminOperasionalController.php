<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\LayananPesanan;
use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BahanBaku;
use App\Models\ItemPo;
use App\Models\Kategori;
use App\Models\Meja;
use App\Models\Member;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\PurchaseOrder;
use App\Models\Resep;
use App\Models\Reservasi;
use App\Models\Supplier;
use App\Models\TiketRetur;
use App\Models\User;
use App\Models\ZonaPengiriman;
use App\Services\Pesanan\UbahStatusPesanan;
use App\Services\Stok\OpnameService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOperasionalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $rentang = in_array($request->query('rentang'), ['hari_ini', 'minggu_ini', '7_hari', 'bulan_ini'], true)
            ? (string) $request->query('rentang')
            : 'hari_ini';

        if ($rentang === '7_hari') {
            $rentang = 'minggu_ini';
        }

        $sekarangWib = now()->timezone('Asia/Jakarta');

        [$awalWib, $akhirWib, $awalSebelumnyaWib, $akhirSebelumnyaWib] = match ($rentang) {
            'minggu_ini' => [
                $sekarangWib->copy()->subDays(6)->startOfDay(),
                $sekarangWib->copy()->endOfDay(),
                $sekarangWib->copy()->subDays(13)->startOfDay(),
                $sekarangWib->copy()->subDays(7)->endOfDay(),
            ],
            'bulan_ini' => [
                $sekarangWib->copy()->startOfMonth(),
                $sekarangWib->copy()->endOfMonth(),
                $sekarangWib->copy()->subMonthNoOverflow()->startOfMonth(),
                $sekarangWib->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            default => [
                $sekarangWib->copy()->startOfDay(),
                $sekarangWib->copy()->endOfDay(),
                $sekarangWib->copy()->subDay()->startOfDay(),
                $sekarangWib->copy()->subDay()->endOfDay(),
            ],
        };

        $awalUtc = $awalWib->copy()->timezone('UTC');
        $akhirUtc = $akhirWib->copy()->timezone('UTC');
        $awalSebelumnyaUtc = $awalSebelumnyaWib->copy()->timezone('UTC');
        $akhirSebelumnyaUtc = $akhirSebelumnyaWib->copy()->timezone('UTC');

        $statusSah = [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Dikirim->value,
            StatusPesanan::Selesai->value,
        ];

        $pendapatanHariIni = (int) Pesanan::query()
            ->whereIn('status', $statusSah)
            ->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])
            ->sum('total_akhir');

        $pendapatanSebelumnya = (int) Pesanan::query()
            ->whereIn('status', $statusSah)
            ->whereBetween('dibuat_pada', [$awalSebelumnyaUtc, $akhirSebelumnyaUtc])
            ->sum('total_akhir');

        $persenDeltaPendapatan = $pendapatanSebelumnya > 0
            ? (int) round((($pendapatanHariIni - $pendapatanSebelumnya) / $pendapatanSebelumnya) * 100)
            : ($pendapatanHariIni > 0 ? 100 : 0);

        $totalPendapatanBulanIni = (int) Pesanan::query()
            ->whereIn('status', $statusSah)
            ->where('dibuat_pada', '>=', $sekarangWib->copy()->startOfMonth()->timezone('UTC'))
            ->sum('total_akhir');

        $pesananMasukPeriode = Pesanan::query()
            ->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])
            ->count();

        $pesananMenunggu = Pesanan::query()
            ->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])
            ->whereIn('status', [StatusPesanan::MenungguPembayaran->value, StatusPesanan::Lunas->value])
            ->count();

        $pesananAktif = Pesanan::query()
            ->whereIn('status', [
                StatusPesanan::MenungguPembayaran->value,
                StatusPesanan::Lunas->value,
                StatusPesanan::Diproses->value,
                StatusPesanan::SiapDiambil->value,
                StatusPesanan::Dikirim->value,
            ])
            ->count();

        $pelangganAktif = User::query()
            ->where('peran', Peran::Pelanggan->value)
            ->where('aktif', true)
            ->count();

        $memberBaruBulanIni = Member::query()
            ->where('created_at', '>=', $sekarangWib->copy()->startOfMonth()->timezone('UTC'))
            ->count();

        $pengirimanBerjalan = Pengiriman::query()
            ->whereIn('status', ['menunggu_kurir', 'dalam_perjalanan'])
            ->count();

        $statusBreakdown = [
            'selesai' => Pesanan::query()->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])->whereIn('status', [StatusPesanan::Lunas->value, StatusPesanan::Selesai->value])->count(),
            'menunggu' => Pesanan::query()->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])->where('status', StatusPesanan::MenungguPembayaran->value)->count(),
            'diproses' => Pesanan::query()->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])->whereIn('status', [StatusPesanan::Diproses->value, StatusPesanan::SiapDiambil->value])->count(),
            'dikirim' => Pesanan::query()->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])->where('status', StatusPesanan::Dikirim->value)->count(),
            'dibatalkan' => Pesanan::query()->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])->whereIn('status', [StatusPesanan::Dibatalkan->value, StatusPesanan::Kedaluwarsa->value])->count(),
        ];

        $pesananUntukGrafik = Pesanan::with('items')
            ->whereIn('status', $statusSah)
            ->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])
            ->get(['id', 'dibuat_pada', 'total_akhir', 'jenis_layanan']);

        if ($rentang === 'minggu_ini') {
            // Menampilkan data berdasarkan hari (7 hari)
            $slotJam = [];
            for ($d = 6; $d >= 0; $d--) {
                $tgl = $sekarangWib->copy()->subDays($d);
                $key = $tgl->format('Y-m-d');
                $slotJam[$key] = [
                    'label' => $tgl->locale('id')->isoFormat('ddd, D MMM'),
                    'item' => 0,
                    'omzet' => 0,
                    'pesanan' => 0,
                ];
            }
            foreach ($pesananUntukGrafik as $pGraf) {
                $tglWib = $pGraf->dibuat_pada?->copy()->timezone('Asia/Jakarta')->format('Y-m-d');
                if (isset($slotJam[$tglWib])) {
                    $slotJam[$tglWib]['item'] += max(1, (int) $pGraf->items->sum('qty'));
                    $slotJam[$tglWib]['omzet'] += (int) $pGraf->total_akhir;
                    $slotJam[$tglWib]['pesanan']++;
                }
            }
        } elseif ($rentang === 'bulan_ini') {
            // Menampilkan data berdasarkan periode bulanan (mingguan dalam bulan)
            $slotJam = [
                1 => ['label' => 'Mgg 1 (1-7)', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                2 => ['label' => 'Mgg 2 (8-14)', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                3 => ['label' => 'Mgg 3 (15-21)', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                4 => ['label' => 'Mgg 4 (22-28)', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                5 => ['label' => 'Mgg 5 (29+)', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
            ];
            foreach ($pesananUntukGrafik as $pGraf) {
                $hari = (int) ($pGraf->dibuat_pada?->copy()->timezone('Asia/Jakarta')->format('j') ?? 1);
                $bucket = match (true) {
                    $hari <= 7 => 1,
                    $hari <= 14 => 2,
                    $hari <= 21 => 3,
                    $hari <= 28 => 4,
                    default => 5,
                };
                $slotJam[$bucket]['item'] += max(1, (int) $pGraf->items->sum('qty'));
                $slotJam[$bucket]['omzet'] += (int) $pGraf->total_akhir;
                $slotJam[$bucket]['pesanan']++;
            }
        } else {
            // Hari ini: Menampilkan data berdasarkan jam
            $slotJam = [
                13 => ['label' => '13:00', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                15 => ['label' => '15:00', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                17 => ['label' => '17:00', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                19 => ['label' => '19:00', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                21 => ['label' => '21:00', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
                23 => ['label' => '23:00', 'item' => 0, 'omzet' => 0, 'pesanan' => 0],
            ];

            foreach ($pesananUntukGrafik as $pGraf) {
                $jamWib = (int) ($pGraf->dibuat_pada?->copy()->timezone('Asia/Jakarta')->format('G') ?? 13);
                $bucket = match (true) {
                    $jamWib < 15 => 13,
                    $jamWib < 17 => 15,
                    $jamWib < 19 => 17,
                    $jamWib < 21 => 19,
                    $jamWib < 23 => 21,
                    default => 23,
                };
                $slotJam[$bucket]['item'] += max(1, (int) $pGraf->items->sum('qty'));
                $slotJam[$bucket]['omzet'] += (int) $pGraf->total_akhir;
                $slotJam[$bucket]['pesanan']++;
            }
        }

        $maksItemSlot = max(1, max(array_column($slotJam, 'item')));
        $maksOmzetSlot = max(1, max(array_column($slotJam, 'omzet')));
        foreach ($slotJam as &$slot) {
            $slot['persen_item'] = (int) round(($slot['item'] / $maksItemSlot) * 100);
            $slot['persen_omzet'] = (int) round(($slot['omzet'] / $maksOmzetSlot) * 100);
        }
        unset($slot);

        $slotPuncak = collect($slotJam)->sortByDesc('omzet')->first();
        $layananDominan = $pesananUntukGrafik->groupBy(fn ($p) => $p->jenis_layanan?->label() ?? 'Dine-In')
            ->sortByDesc(fn ($g) => $g->count())
            ->keys()
            ->first() ?? 'Dine-In';

        $stokKritis = BahanBaku::query()
            ->whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->orderByRaw('stok_saat_ini / CASE WHEN stok_minimum > 0 THEN stok_minimum ELSE 1 END asc')
            ->get();

        $pesananTerbaru = Pesanan::with(['items', 'meja'])
            ->orderByDesc('dibuat_pada')
            ->take(8)
            ->get();

        $produkTerlaris = Produk::with('kategori')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'rentang',
            'pendapatanHariIni',
            'persenDeltaPendapatan',
            'totalPendapatanBulanIni',
            'pesananMasukPeriode',
            'pesananMenunggu',
            'pesananAktif',
            'pelangganAktif',
            'memberBaruBulanIni',
            'pengirimanBerjalan',
            'statusBreakdown',
            'slotJam',
            'slotPuncak',
            'layananDominan',
            'stokKritis',
            'pesananTerbaru',
            'produkTerlaris'
        ));
    }

    public function pesanan(): View
    {
        return view('admin.pesanan');
    }

    public function strukPdf(Request $request, string $kode): Response
    {
        $pesanan = Pesanan::with(['items.produk', 'pembayaran', 'meja'])
            ->where('kode', $kode)
            ->firstOrFail();

        $pdf = Pdf::loadView('pelanggan.pdf.struk', compact('pesanan'))
            ->setPaper('a5', 'portrait');

        if ($request->boolean('download')) {
            return $pdf->download("Struk-Sembada-{$pesanan->kode}.pdf");
        }

        return $pdf->stream("Struk-Sembada-{$pesanan->kode}.pdf");
    }

    public function produk(): View
    {
        $daftarProduk = Produk::with(['kategori', 'varian', 'resep.bahanBaku'])
            ->orderBy('kategori_id')
            ->orderBy('nama')
            ->get();
        $daftarKategori = Kategori::withCount('produk')->orderBy('urutan')->get();
        $daftarBahanBaku = BahanBaku::query()->orderBy('nama')->get();

        $stokMenipisCount = $daftarProduk->filter(fn (Produk $p): bool => !$p->stokResepMencukupi(1))->count();
        $produkNonAktifCount = $daftarProduk->where('tersedia', false)->count();

        return view('admin.produk', compact(
            'daftarProduk',
            'daftarKategori',
            'daftarBahanBaku',
            'stokMenipisCount',
            'produkNonAktifCount'
        ));
    }

    public function simpanProduk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'sku' => ['required', 'string', 'max:40', 'unique:produk,sku'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'harga_dasar' => ['required', 'integer', 'min:1000'],
            'hpp' => ['required', 'integer', 'min:0'],
            'origin' => ['nullable', 'string', 'max:100'],
            'tingkat_sangrai' => ['nullable', 'string', 'max:50'],
            'catatan_rasa_csv' => ['nullable', 'string'],
            'bisa_gilingan' => ['nullable', 'boolean'],
            'bisa_kustom_minuman' => ['nullable', 'boolean'],
            'unggulan' => ['nullable', 'boolean'],
        ]);

        $catatanRasa = !empty($validated['catatan_rasa_csv'])
            ? array_map('trim', explode(',', $validated['catatan_rasa_csv']))
            : ['Rich Aroma', 'Balanced'];

        $produk = Produk::query()->create([
            'kategori_id' => $validated['kategori_id'],
            'sku' => strtoupper($validated['sku']),
            'nama' => $validated['nama'],
            'slug' => Str::slug($validated['nama']) . '-' . strtolower(Str::random(4)),
            'deskripsi' => $validated['deskripsi'],
            'harga_dasar' => (int) $validated['harga_dasar'],
            'hpp' => (int) $validated['hpp'],
            'origin' => $validated['origin'] ?? 'Nusantara',
            'tingkat_sangrai' => $validated['tingkat_sangrai'] ?? 'Medium',
            'catatan_rasa' => $catatanRasa,
            'bisa_gilingan' => (bool) ($validated['bisa_gilingan'] ?? false),
            'bisa_kustom_minuman' => (bool) ($validated['bisa_kustom_minuman'] ?? true),
            'unggulan' => (bool) ($validated['unggulan'] ?? false),
            'tersedia' => true,
        ]);

        AuditLog::catat('tambah_produk', 'produk', $produk->id, null, [
            'nama' => $produk->nama,
            'harga_dasar' => $produk->harga_dasar,
        ]);

        return back()->with('sukses', "Produk {$produk->nama} berhasil ditambahkan ke katalog.");
    }

    public function perbaruiHargaProduk(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['sometimes', 'string', 'max:150'],
            'kategori_id' => ['sometimes', 'exists:kategori,id'],
            'deskripsi' => ['nullable', 'string'],
            'harga_dasar' => ['required', 'integer', 'min:1000'],
            'hpp' => ['required', 'integer', 'min:0'],
            'tersedia' => ['required', 'boolean'],
            'unggulan' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $sebelum = [
            'nama' => $produk->nama,
            'harga_dasar' => $produk->harga_dasar,
            'hpp' => $produk->hpp,
            'tersedia' => $produk->tersedia,
            'gambar_utama' => $produk->gambar_utama,
        ];

        $dataUpdate = [
            'harga_dasar' => (int) $validated['harga_dasar'],
            'hpp' => (int) $validated['hpp'],
            'tersedia' => (bool) $validated['tersedia'],
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $direktoriTujuan = public_path('assets/images/menu');
            File::ensureDirectoryExists($direktoriTujuan);

            $ekstensi = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $namaFile = Str::slug($validated['nama'] ?? $produk->nama) . '-' . strtolower(Str::random(6)) . '.' . $ekstensi;
            $file->move($direktoriTujuan, $namaFile);
            $dataUpdate['gambar_utama'] = 'assets/images/menu/' . $namaFile;
        }

        if (isset($validated['nama'])) {
            $dataUpdate['nama'] = $validated['nama'];
        }
        if (isset($validated['kategori_id'])) {
            $dataUpdate['kategori_id'] = $validated['kategori_id'];
        }
        if (array_key_exists('deskripsi', $validated)) {
            $dataUpdate['deskripsi'] = $validated['deskripsi'];
        }
        if ($request->has('unggulan')) {
            $dataUpdate['unggulan'] = (bool) $validated['unggulan'];
        }

        $produk->update($dataUpdate);

        AuditLog::catat('ubah_harga_produk', 'produk', $produk->id, $sebelum, $dataUpdate, 'Pembaruan produk oleh Admin');

        return back()->with('sukses', "Data produk {$produk->nama} berhasil diperbarui.");
    }

    public function simpanResepProduk(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'takaran' => ['required', 'numeric', 'min:0.1'],
        ]);

        Resep::query()->updateOrCreate(
            ['produk_id' => $produk->id, 'bahan_baku_id' => $validated['bahan_baku_id']],
            ['takaran' => (float) $validated['takaran']]
        );

        return back()->with('sukses', "Komposisi resep untuk {$produk->nama} berhasil disimpan.");
    }

    public function simpanBatchResepProduk(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['nullable', 'array'],
            'items.*.bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'items.*.takaran' => ['required', 'numeric', 'min:0.1'],
        ], [
            'items.*.bahan_baku_id.required' => 'Pilih bahan baku yang valid untuk setiap baris resep.',
            'items.*.takaran.min' => 'Takaran bahan baku minimal 0.1 unit.',
        ]);

        $itemsInput = $validated['items'] ?? [];
        $hppTerhitung = 0.0;

        DB::transaction(function () use ($produk, $itemsInput, &$hppTerhitung): void {
            Resep::query()->where('produk_id', $produk->id)->delete();

            $tergabung = [];
            foreach ($itemsInput as $row) {
                $id = (string) $row['bahan_baku_id'];
                $tergabung[$id] = ($tergabung[$id] ?? 0.0) + (float) $row['takaran'];
            }

            foreach ($tergabung as $bahanId => $takaranTotal) {
                if ($takaranTotal <= 0) {
                    continue;
                }

                $bahan = BahanBaku::query()->find($bahanId);
                Resep::query()->create([
                    'produk_id' => $produk->id,
                    'bahan_baku_id' => $bahanId,
                    'takaran' => round($takaranTotal, 2),
                ]);

                if ($bahan) {
                    $hppTerhitung += $takaranTotal * (int) $bahan->harga_beli_per_satuan;
                }
            }

            if (!empty($tergabung)) {
                $produk->update(['hpp' => (int) round($hppTerhitung)]);
            }

            AuditLog::catat(
                aksi: 'perbarui_bom_resep',
                objekTipe: 'produk',
                objekId: $produk->id,
                sebelum: null,
                sesudah: ['jumlah_bahan' => count($tergabung), 'hpp_terhitung' => (int) round($hppTerhitung)],
                alasan: "Pembaruan Bill of Materials menu {$produk->nama}"
            );
        });

        return redirect()
            ->route('admin.stok', ['tab' => 'bom'])
            ->with('sukses', "Formula Bill of Materials {$produk->nama} diperbarui (HPP otomatis: " . format_rupiah((int) round($hppTerhitung)) . ').');
    }

    public function eksporProdukCsv(): StreamedResponse
    {
        $daftarProduk = Produk::with('kategori')->orderBy('sku')->get();

        return response()->streamDownload(function () use ($daftarProduk): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['SKU', 'Nama Produk', 'Kategori', 'Harga Dasar (Rp)', 'HPP (Rp)', 'Tersedia', 'Total Terjual']);
            foreach ($daftarProduk as $p) {
                fputcsv($out, [
                    $p->sku,
                    $p->nama,
                    $p->kategori?->nama,
                    $p->harga_dasar,
                    $p->hpp,
                    $p->tersedia ? 'Ya' : 'Tidak',
                    $p->total_terjual,
                ]);
            }
            fclose($out);
        }, 'katalog-produk-sembada-' . now()->format('Ymd') . '.csv');
    }

    public function kategori(): RedirectResponse
    {
        return redirect()->route('admin.produk', ['tab' => 'kategori']);
    }

    public function simpanKategori(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        Kategori::query()->create([
            'nama' => $validated['nama'],
            'slug' => Str::slug($validated['nama']) . '-' . strtolower(Str::random(3)),
            'deskripsi' => $validated['deskripsi'],
            'urutan' => (int) $validated['urutan'],
            'aktif' => true,
        ]);

        return redirect()->route('admin.produk', ['tab' => 'kategori'])->with('sukses', 'Kategori baru berhasil ditambahkan.');
    }

    public function perbaruiKategori(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'urutan' => ['required', 'integer', 'min:1'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $kategori->update([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'urutan' => (int) $validated['urutan'],
            'aktif' => (bool) ($validated['aktif'] ?? true),
        ]);

        return redirect()->route('admin.produk', ['tab' => 'kategori'])->with('sukses', "Kategori {$kategori->nama} berhasil diperbarui.");
    }

    public function stok(Request $request): View
    {
        $tabAktif = in_array($request->query('tab'), ['stok', 'bom', 'waste', 'po', 'mutasi'], true)
            ? (string) $request->query('tab')
            : 'stok';

        $daftarBahan = BahanBaku::query()->orderBy('nama')->get();
        $riwayatMutasi = MutasiStok::with(['bahanBaku', 'user'])->orderByDesc('waktu')->take(35)->get();
        $daftarSupplier = Supplier::query()->orderBy('nama')->get();
        $daftarPo = PurchaseOrder::with(['supplier', 'items.bahanBaku', 'pembuat'])->orderByDesc('created_at')->take(20)->get();

        $daftarProdukBom = Produk::with(['kategori', 'resep.bahanBaku'])
            ->orderBy('kategori_id')
            ->orderBy('nama')
            ->get();
        $daftarKategori = Kategori::withCount('produk')->orderBy('urutan')->get();

        $valuasiStokTotal = (int) $daftarBahan->sum(
            fn (BahanBaku $b): float => (float) $b->stok_saat_ini * (int) $b->harga_beli_per_satuan
        );
        $menuTanpaResepCount = $daftarProdukBom->filter(fn (Produk $p): bool => $p->resep->isEmpty())->count();

        return view('admin.stok', compact(
            'tabAktif',
            'daftarBahan',
            'riwayatMutasi',
            'daftarSupplier',
            'daftarPo',
            'daftarProdukBom',
            'daftarKategori',
            'valuasiStokTotal',
            'menuTanpaResepCount'
        ));
    }

    public function catatStokMasuk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah' => ['required', 'numeric', 'min:0.1'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated): void {
            $bahan = BahanBaku::query()->lockForUpdate()->findOrFail($validated['bahan_baku_id']);
            $sebelum = (float) $bahan->stok_saat_ini;
            $tambah = (float) $validated['jumlah'];
            $sesudah = round($sebelum + $tambah, 2);

            $bahan->update(['stok_saat_ini' => $sesudah]);

            MutasiStok::query()->create([
                'bahan_baku_id' => $bahan->id,
                'jenis' => 'masuk_po',
                'jumlah' => $tambah,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'referensi_tipe' => 'stok_masuk_manual',
                'user_id' => auth()->id(),
                'keterangan' => $validated['keterangan'],
                'waktu' => now(),
            ]);

            AuditLog::catat('stok_masuk', 'bahan_baku', $bahan->id, ['stok' => $sebelum], ['stok' => $sesudah], $validated['keterangan']);
        });

        return back()->with('sukses', 'Stok masuk berhasil dicatat dan saldo inventaris telah diperbarui.');
    }

    public function prosesOpname(Request $request, OpnameService $opnameService): RedirectResponse
    {
        $validated = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'stok_fisik_aktual' => ['required', 'numeric', 'min:0'],
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $bahan = BahanBaku::query()->findOrFail($validated['bahan_baku_id']);
        $opnameService->sesuaikanStokFisik($bahan, (float) $validated['stok_fisik_aktual'], $validated['alasan']);

        return back()->with('sukses', "Stock Opname untuk {$bahan->nama} berhasil disimpan dan dicatat ke Audit Log.");
    }

    public function catatWaste(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'alasan' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated): void {
            $bahan = BahanBaku::query()->lockForUpdate()->findOrFail($validated['bahan_baku_id']);
            $sebelum = (float) $bahan->stok_saat_ini;
            $buang = (float) $validated['jumlah'];
            $sesudah = max(0, round($sebelum - $buang, 2));

            $bahan->update(['stok_saat_ini' => $sesudah]);

            MutasiStok::query()->create([
                'bahan_baku_id' => $bahan->id,
                'jenis' => 'keluar_rusak',
                'jumlah' => $buang,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'referensi_tipe' => 'waste_spoilage',
                'user_id' => auth()->id(),
                'keterangan' => 'Barang Terbuang (Waste): ' . $validated['alasan'],
                'waktu' => now(),
            ]);
        });

        return redirect()->route('admin.stok', ['tab' => 'waste'])->with('sukses', 'Pencatatan barang terbuang (waste/spoilage) berhasil disimpan.');
    }

    public function buatPurchaseOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:supplier,id'],
            'bahan_baku_id' => ['required', 'exists:bahan_baku,id'],
            'jumlah_pesan' => ['required', 'numeric', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $bahan = BahanBaku::query()->findOrFail($validated['bahan_baku_id']);
        $subtotal = (int) round((float) $validated['jumlah_pesan'] * (int) $bahan->harga_beli_per_satuan);

        $po = PurchaseOrder::query()->create([
            'nomor_po' => 'PO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'supplier_id' => $validated['supplier_id'],
            'dibuat_oleh' => auth()->id(),
            'status' => 'dipesan',
            'total_biaya' => $subtotal,
            'catatan' => $validated['catatan'],
        ]);

        ItemPo::query()->create([
            'purchase_order_id' => $po->id,
            'bahan_baku_id' => $bahan->id,
            'jumlah_pesan' => (float) $validated['jumlah_pesan'],
            'jumlah_diterima' => 0,
            'harga_satuan' => $bahan->harga_beli_per_satuan,
            'subtotal' => $subtotal,
        ]);

        return redirect()
            ->route('admin.stok', ['tab' => 'po'])
            ->with('sukses', "Purchase Order {$po->nomor_po} berhasil diterbitkan ke supplier.");
    }

    public function terimaPurchaseOrder(PurchaseOrder $po): RedirectResponse
    {
        if ($po->status === 'diterima') {
            return redirect()->route('admin.stok', ['tab' => 'po'])->with('sukses', "PO {$po->nomor_po} sudah diterima sebelumnya.");
        }

        DB::transaction(function () use ($po): void {
            $poLock = PurchaseOrder::with('items')->lockForUpdate()->findOrFail($po->id);
            $poLock->update([
                'status' => 'diterima',
                'diterima_pada' => now(),
            ]);

            foreach ($poLock->items as $itemPo) {
                $bahan = BahanBaku::query()->lockForUpdate()->find($itemPo->bahan_baku_id);
                if (!$bahan) {
                    continue;
                }

                $qtyTerima = (float) $itemPo->jumlah_pesan;
                $itemPo->update(['jumlah_diterima' => $qtyTerima]);

                $sebelum = (float) $bahan->stok_saat_ini;
                $sesudah = round($sebelum + $qtyTerima, 2);
                $bahan->update(['stok_saat_ini' => $sesudah]);

                MutasiStok::query()->create([
                    'bahan_baku_id' => $bahan->id,
                    'jenis' => 'masuk_po',
                    'jumlah' => $qtyTerima,
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $sesudah,
                    'referensi_tipe' => 'purchase_order',
                    'referensi_id' => $poLock->id,
                    'user_id' => auth()->id(),
                    'keterangan' => "Penerimaan PO {$poLock->nomor_po}",
                    'waktu' => now(),
                ]);
            }

            AuditLog::catat('terima_po', 'purchase_order', $poLock->id, ['status' => 'dipesan'], ['status' => 'diterima'], "Penerimaan stok PO {$poLock->nomor_po}");
        });

        return redirect()
            ->route('admin.stok', ['tab' => 'po'])
            ->with('sukses', "PO {$po->nomor_po} telah diterima dan stok bahan baku otomatis bertambah.");
    }

    public function pengiriman(): View
    {
        $daftarPengiriman = Pengiriman::with(['pesanan.items'])->orderByDesc('created_at')->paginate(15);
        $zonaPengiriman = ZonaPengiriman::query()->orderBy('jarak_min_km')->get();

        $ringkasanPengiriman = [
            'menunggu' => Pengiriman::query()->where('status', 'menunggu_kurir')->count(),
            'perjalanan' => Pengiriman::query()->where('status', 'dalam_perjalanan')->count(),
            'tiba' => Pengiriman::query()->where('status', 'tiba')->count(),
        ];

        $ongkirBatasKm = (float) Pengaturan::ambil('ongkir_batas_dasar_km', 3);
        $ongkirDasar = (int) Pengaturan::ambil('ongkir_dasar_3km', 10000);
        $ongkirPerKm = (int) Pengaturan::ambil('ongkir_per_km', 5000);

        return view('admin.pengiriman', compact(
            'daftarPengiriman',
            'zonaPengiriman',
            'ringkasanPengiriman',
            'ongkirBatasKm',
            'ongkirDasar',
            'ongkirPerKm'
        ));
    }

    public function simpanTarifOngkir(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ongkir_batas_dasar_km' => ['required', 'numeric', 'min:0', 'max:50'],
            'ongkir_dasar_3km' => ['required', 'integer', 'min:0'],
            'ongkir_per_km' => ['required', 'integer', 'min:0'],
        ]);

        Pengaturan::disetel('ongkir_batas_dasar_km', (string) $validated['ongkir_batas_dasar_km'], 'pengiriman');
        Pengaturan::disetel('ongkir_dasar_3km', (string) $validated['ongkir_dasar_3km'], 'pengiriman');
        Pengaturan::disetel('ongkir_per_km', (string) $validated['ongkir_per_km'], 'pengiriman');

        AuditLog::catat(
            aksi: 'ubah_tarif_ongkir_per_km',
            objekTipe: 'pengaturan',
            objekId: null,
            sesudah: $validated,
            alasan: "Tarif ongkir diperbarui: dasar {$validated['ongkir_batas_dasar_km']} km Rp " . number_format((int) $validated['ongkir_dasar_3km'], 0, ',', '.') . ", tambahan Rp " . number_format((int) $validated['ongkir_per_km'], 0, ',', '.') . "/km."
        );

        return back()->with('sukses', 'Tarif ongkir per kilometer berhasil diperbarui.');
    }

    public function perbaruiZona(Request $request, ZonaPengiriman $zona): RedirectResponse
    {
        $validated = $request->validate([
            'tarif_ongkir' => ['required', 'integer', 'min:0'],
            'estimasi_menit' => ['required', 'integer', 'min:1', 'max:300'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $zona->update([
            'tarif_ongkir' => (int) $validated['tarif_ongkir'],
            'estimasi_menit' => (int) $validated['estimasi_menit'],
            'aktif' => $request->boolean('aktif'),
        ]);

        return back()->with('sukses', "Zona {$zona->nama_zona} berhasil diperbarui.");
    }

    public function tandaiTiba(Pengiriman $pengiriman, UbahStatusPesanan $ubahStatus): RedirectResponse
    {
        $pengiriman->update([
            'status' => 'tiba',
            'tiba_pada' => now(),
        ]);

        if ($pengiriman->pesanan && $pengiriman->pesanan->status === StatusPesanan::Dikirim) {
            $ubahStatus->eksekusi(
                pesanan: $pengiriman->pesanan,
                statusBaru: StatusPesanan::Selesai,
                catatan: 'Paket delivery telah tiba di lokasi pelanggan.'
            );
        }

        return back()->with('sukses', 'Pengiriman ditandai telah tiba di lokasi pelanggan.');
    }

    public function reservasi(Request $request): View
    {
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

        return view('admin.reservasi', compact(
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
            alasan: "Status reservasi {$reservasi->kode_reservasi} ({$reservasi->nama_tamu}) diubah menjadi {$validated['status']}."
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

        return back()->with('sukses', "Status reservasi {$reservasi->kode_reservasi} berhasil diperbarui.");
    }

    public function tugaskanKurir(Request $request, Pengiriman $pengiriman, UbahStatusPesanan $ubahStatus): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kurir' => ['required', 'string', 'max:100'],
            'telepon_kurir' => ['required', 'string', 'max:30'],
            'nomor_resi' => ['nullable', 'string', 'max:60'],
        ]);

        $pengiriman->update([
            'nama_kurir' => $validated['nama_kurir'],
            'telepon_kurir' => $validated['telepon_kurir'],
            'nomor_resi' => !empty($validated['nomor_resi']) ? $validated['nomor_resi'] : ('KURIR-' . strtoupper(Str::random(6))),
            'status' => 'dalam_perjalanan',
            'dikirim_pada' => now(),
        ]);

        if ($pengiriman->pesanan && $pengiriman->pesanan->status === StatusPesanan::Diproses) {
            $ubahStatus->eksekusi(
                pesanan: $pengiriman->pesanan,
                statusBaru: StatusPesanan::Dikirim,
                catatan: "Pesanan dibawa oleh kurir {$validated['nama_kurir']} ({$validated['telepon_kurir']})."
            );
        }

        return back()->with('sukses', 'Kurir berhasil ditugaskan dan status pengiriman telah diperbarui.');
    }

    public function pengembalian(): RedirectResponse
    {
        return redirect()->route('admin.penjualan');
    }

    public function prosesRetur(Request $request, TiketRetur $retur): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,selesai'],
            'catatan_admin' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $retur->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'],
            'ditinjau_oleh' => auth()->id(),
            'ditinjau_pada' => now(),
        ]);

        AuditLog::catat('tinjau_rma_retur', 'tiket_retur', $retur->id, null, $validated, $validated['catatan_admin']);

        return back()->with('sukses', "Tiket RMA {$retur->nomor_rma} telah diperbarui menjadi " . strtoupper($validated['status']));
    }

    public function pembayaran(): RedirectResponse
    {
        return redirect()->route('admin.pengaturan', ['tab' => 'pembayaran']);
    }

    public function verifikasiPembayaranManual(Request $request, Pembayaran $pembayaran, UbahStatusPesanan $ubahStatus): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_verifikasi' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'catatan_verifikasi.required' => 'Catatan audit alasan verifikasi manual wajib diisi.',
            'catatan_verifikasi.min' => 'Catatan verifikasi manual minimal 10 karakter demi kepatuhan audit.',
        ]);

        $pembayaran->update([
            'status' => 'settlement',
            'diverifikasi_oleh' => auth()->id(),
            'catatan_verifikasi' => $validated['catatan_verifikasi'],
            'dibayar_pada' => now(),
        ]);

        if ($pembayaran->pesanan && $pembayaran->pesanan->status === StatusPesanan::MenungguPembayaran) {
            $ubahStatus->eksekusi(
                pesanan: $pembayaran->pesanan,
                statusBaru: StatusPesanan::Lunas,
                catatan: 'Verifikasi manual oleh ' . auth()->user()->nama . ': ' . $validated['catatan_verifikasi']
            );
        }

        AuditLog::catat(
            aksi: 'verifikasi_pembayaran_manual',
            objekTipe: 'pembayaran',
            objekId: $pembayaran->id,
            sebelum: ['status' => 'pending'],
            sesudah: ['status' => 'settlement'],
            alasan: $validated['catatan_verifikasi']
        );

        return back()->with('sukses', "Pembayaran untuk pesanan {$pembayaran->pesanan?->kode} telah diverifikasi secara manual dan dicatat di Audit Log.");
    }
}
