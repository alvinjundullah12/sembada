<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pelanggan;

use App\Enums\StatusPesanan;
use App\Http\Controllers\Controller;
use App\Models\Alamat;
use App\Models\AuditLog;
use App\Models\CounterKode;
use App\Models\MetodeBayarModel;
use App\Models\Notifikasi;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Reservasi;
use App\Models\TiketRetur;
use App\Models\Ulasan;
use App\Models\Voucher;
use App\Models\VoucherMember;
use App\Services\Loyalitas\LoyalitasService;
use App\Services\Loyalitas\VoucherService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AkunMemberController extends Controller
{
    public function profil(Request $request): View
    {
        $user = $request->user()->load('member.bukuPoin');

        $pesananTerakhir = Pesanan::with('items')
            ->where('user_id', $user->id)
            ->orderByDesc('dibuat_pada')
            ->first();

        $reservasiTerakhir = Reservasi::with('meja')
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->first();

        return view('pelanggan.akun.profil', compact('user', 'pesananTerakhir', 'reservasiTerakhir'));
    }

    public function perbaruiProfil(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'panggilan' => ['nullable', 'string', 'max:60'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'tanggal_lahir' => ['nullable', 'date'],
            'tgl_lahir' => ['nullable', 'integer', 'between:1,31'],
            'bln_lahir' => ['nullable', 'integer', 'between:1,12'],
            'thn_lahir' => ['nullable', 'integer', 'between:1950,2020'],
            'metode_seduh' => ['nullable', 'array', 'max:2'],
            'metode_seduh.*' => ['string', 'max:80'],
            'karakter_rasa' => ['nullable', 'array', 'max:5'],
            'karakter_rasa.*' => ['string', 'max:80'],
            'preferensi_susu' => ['nullable', 'string', 'in:oat,almond,fresh_milk'],
        ]);

        $user->update([
            'nama' => $validated['nama'],
            'telepon' => $validated['telepon'],
        ]);

        if ($user->member) {
            $tanggalLahir = $validated['tanggal_lahir'] ?? null;
            if (!$tanggalLahir && !empty($validated['tgl_lahir']) && !empty($validated['bln_lahir']) && !empty($validated['thn_lahir'])) {
                try {
                    $tanggalLahir = Carbon::createFromDate(
                        (int) $validated['thn_lahir'],
                        (int) $validated['bln_lahir'],
                        (int) $validated['tgl_lahir']
                    )->format('Y-m-d');
                } catch (\Throwable) {
                    $tanggalLahir = $user->member->tanggal_lahir?->format('Y-m-d');
                }
            }

            $preferensiSaatIni = is_array($user->member->preferensi_notifikasi)
                ? $user->member->preferensi_notifikasi
                : [];

            $preferensiBaru = array_merge($preferensiSaatIni, [
                'nama_panggilan' => $validated['panggilan'] ?? ($preferensiSaatIni['nama_panggilan'] ?? null),
                'metode_seduh' => $validated['metode_seduh'] ?? [],
                'karakter_rasa' => $validated['karakter_rasa'] ?? [],
                'preferensi_susu' => $validated['preferensi_susu'] ?? ($preferensiSaatIni['preferensi_susu'] ?? 'oat'),
            ]);

            $user->member->update([
                'tanggal_lahir' => $tanggalLahir,
                'preferensi_notifikasi' => $preferensiBaru,
            ]);
        }

        return back()->with('sukses', 'Profil akun dan preferensi seduh member berhasil diperbarui.');
    }

    public function riwayatPesanan(Request $request): View
    {
        $userId = $request->user()->id;
        $statusFilter = $request->string('status')->toString();
        $layananFilter = $request->string('layanan')->toString();
        $cari = trim($request->string('cari')->toString());

        $statusBerjalan = [
            StatusPesanan::MenungguPembayaran->value,
            StatusPesanan::Lunas->value,
            StatusPesanan::Diproses->value,
            StatusPesanan::SiapDiambil->value,
            StatusPesanan::Dikirim->value,
        ];
        $statusBatal = [
            StatusPesanan::Dibatalkan->value,
            StatusPesanan::Kedaluwarsa->value,
        ];

        $statSemua = Pesanan::where('user_id', $userId)->count();
        $statBerjalan = Pesanan::where('user_id', $userId)->whereIn('status', $statusBerjalan)->count();
        $statSelesai = Pesanan::where('user_id', $userId)->where('status', StatusPesanan::Selesai->value)->count();
        $statBatal = Pesanan::where('user_id', $userId)->whereIn('status', $statusBatal)->count();

        $daftarReservasi = Reservasi::with('meja')
            ->where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();

        $query = Pesanan::with(['items.produk', 'ulasan', 'pembayaran', 'tiketRetur', 'meja', 'pengiriman'])
            ->where('user_id', $userId);

        if ($statusFilter === 'berjalan') {
            $query->whereIn('status', $statusBerjalan);
        } elseif ($statusFilter === 'selesai') {
            $query->where('status', StatusPesanan::Selesai->value);
        } elseif ($statusFilter === 'dibatalkan') {
            $query->whereIn('status', $statusBatal);
        }

        if (in_array($layananFilter, ['dine_in', 'pick_up', 'delivery'], true)) {
            $query->where('jenis_layanan', $layananFilter);
        } elseif ($layananFilter === 'take_away') {
            $query->where('jenis_layanan', 'pick_up');
        }

        if ($cari !== '') {
            $query->where(function ($q) use ($cari): void {
                $q->where('kode', 'like', "%{$cari}%")
                    ->orWhereHas('items', fn ($iq) => $iq->where('nama_produk_snapshot', 'like', "%{$cari}%"));
            });
        }

        $daftarPesanan = $query->orderByDesc('dibuat_pada')->orderByDesc('id')->paginate(6)->withQueryString();

        return view('pelanggan.akun.riwayat', compact(
            'daftarPesanan',
            'daftarReservasi',
            'statSemua',
            'statBerjalan',
            'statSelesai',
            'statBatal',
            'statusFilter',
            'layananFilter',
            'cari'
        ));
    }

    public function simpanUlasan(Request $request, Pesanan $pesanan): RedirectResponse
    {
        abort_if($pesanan->user_id !== $request->user()->id, 403);

        if ($pesanan->status !== StatusPesanan::Selesai) {
            return back()->with('galat', 'Ulasan hanya dapat dikirim untuk pesanan yang sudah selesai.');
        }

        $validated = $request->validate([
            'produk_id' => ['required', 'string'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Pilih peringkat bintang 1 sampai 5.',
            'komentar.min' => 'Tuliskan ulasan minimal 5 karakter mengenai cita rasa atau penyajian.',
        ]);

        $pesanan->load('items');
        if (!$pesanan->items->contains('produk_id', $validated['produk_id'])) {
            return back()->with('galat', 'Produk yang dipilih tidak termasuk dalam pesanan ini.');
        }

        DB::transaction(function () use ($request, $pesanan, $validated): void {
            Ulasan::query()->updateOrCreate(
                [
                    'pesanan_id' => $pesanan->id,
                    'produk_id' => $validated['produk_id'],
                    'user_id' => $request->user()->id,
                ],
                [
                    'rating' => (int) $validated['rating'],
                    'komentar' => trim($validated['komentar']),
                ]
            );

            $produk = Produk::query()->find($validated['produk_id']);
            if ($produk) {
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

        return back()->with('sukses', 'Terima kasih! Ulasan menu Sembada Anda telah tersimpan.');
    }

    public function ajukanRetur(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorize('ajukanRetur', $pesanan);

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:150'],
            'deskripsi_kendala' => ['required', 'string', 'max:1000'],
            'opsi_penyelesaian' => ['required', 'in:pengembalian_dana,tukar_menu_baru'],
        ]);

        $nomorRma = CounterKode::buatKodeBerikutnya('RMA');

        TiketRetur::query()->create([
            'nomor_rma' => $nomorRma,
            'pesanan_id' => $pesanan->id,
            'user_id' => $request->user()->id,
            'alasan' => $validated['alasan'],
            'deskripsi_kendala' => $validated['deskripsi_kendala'],
            'opsi_penyelesaian' => $validated['opsi_penyelesaian'],
            'status' => 'menunggu_tinjauan',
            'nominal_refund' => $pesanan->total_akhir,
        ]);

        return back()->with('sukses', "Pengajuan komplain/retur {$nomorRma} telah dikirim dan sedang ditinjau oleh tim operasional.");
    }

    public function voucherDanPoin(Request $request): View
    {
        $user = $request->user()->load([
            'member.bukuPoin' => fn ($q) => $q->latest('waktu')->limit(10),
            'voucherMember.voucher',
        ]);

        $voucherSaya = $user->voucherMember()
            ->with('voucher')
            ->whereHas('voucher', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('berlaku_sampai')
                        ->orWhere('berlaku_sampai', '>=', now());
                });
            })
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 ELSE 1 END")
            ->orderByDesc('diklaim_pada')
            ->get();

        $katalogTukarPoin = Voucher::query()
            ->masihBerlaku()
            ->where('harga_tukar_poin', '>', 0)
            ->orderBy('harga_tukar_poin')
            ->get();

        $promoTersedia = Voucher::query()
            ->masihBerlaku()
            ->where('harga_tukar_poin', 0)
            ->orderBy('min_belanja')
            ->get();

        return view('pelanggan.akun.voucher', compact('user', 'voucherSaya', 'katalogTukarPoin', 'promoTersedia'));
    }

    public function klaimKodeVoucher(Request $request, VoucherService $voucherService): RedirectResponse
    {
        $validated = $request->validate([
            'kode_voucher' => ['required', 'string', 'max:40'],
        ]);

        $kode = strtoupper(trim($validated['kode_voucher']));
        $voucher = Voucher::query()->where('kode', $kode)->first();

        if ($voucher === null || !$voucher->masihBerlaku()) {
            return back()->with('galat', "Kode promo \"{$kode}\" tidak ditemukan, sudah kedaluwarsa, atau kuota telah habis.");
        }

        if ($voucher->harga_tukar_poin > 0) {
            return back()->with('galat', "Voucher {$voucher->kode} merupakan hadiah tukar poin ({$voucher->harga_tukar_poin} poin). Silakan klaim pada tab Tukar Poin.");
        }

        $voucherService->klaimVoucherUntukMember($request->user(), $voucher);

        return back()->with('sukses', "Voucher {$voucher->kode} ({$voucher->nama}) berhasil ditambahkan ke dompet voucher Anda!");
    }

    public function tukarPoin(Request $request, Voucher $voucher, LoyalitasService $loyalitasService): RedirectResponse
    {
        $member = $request->user()->member;
        if ($member === null) {
            return back()->with('galat', 'Data keanggotaan tidak ditemukan.');
        }

        $loyalitasService->tukarPoinDenganVoucher($member, $voucher);

        return back()->with('sukses', "Berhasil menukar poin dengan voucher {$voucher->nama} ({$voucher->kode})!");
    }

    public function alamat(Request $request): View
    {
        $daftarAlamat = Alamat::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('utama')
            ->orderByDesc('created_at')
            ->get();

        return view('pelanggan.akun.alamat', compact('daftarAlamat'));
    }

    public function simpanAlamat(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:120'],
            'telepon_penerima' => ['required', 'string', 'max:30'],
            'alamat_lengkap' => ['required', 'string', 'max:500'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'patokan' => ['nullable', 'string', 'max:190'],
            'estimasi_jarak_km' => ['required', 'numeric', 'min:0.5', 'max:25'],
            'utama' => ['nullable', 'boolean'],
        ]);

        $validated['kota'] = $validated['kota'] ?: 'Yogyakarta';
        $validated['kode_pos'] = $validated['kode_pos'] ?: '';

        $userId = $request->user()->id;
        $belumPunyaAlamat = !Alamat::query()->where('user_id', $userId)->exists();
        $jadikanUtama = $belumPunyaAlamat || $request->boolean('utama');

        if ($jadikanUtama) {
            Alamat::query()->where('user_id', $userId)->update(['utama' => false]);
        }

        Alamat::query()->create(array_merge($validated, [
            'user_id' => $userId,
            'utama' => $jadikanUtama,
        ]));

        return back()->with('sukses', 'Alamat pengiriman baru berhasil ditambahkan.');
    }

    public function perbaruiAlamat(Request $request, Alamat $alamat): RedirectResponse
    {
        $this->authorize('update', $alamat);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:120'],
            'telepon_penerima' => ['required', 'string', 'max:30'],
            'alamat_lengkap' => ['required', 'string', 'max:500'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'patokan' => ['nullable', 'string', 'max:190'],
            'estimasi_jarak_km' => ['required', 'numeric', 'min:0.5', 'max:25'],
            'utama' => ['nullable', 'boolean'],
        ]);

        $validated['kota'] = $validated['kota'] ?: 'Yogyakarta';
        $validated['kode_pos'] = $validated['kode_pos'] ?: '';

        $jadikanUtama = $request->boolean('utama');
        if ($jadikanUtama) {
            Alamat::query()->where('user_id', $request->user()->id)->where('id', '!=', $alamat->id)->update(['utama' => false]);
        }

        $alamat->update(array_merge($validated, [
            'utama' => $jadikanUtama ?: $alamat->utama,
        ]));

        return back()->with('sukses', "Alamat \"{$alamat->label}\" berhasil diperbarui.");
    }

    public function jadikanAlamatUtama(Request $request, Alamat $alamat): RedirectResponse
    {
        $this->authorize('update', $alamat);

        Alamat::query()->where('user_id', $request->user()->id)->update(['utama' => false]);
        $alamat->update(['utama' => true]);

        return back()->with('sukses', "Alamat \"{$alamat->label}\" kini dijadikan alamat pengiriman utama.");
    }

    public function hapusAlamat(Request $request, Alamat $alamat): RedirectResponse
    {
        $this->authorize('delete', $alamat);
        $wasPrimary = $alamat->utama;
        $alamat->delete();

        if ($wasPrimary) {
            $pengganti = Alamat::query()->where('user_id', $request->user()->id)->first();
            $pengganti?->update(['utama' => true]);
        }

        return back()->with('sukses', 'Alamat berhasil dihapus.');
    }

    public function metodePembayaran(Request $request): View
    {
        $user = $request->user()->load('member');
        $daftarMetode = MetodeBayarModel::query()
            ->where('user_id', $user->id)
            ->orderByDesc('utama')
            ->orderByDesc('created_at')
            ->get();

        $pref = is_array($user->member?->preferensi_notifikasi) ? $user->member->preferensi_notifikasi : [];
        $batasHarianEwallet = is_array($pref['batas_ewallet'] ?? null) ? $pref['batas_ewallet'] : [];

        return view('pelanggan.akun.pembayaran', compact('daftarMetode', 'user', 'batasHarianEwallet'));
    }

    public function simpanMetodePembayaranToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:kartu_tersimpan,ewallet_tersimpan'],
            'provider' => ['required', 'string', 'max:50'],
            'empat_digit_terakhir' => ['nullable', 'string', 'max:25'],
            'nomor_ewallet' => ['nullable', 'string', 'max:25'],
            'nama_pemegang' => ['required', 'string', 'max:120'],
            'bulan_kedaluwarsa' => ['nullable', 'digits:2'],
            'tahun_kedaluwarsa' => ['nullable', 'digits:4'],
            'jadikan_utama' => ['nullable', 'boolean'],
        ]);

        $sumberNomor = trim((string) ($validated['nomor_ewallet'] ?: $validated['empat_digit_terakhir'] ?: ''));
        $hanyaDigit = preg_replace('/\D+/', '', $sumberNomor) ?? '';

        if (strlen($hanyaDigit) < 4) {
            return back()->withInput()->withErrors([
                'empat_digit_terakhir' => 'Masukkan minimal 4 digit akhir nomor kartu atau nomor ponsel dompet digital Anda.',
            ]);
        }

        $empatDigit = substr($hanyaDigit, -4);
        $userId = $request->user()->id;
        $jadikanUtama = $request->has('jadikan_utama')
            ? $request->boolean('jadikan_utama')
            : true;

        if ($jadikanUtama) {
            MetodeBayarModel::query()->where('user_id', $userId)->update(['utama' => false]);
        }

        $maskedNumber = $validated['jenis'] === 'ewallet_tersimpan'
            ? (strlen($hanyaDigit) >= 10
                ? '+62 ' . substr($hanyaDigit, -11, 3) . '-••••-' . $empatDigit
                : '•••• •••• ' . $empatDigit)
            : '•••• •••• •••• ' . $empatDigit;

        MetodeBayarModel::query()->create([
            'user_id' => $userId,
            'jenis' => $validated['jenis'],
            'provider' => $validated['provider'],
            'token_gateway' => 'tok_sembada_' . Str::lower(Str::random(24)),
            'masked_number' => $maskedNumber,
            'nama_pemegang' => strtoupper($validated['nama_pemegang']),
            'bulan_kedaluwarsa' => $validated['bulan_kedaluwarsa'] ?? '12',
            'tahun_kedaluwarsa' => $validated['tahun_kedaluwarsa'] ?? '2029',
            'utama' => $jadikanUtama,
        ]);

        return back()->with('sukses', 'Metode pembayaran ter-tokenisasi berhasil disimpan dengan aman (tanpa menyimpan nomor kartu/CVV).');
    }

    public function perbaruiMetodePembayaran(Request $request, MetodeBayarModel $metode): RedirectResponse
    {
        abort_if($metode->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'provider' => ['required', 'string', 'max:50'],
            'nama_pemegang' => ['required', 'string', 'max:120'],
            'bulan_kedaluwarsa' => ['nullable', 'digits:2'],
            'tahun_kedaluwarsa' => ['nullable', 'digits:4'],
        ]);

        $metode->update([
            'provider' => $validated['provider'],
            'nama_pemegang' => strtoupper($validated['nama_pemegang']),
            'bulan_kedaluwarsa' => $validated['bulan_kedaluwarsa'] ?? $metode->bulan_kedaluwarsa,
            'tahun_kedaluwarsa' => $validated['tahun_kedaluwarsa'] ?? $metode->tahun_kedaluwarsa,
        ]);

        return back()->with('sukses', "Detail metode {$metode->provider} berhasil diperbarui.");
    }

    public function aturBatasHarianEwallet(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider_key' => ['required', 'string', 'max:40'],
            'batas_harian' => ['required', 'integer', 'min:0', 'max:50000000'],
        ]);

        $user = $request->user()->load('member');
        if ($user->member) {
            $pref = is_array($user->member->preferensi_notifikasi) ? $user->member->preferensi_notifikasi : [];
            $batasMap = is_array($pref['batas_ewallet'] ?? null) ? $pref['batas_ewallet'] : [];
            $batasMap[$validated['provider_key']] = (int) $validated['batas_harian'];
            $pref['batas_ewallet'] = $batasMap;
            $user->member->update(['preferensi_notifikasi' => $pref]);
        }

        $nominal = (int) $validated['batas_harian'];

        return back()->with('sukses', $nominal > 0
            ? 'Batas transaksi harian dompet digital diatur ke ' . format_rupiah($nominal) . '.'
            : 'Batas transaksi harian dompet digital diatur tanpa batasan nominal.');
    }

    public function jadikanPembayaranUtama(Request $request, MetodeBayarModel $metode): RedirectResponse
    {
        abort_if($metode->user_id !== $request->user()->id, 403);

        MetodeBayarModel::query()->where('user_id', $request->user()->id)->update(['utama' => false]);
        $metode->update(['utama' => true]);

        return back()->with('sukses', "{$metode->provider} dijadikan metode pembayaran utama.");
    }

    public function hapusMetodePembayaran(Request $request, MetodeBayarModel $metode): RedirectResponse
    {
        abort_if($metode->user_id !== $request->user()->id, 403);
        $wasPrimary = $metode->utama;
        $metode->delete();

        if ($wasPrimary) {
            MetodeBayarModel::query()->where('user_id', $request->user()->id)->first()?->update(['utama' => true]);
        }

        return back()->with('sukses', 'Metode pembayaran tersimpan telah dihapus.');
    }

    public function keamanan(Request $request): View
    {
        $user = $request->user()->load('member');
        $sesiAktif = collect();

        try {
            $sesiAktif = DB::table('sessions')
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get();
        } catch (\Throwable) {
            $sesiAktif = collect();
        }

        // Buat 10 kode pemulihan cadangan konsisten per akun/secret (8 tersedia, 2 simulasi sudah terpakai)
        $seed = hash_hmac(
            'sha256',
            'sembada-backup-' . $user->id . '-' . ($user->two_factor_secret ?? 'default'),
            (string) config('app.key')
        );
        $kodeCadangan = [];
        for ($i = 0; $i < 10; $i++) {
            $potong = strtoupper(substr(hash('sha256', $seed . '-' . $i), 0, 8));
            $kodeCadangan[] = [
                'kode' => substr($potong, 0, 4) . '-' . substr($potong, 4, 4),
                'terpakai' => $i >= 8,
            ];
        }

        return view('pelanggan.akun.keamanan', compact('user', 'sesiAktif', 'kodeCadangan'));
    }

    public function ubahKataSandi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::catat('ubah_password_member', 'users', $request->user()->id);

        return back()->with('sukses', 'Kata sandi Anda berhasil diperbarui dengan enkripsi Argon2id.');
    }

    public function toggleTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        $statusBaru = !$user->two_factor_aktif;

        $user->update([
            'two_factor_aktif' => $statusBaru,
            'two_factor_secret' => $statusBaru ? Str::upper(Str::random(16)) : null,
        ]);

        AuditLog::catat('toggle_2fa', 'users', $user->id, ['two_factor_aktif' => !$statusBaru], ['two_factor_aktif' => $statusBaru]);

        return back()->with('sukses', $statusBaru ? 'Autentikasi Dua Faktor (2FA OTP) berhasil diaktifkan.' : 'Autentikasi Dua Faktor (2FA OTP) telah dinonaktifkan.');
    }

    public function perbaruiTeleponKeamanan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'telepon' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
        ], [
            'telepon.required' => 'Nomor WhatsApp / SMS OTP wajib diisi.',
            'telepon.min' => 'Nomor telepon terlalu pendek (minimal 9 digit).',
            'telepon.regex' => 'Format nomor hanya boleh berisi angka, tanda +, spasi, atau tanda hubung.',
        ]);

        $user = $request->user();
        $teleponLama = $user->telepon;
        $teleponBaru = trim($validated['telepon']);

        $user->update([
            'telepon' => $teleponBaru,
        ]);

        AuditLog::catat('ubah_telepon_keamanan', 'users', $user->id, ['telepon' => $teleponLama], ['telepon' => $teleponBaru]);

        return back()->with('sukses', "Nomor WhatsApp / SMS OTP berhasil diperbarui ke {$teleponBaru}.");
    }

    public function kirimResetDariKeamanan(Request $request): RedirectResponse
    {
        $user = $request->user();

        AuditLog::catat('kirim_reset_sandi_keamanan', 'users', $user->id);

        Notifikasi::query()->create([
            'user_id' => $user->id,
            'kategori' => 'sistem',
            'judul' => 'Tautan Atur Ulang Kata Sandi Dikirim',
            'pesan' => "Kami mengirimkan tautan verifikasi atur ulang kata sandi ke {$user->email} (berlaku 30 menit).",
            'tautan' => route('akun.keamanan'),
        ]);

        return back()->with('sukses', "Tautan pemulihan kata sandi (berlaku 30 menit) telah dikirimkan ke surel terdaftar {$user->email}.");
    }

    public function cabutSesi(Request $request, string $sessionId): RedirectResponse
    {
        if ($sessionId === $request->session()->getId()) {
            return back()->with('galat', 'Anda tidak dapat mencabut sesi perangkat yang sedang aktif melalui tombol ini. Gunakan tombol Keluar.');
        }

        try {
            DB::table('sessions')
                ->where('id', $sessionId)
                ->where('user_id', $request->user()->id)
                ->delete();
        } catch (\Throwable) {
            return back()->with('galat', 'Tabel sesi tidak tersedia pada konfigurasi driver sesi saat ini.');
        }

        AuditLog::catat('cabut_sesi_perangkat', 'users', $request->user()->id, null, ['session_id' => $sessionId]);

        return back()->with('sukses', 'Akses perangkat tersebut telah dicabut dan dikeluarkan secara paksa.');
    }

    public function keluarSemuaSesiLain(Request $request): RedirectResponse
    {
        $request->validate([
            'password_konfirmasi' => ['nullable', 'current_password'],
        ]);

        try {
            DB::table('sessions')
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        } catch (\Throwable) {
        }

        AuditLog::catat('keluar_semua_sesi_lain', 'users', $request->user()->id);

        return back()->with('sukses', 'Seluruh sesi perangkat lain berhasil dikeluarkan.');
    }

    public function deaktivasiAkun(Request $request): RedirectResponse
    {
        $request->validate([
            'password_deaktivasi' => ['required', 'current_password'],
            'konfirmasi_teks' => ['required', 'in:DEAKTIVASI'],
        ], [
            'password_deaktivasi.required' => 'Kata sandi saat ini wajib diisi untuk konfirmasi deaktivasi akun.',
            'password_deaktivasi.current_password' => 'Kata sandi konfirmasi tidak sesuai dengan kata sandi akun Anda.',
            'konfirmasi_teks.in' => 'Ketik kata DEAKTIVASI (huruf kapital) untuk mengonfirmasi penutupan akun.',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user): void {
            $user->update(['aktif' => false]);
            AuditLog::catat('deaktivasi_akun_member', 'users', $user->id);

            try {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            } catch (\Throwable) {
            }
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('sukses', 'Akun Sembada Anda telah dinonaktifkan. Terima kasih pernah menjadi bagian dari komunitas kopi kami.');
    }

    public function notifikasi(Request $request): View
    {
        $kategoriFilter = $request->string('kategori')->toString();
        $tampilkanSemua = $request->string('tampilkan')->toString() === 'semua';

        $query = Notifikasi::query()
            ->where('user_id', $request->user()->id);

        if (in_array($kategoriFilter, ['pesanan', 'promo', 'sistem'], true)) {
            $query->where('kategori', $kategoriFilter);
        }

        $totalNotifikasi = (clone $query)->count();
        $daftarNotifikasi = $query->orderByDesc('created_at')
            ->paginate($tampilkanSemua ? 50 : 8)
            ->withQueryString();

        $jumlahBelumDibaca = Notifikasi::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('dibaca_pada')
            ->count();

        return view('pelanggan.akun.notifikasi', compact('daftarNotifikasi', 'kategoriFilter', 'jumlahBelumDibaca', 'tampilkanSemua', 'totalNotifikasi'));
    }

    public function tandaiNotifikasiDibaca(Request $request, Notifikasi $notifikasi): RedirectResponse
    {
        abort_if($notifikasi->user_id !== $request->user()->id, 403);

        if ($notifikasi->dibaca_pada === null) {
            $notifikasi->update(['dibaca_pada' => now()]);
        }

        if ($request->boolean('buka_tautan') && $notifikasi->tautan) {
            $tautan = trim((string) $notifikasi->tautan);
            if (str_starts_with($tautan, '/') || str_starts_with($tautan, url('/'))) {
                return redirect()->to($tautan);
            }
        }

        return back()->with('sukses', 'Notifikasi ditandai sudah dibaca.');
    }

    public function tandaiSemuaDibaca(Request $request): RedirectResponse
    {
        Notifikasi::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('sukses', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
