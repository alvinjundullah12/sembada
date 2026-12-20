<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BukuPoin;
use App\Models\CatatanKeuangan;
use App\Models\ItemPesanan;
use App\Models\Kampanye;
use App\Models\Member;
use App\Models\PenerimaKampanye;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\PiutangB2b;
use App\Models\TiketBantuan;
use App\Models\User;
use App\Models\Voucher;
use App\Services\Pesanan\UbahStatusPesanan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminManajemenController extends Controller
{
    public function keuangan(): View
    {
        $statusValid = [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Dikirim->value,
            StatusPesanan::Selesai->value,
        ];

        $pendapatanKotor = (int) Pesanan::query()->whereIn('status', $statusValid)->sum('total_akhir');
        $pemasukanManual = (int) CatatanKeuangan::query()->where('jenis', 'pemasukan')->sum('nominal');
        $totalPajak = (int) Pesanan::query()->whereIn('status', $statusValid)->sum('pajak');
        $totalDiskon = (int) Pesanan::query()->whereIn('status', $statusValid)->sum('diskon');

        $hppTerjual = (int) DB::table('item_pesanan')
            ->join('pesanan', 'pesanan.id', '=', 'item_pesanan.pesanan_id')
            ->join('produk', 'produk.id', '=', 'item_pesanan.produk_id')
            ->whereIn('pesanan.status', $statusValid)
            ->selectRaw('COALESCE(SUM(item_pesanan.qty * produk.hpp), 0) as total_hpp')
            ->value('total_hpp');

        $pengeluaranOperasional = (int) CatatanKeuangan::query()->where('jenis', 'pengeluaran')->sum('nominal');
        $totalPendapatanSemua = $pendapatanKotor + $pemasukanManual;
        $labaBersih = $totalPendapatanSemua - $totalPajak - $hppTerjual - $pengeluaranOperasional;
        $marginLabaPersen = $totalPendapatanSemua > 0
            ? round(($labaBersih / $totalPendapatanSemua) * 100, 1)
            : 0.0;

        $catatanKeuangan = CatatanKeuangan::with('pencatat')->orderByDesc('tanggal')->take(30)->get();
        $daftarPiutangB2b = PiutangB2b::query()->orderBy('jatuh_tempo')->get();

        // Tren 7 hari terakhir (WIB) untuk grafik arus kas
        $tren7Hari = [];
        for ($i = 6; $i >= 0; $i--) {
            $hariWib = now()->timezone('Asia/Jakarta')->subDays($i);
            $awalUtc = $hariWib->copy()->startOfDay()->timezone('UTC');
            $akhirUtc = $hariWib->copy()->endOfDay()->timezone('UTC');

            $masuk = (int) Pesanan::query()
                ->whereIn('status', $statusValid)
                ->whereBetween('dibuat_pada', [$awalUtc, $akhirUtc])
                ->sum('total_akhir')
                + (int) CatatanKeuangan::query()
                    ->where('jenis', 'pemasukan')
                    ->whereDate('tanggal', $hariWib->toDateString())
                    ->sum('nominal');

            $keluar = (int) CatatanKeuangan::query()
                ->where('jenis', 'pengeluaran')
                ->whereDate('tanggal', $hariWib->toDateString())
                ->sum('nominal');

            $tren7Hari[] = [
                'label' => $hariWib->translatedFormat('d M'),
                'masuk' => $masuk,
                'keluar' => $keluar,
            ];
        }

        $komposisiBiaya = CatatanKeuangan::query()
            ->where('jenis', 'pengeluaran')
            ->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        return view('admin.keuangan', compact(
            'pendapatanKotor',
            'pemasukanManual',
            'totalPendapatanSemua',
            'totalPajak',
            'totalDiskon',
            'hppTerjual',
            'pengeluaranOperasional',
            'labaBersih',
            'marginLabaPersen',
            'catatanKeuangan',
            'daftarPiutangB2b',
            'tren7Hari',
            'komposisiBiaya'
        ));
    }

    public function simpanCatatanKeuangan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string', 'max:80'],
            'nominal' => ['required', 'integer', 'min:1000'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        CatatanKeuangan::query()->create(array_merge($validated, [
            'dicatat_oleh' => auth()->id(),
        ]));

        return back()->with('sukses', 'Catatan kas keuangan berhasil ditambahkan.');
    }

    public function lunaskanPiutangB2b(PiutangB2b $piutang): RedirectResponse
    {
        $piutang->update(['status' => 'lunas']);

        CatatanKeuangan::query()->create([
            'jenis' => 'pemasukan',
            'kategori' => 'Pelunasan Invoice B2B',
            'nominal' => $piutang->nominal,
            'tanggal' => now()->toDateString(),
            'keterangan' => "Pelunasan {$piutang->nomor_invoice} — {$piutang->nama_mitra}",
            'dicatat_oleh' => auth()->id(),
        ]);

        AuditLog::catat('pelunasan_piutang_b2b', 'piutang_b2b', $piutang->id, ['status' => 'belum_lunas'], ['status' => 'lunas']);

        return back()->with('sukses', "Invoice {$piutang->nomor_invoice} ({$piutang->nama_mitra}) telah ditandai lunas & masuk ke kas.");
    }

    public function penjualan(): View
    {
        $statusValid = [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Dikirim->value,
            StatusPesanan::Selesai->value,
        ];

        $totalPenjualanBersih = (int) Pesanan::query()->whereIn('status', $statusValid)->sum('total_akhir');
        $totalPesananSah = Pesanan::query()->whereIn('status', $statusValid)->count();
        $rataRataKeranjang = $totalPesananSah > 0 ? (int) round($totalPenjualanBersih / $totalPesananSah) : 0;
        $totalItemTerjual = (int) ItemPesanan::query()
            ->join('pesanan', 'pesanan.id', '=', 'item_pesanan.pesanan_id')
            ->whereIn('pesanan.status', $statusValid)
            ->sum('item_pesanan.qty');

        $perLayanan = Pesanan::query()
            ->whereIn('status', $statusValid)
            ->selectRaw('jenis_layanan, COUNT(*) as jumlah_pesanan, SUM(total_akhir) as omzet')
            ->groupBy('jenis_layanan')
            ->get();

        $perMetodeBayar = Pesanan::query()
            ->whereIn('status', $statusValid)
            ->selectRaw('metode_bayar, COUNT(*) as jumlah_pesanan, SUM(total_akhir) as omzet')
            ->groupBy('metode_bayar')
            ->get();

        $produkTerlaris = ItemPesanan::query()
            ->join('pesanan', 'pesanan.id', '=', 'item_pesanan.pesanan_id')
            ->whereIn('pesanan.status', $statusValid)
            ->selectRaw('nama_produk_snapshot, sku_snapshot, SUM(qty) as total_qty, SUM(item_pesanan.subtotal) as total_omzet')
            ->groupBy('nama_produk_snapshot', 'sku_snapshot')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $daftarTransaksiPenjualan = Pesanan::with(['items', 'pembayaran'])
            ->orderByDesc('dibuat_pada')
            ->take(30)
            ->get();

        $daftarTransaksiVoid = Pesanan::with(['items', 'pembayaran', 'riwayatStatus.user'])
            ->where('status', StatusPesanan::Dibatalkan->value)
            ->orderByDesc('updated_at')
            ->take(20)
            ->get();

        return view('admin.penjualan', compact(
            'totalPenjualanBersih',
            'totalPesananSah',
            'rataRataKeranjang',
            'totalItemTerjual',
            'perLayanan',
            'perMetodeBayar',
            'produkTerlaris',
            'daftarTransaksiPenjualan',
            'daftarTransaksiVoid'
        ));
    }

    public function voidPesanan(Request $request, Pesanan $pesanan, UbahStatusPesanan $ubahStatus): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_void' => ['required', 'string', 'min:5', 'max:500'],
            'jenis_tindakan' => ['required', 'in:void,refund'],
        ]);

        $statusLama = $pesanan->status->value;

        $ubahStatus->eksekusi(
            pesanan: $pesanan,
            statusBaru: StatusPesanan::Dibatalkan,
            catatan: strtoupper($validated['jenis_tindakan']) . ': ' . $validated['alasan_void'],
            paksaTransisi: true
        );

        AuditLog::catat(
            aksi: 'void_refund_pesanan',
            objekTipe: 'pesanan',
            objekId: $pesanan->id,
            sebelum: ['status' => $statusLama],
            sesudah: ['status' => StatusPesanan::Dibatalkan->value, 'jenis' => $validated['jenis_tindakan']],
            alasan: $validated['alasan_void']
        );

        return back()->with('sukses', "Transaksi {$pesanan->kode} berhasil di-" . strtoupper($validated['jenis_tindakan']) . " dan dicatat di Audit Log.");
    }

    public function analitik(): View
    {
        $statusValid = [
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Dikirim->value,
            StatusPesanan::Selesai->value,
        ];

        $pesananList = Pesanan::query()
            ->whereIn('status', $statusValid)
            ->get(['dibuat_pada', 'total_akhir', 'user_id', 'jenis_layanan']);

        $jamSibukWib = array_fill(13, 11, 0);
        $omzetPerJamWib = array_fill(13, 11, 0);

        foreach ($pesananList as $p) {
            if ($p->dibuat_pada) {
                $jam = (int) $p->dibuat_pada->copy()->timezone('Asia/Jakarta')->format('G');
                if (isset($jamSibukWib[$jam])) {
                    $jamSibukWib[$jam]++;
                    $omzetPerJamWib[$jam] += (int) $p->total_akhir;
                }
            }
        }

        $sebaranTier = Member::query()
            ->selectRaw('tier, COUNT(*) as total')
            ->groupBy('tier')
            ->pluck('total', 'tier');

        $rataRataBelanja = (int) round((float) $pesananList->avg('total_akhir'));
        $perLayanan = $pesananList->groupBy(fn ($p) => $p->jenis_layanan?->label() ?? 'Dine-In')
            ->map(fn ($g) => ['count' => $g->count(), 'omzet' => (int) $g->sum('total_akhir')]);

        $produkTerlaris = ItemPesanan::query()
            ->join('pesanan', 'pesanan.id', '=', 'item_pesanan.pesanan_id')
            ->whereIn('pesanan.status', $statusValid)
            ->selectRaw('nama_produk_snapshot, sku_snapshot, SUM(qty) as total_qty, SUM(item_pesanan.subtotal) as total_omzet')
            ->groupBy('nama_produk_snapshot', 'sku_snapshot')
            ->orderByDesc('total_qty')
            ->take(6)
            ->get();

        $totalPelangganTransaksi = $pesananList->pluck('user_id')->filter()->unique()->count();
        $pelangganRepeat = $pesananList->whereNotNull('user_id')
            ->groupBy('user_id')
            ->filter(fn ($g) => $g->count() > 1)
            ->count();
        $persenRepeat = $totalPelangganTransaksi > 0
            ? round(($pelangganRepeat / $totalPelangganTransaksi) * 100, 1)
            : 0.0;

        return view('admin.analitik', compact(
            'jamSibukWib',
            'omzetPerJamWib',
            'sebaranTier',
            'rataRataBelanja',
            'perLayanan',
            'produkTerlaris',
            'persenRepeat',
            'totalPelangganTransaksi'
        ));
    }

    public function pelanggan(Request $request): View
    {
        $tabAktif = $request->query('tab', 'member');

        $daftarMember = User::with('member')
            ->where('peran', Peran::Pelanggan->value)
            ->orderByDesc('created_at')
            ->paginate(15);

        $semuaPelangganDropdown = User::query()
            ->where('peran', Peran::Pelanggan->value)
            ->orderBy('nama')
            ->get(['id', 'nama', 'email']);

        $ringkasanMember = [
            'total' => Member::query()->count(),
            'gold' => Member::query()->where('tier', 'gold')->count(),
            'silver' => Member::query()->where('tier', 'silver')->count(),
            'bronze' => Member::query()->where('tier', 'bronze')->count(),
        ];

        $daftarKampanye = Kampanye::with('voucher')->orderByDesc('created_at')->get();
        $daftarVoucher = Voucher::query()->orderByDesc('created_at')->get();
        $totalPoinSirkulasi = (int) Member::query()->sum('poin_aktif');
        $totalKlaimVoucher = (int) Voucher::query()->sum('kuota_terpakai');

        return view('admin.pelanggan', compact(
            'tabAktif',
            'daftarMember',
            'semuaPelangganDropdown',
            'ringkasanMember',
            'daftarKampanye',
            'daftarVoucher',
            'totalPoinSirkulasi',
            'totalKlaimVoucher'
        ));
    }

    public function gabungAkunDuplikat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_utama_id' => ['required', 'exists:users,id', 'different:user_duplikat_id'],
            'user_duplikat_id' => ['required', 'exists:users,id'],
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        DB::transaction(function () use ($validated): void {
            $utama = User::with('member')->lockForUpdate()->findOrFail($validated['user_utama_id']);
            $duplikat = User::with('member')->lockForUpdate()->findOrFail($validated['user_duplikat_id']);

            Pesanan::query()->where('user_id', $duplikat->id)->update(['user_id' => $utama->id]);

            if ($utama->member && $duplikat->member) {
                $poinTambahan = (int) $duplikat->member->poin_aktif;
                $utama->member->update([
                    'poin_aktif' => (int) $utama->member->poin_aktif + $poinTambahan,
                    'poin_12_bulan' => (int) $utama->member->poin_12_bulan + (int) $duplikat->member->poin_12_bulan,
                    'total_belanja_rupiah' => (int) $utama->member->total_belanja_rupiah + (int) $duplikat->member->total_belanja_rupiah,
                    'frekuensi_transaksi' => (int) $utama->member->frekuensi_transaksi + (int) $duplikat->member->frekuensi_transaksi,
                ]);

                BukuPoin::query()->where('member_id', $duplikat->member->id)->update(['member_id' => $utama->member->id]);
            }

            $duplikat->update(['aktif' => false]);
            $duplikat->delete();

            AuditLog::catat(
                aksi: 'merge_akun_pelanggan_duplikat',
                objekTipe: 'users',
                objekId: $utama->id,
                sebelum: ['duplikat_id' => $duplikat->id, 'duplikat_email' => $duplikat->email],
                sesudah: ['utama_id' => $utama->id, 'utama_email' => $utama->email],
                alasan: $validated['alasan']
            );
        });

        return back()->with('sukses', 'Akun pelanggan duplikat berhasil digabungkan (riwayat pesanan & poin telah disatukan).');
    }

    public function perbaruiMember(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'tier' => ['required', 'in:bronze,silver,gold'],
            'poin_penyesuaian' => ['nullable', 'integer'],
            'alasan' => ['nullable', 'string', 'max:255'],
        ]);

        $member = $user->member ?? Member::buatUntukUser($user);
        $sebelum = [
            'tier' => $member->tier->value,
            'poin_aktif' => $member->poin_aktif,
        ];

        $member->tier = TierMember::from($validated['tier']);
        if (isset($validated['poin_penyesuaian']) && (int) $validated['poin_penyesuaian'] !== 0) {
            $member->poin_aktif = max(0, $member->poin_aktif + (int) $validated['poin_penyesuaian']);
        }
        $member->save();

        AuditLog::catat(
            'kelola_data_member',
            'members',
            $member->id,
            $sebelum,
            ['tier' => $member->tier->value, 'poin_aktif' => $member->poin_aktif],
            $validated['alasan'] ?? 'Penyesuaian status keanggotaan oleh Administrator'
        );

        return back()->with('sukses', "Data member {$user->nama} ({$member->kode_member}) berhasil diperbarui.");
    }

    public function crm(): RedirectResponse
    {
        return redirect()->route('admin.pelanggan', ['tab' => 'crm']);
    }

    public function buatKampanye(Request $request): RedirectResponse
    {
        if (!auth()->user()?->adalahAdmin()) {
            abort(403, 'Akses ditolak. Hanya Administrator yang memiliki wewenang membuat kampanye promosi.');
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'segmen_tier' => ['required', 'in:semua,bronze,silver,gold'],
            'saluran' => ['required', 'in:email_dan_in_app,in_app_saja'],
            'isi_pesan' => ['required', 'string', 'max:1000'],
            'voucher_id' => ['nullable', 'exists:voucher,id'],
        ]);

        $kueriMember = User::query()->where('peran', Peran::Pelanggan->value);
        if ($validated['segmen_tier'] !== 'semua') {
            $kueriMember->whereHas('member', fn ($q) => $q->where('tier', $validated['segmen_tier']));
        }
        $targetUsers = $kueriMember->get();

        $kampanye = Kampanye::query()->create([
            'judul' => $validated['judul'],
            'segmen_tier' => $validated['segmen_tier'],
            'saluran' => $validated['saluran'],
            'isi_pesan' => $validated['isi_pesan'],
            'voucher_id' => $validated['voucher_id'] ?? null,
            'status' => 'terkirim',
            'total_penerima' => $targetUsers->count(),
            'dikirim_pada' => now(),
        ]);

        foreach ($targetUsers as $u) {
            PenerimaKampanye::query()->create([
                'kampanye_id' => $kampanye->id,
                'user_id' => $u->id,
                'status_kirim' => 'terkirim',
            ]);
        }

        return redirect()->route('admin.pelanggan', ['tab' => 'crm'])->with('sukses', "Kampanye '{$kampanye->judul}' berhasil dikirimkan ke {$targetUsers->count()} member.");
    }

    public function simpanVoucherBaru(Request $request): RedirectResponse
    {
        if (!auth()->user()?->adalahAdmin()) {
            abort(403, 'Akses ditolak. Hanya Administrator yang memiliki wewenang menerbitkan voucher promo baru.');
        }

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:40', 'unique:voucher,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'tipe_potongan' => ['required', 'in:persen,nominal'],
            'nilai_potongan' => $request->input('tipe_potongan') === 'persen'
                ? ['required', 'integer', 'min:1', 'max:100']
                : ['required', 'integer', 'min:1'],
            'maks_potongan' => ['nullable', 'integer', 'min:0'],
            'min_belanja' => ['required', 'integer', 'min:0'],
            'kuota_total' => ['required', 'integer', 'min:1'],
            'harga_tukar_poin' => ['required', 'integer', 'min:0'],
            'berlaku_mulai' => ['nullable', 'date'],
            'berlaku_sampai' => ['required', 'date', 'after:now'],
        ], [
            'nilai_potongan.min' => 'Nilai potongan minimal 1.',
            'nilai_potongan.max' => 'Nilai potongan persen maksimal 100%.',
            'berlaku_sampai.required' => 'Batas waktu berlaku voucher wajib diisi.',
            'berlaku_sampai.after' => 'Batas waktu berakhir harus lebih besar dari waktu saat ini.',
        ]);

        $berlakuMulai = !empty($validated['berlaku_mulai'])
            ? Carbon::parse($validated['berlaku_mulai'])
            : now();
        $berlakuSampai = Carbon::parse($validated['berlaku_sampai']);

        if ($berlakuSampai->lte($berlakuMulai)) {
            return back()
                ->withErrors(['berlaku_sampai' => 'Batas waktu berakhir harus setelah tanggal mulai berlaku.'])
                ->withInput();
        }

        Voucher::query()->create(array_merge($validated, [
            'kode' => strtoupper(trim($validated['kode'])),
            'deskripsi' => $validated['deskripsi'] ?? ('Promo spesial ' . $validated['nama']),
            'berlaku_mulai' => $berlakuMulai,
            'berlaku_sampai' => $berlakuSampai,
            'aktif' => true,
        ]));

        return redirect()->route('admin.pelanggan', ['tab' => 'crm'])->with('sukses', 'Voucher promo baru berhasil diterbitkan oleh Administrator.');
    }

    public function hapusVoucher(Voucher $voucher): RedirectResponse
    {
        if (!auth()->user()?->adalahAdmin()) {
            abort(403, 'Akses ditolak. Hanya Administrator yang memiliki wewenang menghapus voucher.');
        }

        $kode = $voucher->kode;
        $voucherId = $voucher->id;

        DB::transaction(function () use ($voucher): void {
            DB::table('voucher_member')->where('voucher_id', $voucher->id)->delete();
            DB::table('keranjang')->where('voucher_id', $voucher->id)->update(['voucher_id' => null]);
            DB::table('kampanye')->where('voucher_id', $voucher->id)->update(['voucher_id' => null]);
            DB::table('pesanan')->where('voucher_id', $voucher->id)->update(['voucher_id' => null]);
            $voucher->delete();
        });

        AuditLog::catat(
            aksi: 'hapus_voucher',
            objekTipe: 'voucher',
            objekId: $voucherId,
            alasan: "Voucher {$kode} dihapus oleh Administrator."
        );

        return back()->with('sukses', "Voucher {$kode} berhasil dihapus.");
    }

    public function pengaturan(Request $request): View
    {
        $tabAktif = $request->query('tab', 'tim');

        $pengaturan = Pengaturan::query()->pluck('nilai', 'kunci');
        $daftarPengguna = User::query()->orderBy('peran')->orderBy('nama')->get();
        $auditLogs = AuditLog::with('user')->orderByDesc('waktu')->take(30)->get();
        $daftarTiket = TiketBantuan::with('user')->orderByDesc('created_at')->get();

        return view('admin.pengaturan', compact(
            'tabAktif',
            'pengaturan',
            'daftarPengguna',
            'auditLogs',
            'daftarTiket'
        ));
    }

    public function simpanPengaturan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_toko' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:190'],
            'alamat_toko' => ['required', 'string', 'max:300'],
            'telepon_toko' => ['required', 'string', 'max:40'],
            'email_toko' => ['nullable', 'email', 'max:80'],
            'jam_buka' => ['required', 'string', 'max:10'],
            'jam_tutup' => ['required', 'string', 'max:10'],
            'pajak_persen' => ['required', 'integer', 'min:0', 'max:25'],
            'biaya_layanan' => ['required', 'integer', 'min:0', 'max:25000'],
            'radius_maks_km' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $sebelum = Pengaturan::query()->pluck('nilai', 'kunci')->toArray();

        foreach ($validated as $kunci => $nilai) {
            Pengaturan::disetel($kunci, (string) $nilai, 'operasional');
        }

        AuditLog::catat('ubah_pengaturan_situs', 'pengaturan', 'global', $sebelum, $validated, 'Pembaruan profil outlet & parameter toko oleh Admin');

        return redirect()->route('admin.pengaturan', ['tab' => 'outlet'])->with('sukses', 'Pengaturan profil gerai & parameter toko berhasil diperbarui secara dinamis.');
    }

    public function simpanPengaturanPembayaran(Request $request): RedirectResponse
    {
        $sebelum = Pengaturan::query()->pluck('nilai', 'kunci')->toArray();

        Pengaturan::disetel('metode_tunai_aktif', $request->has('metode_tunai_aktif') ? '1' : '0', 'pembayaran');
        Pengaturan::disetel('metode_qris_aktif', $request->has('metode_qris_aktif') ? '1' : '0', 'pembayaran');
        Pengaturan::disetel('metode_transfer_bca_aktif', $request->has('metode_transfer_bca_aktif') ? '1' : '0', 'pembayaran');
        Pengaturan::disetel('metode_transfer_mandiri_aktif', $request->has('metode_transfer_mandiri_aktif') ? '1' : '0', 'pembayaran');

        Pengaturan::disetel('qris_nmid', (string) $request->input('qris_nmid', 'ID1020030040050'), 'pembayaran');
        Pengaturan::disetel('rekening_bca_nomor', (string) $request->input('rekening_bca_nomor', '8830-128-999'), 'pembayaran');
        Pengaturan::disetel('rekening_bca_nama', (string) $request->input('rekening_bca_nama', 'PT Sembada Kopi Sejahtera'), 'pembayaran');
        Pengaturan::disetel('rekening_mandiri_nomor', (string) $request->input('rekening_mandiri_nomor', '137-00-9821-331'), 'pembayaran');
        Pengaturan::disetel('rekening_mandiri_nama', (string) $request->input('rekening_mandiri_nama', 'PT Sembada Kopi Sejahtera'), 'pembayaran');

        AuditLog::catat('ubah_pengaturan_pembayaran', 'pengaturan', 'pembayaran', $sebelum, $request->except('_token', '_method'), 'Pembaruan konfigurasi metode pembayaran kasir & toko');

        return redirect()->route('admin.pengaturan', ['tab' => 'pembayaran'])->with('sukses', 'Pengaturan metode pembayaran (Tunai, QRIS, Bank) berhasil diperbarui.');
    }

    public function ubahPeranPengguna(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'peran' => ['required', 'in:pelanggan,kasir,admin'],
        ]);

        $peranLama = $user->peran->value;
        $user->update(['peran' => Peran::from($validated['peran'])]);

        AuditLog::catat('ubah_peran_user', 'users', $user->id, ['peran' => $peranLama], ['peran' => $validated['peran']]);

        return redirect()->route('admin.pengaturan', ['tab' => 'tim'])->with('sukses', "Peran pengguna {$user->nama} berhasil diperbarui menjadi {$user->peran->label()}.");
    }

    public function bantuan(): RedirectResponse
    {
        return redirect()->route('admin.pengaturan', ['tab' => 'outlet']);
    }

    public function balasTiketBantuan(Request $request, TiketBantuan $tiket): RedirectResponse
    {
        $validated = $request->validate([
            'balasan_admin' => ['required', 'string', 'max:1500'],
        ]);

        $tiket->update([
            'balasan_admin' => $validated['balasan_admin'],
            'status' => 'selesai',
        ]);

        return redirect()->route('admin.pengaturan', ['tab' => 'outlet'])->with('sukses', "Balasan untuk tiket {$tiket->nomor_tiket} telah disimpan.");
    }
}
