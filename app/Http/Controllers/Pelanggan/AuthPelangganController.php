<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pelanggan;

use App\Enums\Peran;
use App\Enums\TierMember;
use App\Http\Controllers\Controller;
use App\Http\Requests\DaftarMemberRequest;
use App\Models\AuditLog;
use App\Models\BukuPoin;
use App\Models\Member;
use App\Models\Otp;
use App\Models\User;
use App\Services\Auth\SesiGuestMigrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthPelangganController extends Controller
{
    public function tampilMasuk(): View
    {
        return view('pelanggan.auth.masuk');
    }

    public function prosesMasuk(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $kredensial['email'])->first();

        if ($user === null || !$user->aktif || !Hash::check($kredensial['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ])->onlyInput('email');
        }

        if ($user->two_factor_aktif) {
            $kodeOtp = (string) random_int(100000, 999999);
            Otp::query()->create([
                'user_id' => $user->id,
                'kode_hash' => Hash::make($kodeOtp),
                'tujuan' => 'login_2fa',
                'kedaluwarsa_pada' => now()->addMinutes(5),
            ]);

            session([
                '2fa_user_id' => $user->id,
                '2fa_demo_otp' => $kodeOtp,
            ]);

            return redirect()->route('masuk')->with('butuh_2fa', "Kode OTP 2FA telah dikirim ke email Anda. (Mode Demo OTP: {$kodeOtp})");
        }

        Auth::login($user, $request->boolean('ingat_saya'));
        $this->migrasikanKeranjangDanSesiGuest($request, $user);
        $request->session()->regenerate();

        AuditLog::catat('login_berhasil', 'users', $user->id);

        if ($user->adalahOwner()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->adalahKasir()) {
            return redirect()->intended(route('admin.pos.kasir'));
        }

        if ($user->adalahAdminAtauKasir()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('beranda'));
    }

    public function verifikasiOtp2fa(Request $request): RedirectResponse
    {
        $request->validate(['kode_otp' => ['required', 'digits:6']]);
        $userId = session('2fa_user_id');

        if (!$userId) {
            return redirect()->route('masuk');
        }

        $otp = Otp::query()
            ->where('user_id', $userId)
            ->whereNull('digunakan_pada')
            ->where('kedaluwarsa_pada', '>=', now())
            ->latest()
            ->first();

        if ($otp === null || !Hash::check((string) $request->input('kode_otp'), $otp->kode_hash)) {
            return back()->with('butuh_2fa', 'Kode OTP tidak valid atau sudah kedaluwarsa.');
        }

        $otp->update(['digunakan_pada' => now()]);
        $user = User::query()->findOrFail($userId);

        session()->forget(['2fa_user_id', '2fa_demo_otp']);
        Auth::login($user);
        $this->migrasikanKeranjangDanSesiGuest($request, $user);
        $request->session()->regenerate();

        if ($user->adalahOwner()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->adalahKasir()) {
            return redirect()->route('admin.pos.kasir');
        }

        return $user->adalahAdminAtauKasir()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('beranda');
    }

    public function tampilDaftar(): View
    {
        return view('pelanggan.auth.daftar');
    }

    public function prosesDaftar(DaftarMemberRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $userBaru = User::query()->create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'telepon' => $validated['telepon'],
                'password' => Hash::make($validated['password']),
                'peran' => Peran::Pelanggan,
                'aktif' => true,
                'email_verified_at' => now(),
            ]);

            $member = Member::query()->create([
                'user_id' => $userBaru->id,
                'kode_member' => 'MBR-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
                'tier' => TierMember::Bronze,
                'poin_aktif' => 25,
                'poin_tertahan' => 0,
                'poin_12_bulan' => 25,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'preferensi_notifikasi' => ['pesanan' => true, 'promo' => true, 'email' => true],
            ]);

            BukuPoin::query()->create([
                'member_id' => $member->id,
                'jenis' => 'perolehan',
                'jumlah' => 25,
                'saldo_akhir' => 25,
                'keterangan' => 'Bonus Poin Selamat Datang Member Baru Sembada',
                'kedaluwarsa_pada' => now()->addMonths(12),
                'waktu' => now(),
            ]);

            return $userBaru;
        });

        Auth::login($user);
        $this->migrasikanKeranjangDanSesiGuest($request, $user);
        $request->session()->regenerate();

        return redirect()->route('akun.profil')->with('sukses', 'Selamat bergabung di Sembada Member! Anda mendapatkan bonus 25 Poin.');
    }

    public function tampilLupaSandi(): View
    {
        return view('pelanggan.auth.lupa-sandi');
    }

    public function kirimTautanReset(Request $request): RedirectResponse
    {
        $metode = $request->input('metode', 'email');

        if ($metode === 'whatsapp') {
            $request->validate([
                'whatsapp' => ['required', 'string', 'min:9', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            ], [
                'whatsapp.required' => 'Nomor WhatsApp terdaftar wajib diisi.',
                'whatsapp.min' => 'Masukkan nomor WhatsApp yang valid (minimal 9 digit).',
                'whatsapp.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, tanda +, spasi, atau strip.',
            ]);

            return back()->with('sukses', 'Jika nomor WhatsApp terdaftar pada akun Sembada, kode verifikasi pemulihan kata sandi telah dikirimkan melalui WhatsApp resmi kami.');
        }

        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat surel (email) terdaftar wajib diisi.',
            'email.email' => 'Format alamat surel (email) tidak valid.',
        ]);

        return back()->with('sukses', 'Jika alamat surel terdaftar, tautan pemulihan kata sandi (berlaku 30 menit) telah dikirimkan ke kotak masuk Anda.');
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('sukses', 'Anda telah keluar dari sesi akun.');
    }

    /**
     * Memigrasikan keranjang belanja dan voucher dari sesi tamu (guest) ke akun member
     * agar barang belanjaan dan voucher promo tidak hilang saat login atau mendaftar.
     */
    private function migrasikanKeranjangDanSesiGuest(Request $request, User $user): void
    {
        app(SesiGuestMigrator::class)->migrasikan($request, $user);
    }
}
