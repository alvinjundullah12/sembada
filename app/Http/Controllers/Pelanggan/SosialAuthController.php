<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pelanggan;

use App\Enums\Peran;
use App\Enums\TierMember;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BukuPoin;
use App\Models\Member;
use App\Models\User;
use App\Services\Auth\SesiGuestMigrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SosialAuthController extends Controller
{
    public function __construct(
        private readonly SesiGuestMigrator $sesiGuestMigrator,
    ) {}

    public function redirect(Request $request, string $provider): RedirectResponse|View
    {
        $state = Str::random(40);
        $request->session()->put($this->stateSessionKey($provider), $state);

        if (!$this->kredensialTerpasang($provider)) {
            if (!app()->environment(['local', 'testing'])) {
                return redirect()->route('masuk')->withErrors([
                    'sosial' => 'Layanan login ' . ucfirst($provider) . ' belum dikonfigurasi oleh administrator.',
                ]);
            }

            $akunContoh = User::query()
                ->where('peran', Peran::Pelanggan)
                ->where('aktif', true)
                ->orderBy('created_at')
                ->limit(3)
                ->get(['nama', 'email']);

            return view('pelanggan.auth.sosial-simulasi', [
                'provider' => $provider,
                'state' => $state,
                'akunContoh' => $akunContoh,
            ]);
        }

        if ($provider === 'google') {
            $query = http_build_query([
                'client_id' => config('services.google.client_id'),
                'redirect_uri' => config('services.google.redirect'),
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'access_type' => 'online',
                'prompt' => 'select_account',
            ]);

            return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
        }

        $query = http_build_query([
            'client_id' => config('services.apple.client_id'),
            'redirect_uri' => config('services.apple.redirect'),
            'response_type' => 'code id_token',
            'response_mode' => 'form_post',
            'scope' => 'name email',
            'state' => $state,
        ]);

        return redirect()->away('https://appleid.apple.com/auth/authorize?' . $query);
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('masuk')->withErrors([
                'sosial' => 'Login ' . ucfirst($provider) . ' dibatalkan atau gagal diotorisasi.',
            ]);
        }

        if (!$this->verifikasiState($request, $provider)) {
            return redirect()->route('masuk')->withErrors([
                'sosial' => 'Sesi autentikasi ' . ucfirst($provider) . ' tidak valid atau kedaluwarsa. Silakan coba lagi.',
            ]);
        }

        try {
            $profil = $provider === 'google'
                ? $this->ambilProfilGoogle($request)
                : $this->ambilProfilApple($request);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('masuk')->withErrors([
                'sosial' => 'Gagal memverifikasi akun ' . ucfirst($provider) . '. Silakan coba lagi.',
            ]);
        }

        return $this->selesaikanLoginSosial(
            $request,
            $provider,
            $profil['id'],
            $profil['email'],
            $profil['nama'],
        );
    }

    public function simulasiCallback(Request $request, string $provider): RedirectResponse
    {
        if ($this->kredensialTerpasang($provider) || !app()->environment(['local', 'testing'])) {
            abort(403, 'Simulasi OAuth hanya tersedia pada lingkungan lokal tanpa kredensial OAuth.');
        }

        if (!$this->verifikasiState($request, $provider)) {
            return redirect()->route('masuk')->withErrors([
                'sosial' => 'Sesi simulasi ' . ucfirst($provider) . ' kedaluwarsa. Silakan ulangi.',
            ]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            'private_relay' => ['nullable', 'boolean'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'nama.required' => 'Nama lengkap wajib diisi.',
        ]);

        $email = Str::lower(trim($validated['email']));
        if ($provider === 'apple' && $request->boolean('private_relay')) {
            $hashAlias = substr(hash('sha256', $email), 0, 10);
            $email = "sembada.{$hashAlias}@privaterelay.appleid.com";
        }

        $providerId = 'sim_' . $provider . '_' . substr(hash('sha256', $email), 0, 20);

        return $this->selesaikanLoginSosial(
            $request,
            $provider,
            $providerId,
            $email,
            trim($validated['nama']),
        );
    }

    /**
     * @return array{id: string, email: string, nama: string}
     */
    private function ambilProfilGoogle(Request $request): array
    {
        $code = (string) $request->input('code', '');
        if ($code === '') {
            throw new \RuntimeException('Kode otorisasi Google tidak ditemukan.');
        }

        $tokenResponse = Http::asForm()
            ->timeout(15)
            ->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
                'code' => $code,
            ]);

        if (!$tokenResponse->successful()) {
            throw new \RuntimeException('Gagal menukar token OAuth Google.');
        }

        $accessToken = (string) $tokenResponse->json('access_token', '');
        $userResponse = Http::withToken($accessToken)
            ->timeout(15)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (!$userResponse->successful()) {
            throw new \RuntimeException('Gagal mengambil profil pengguna Google.');
        }

        $sub = (string) $userResponse->json('sub', '');
        $email = Str::lower(trim((string) $userResponse->json('email', '')));
        $nama = trim((string) $userResponse->json('name', ''));

        if ($sub === '' || $email === '') {
            throw new \RuntimeException('Data akun Google tidak lengkap.');
        }

        return [
            'id' => $sub,
            'email' => $email,
            'nama' => $nama !== '' ? $nama : Str::before($email, '@'),
        ];
    }

    /**
     * @return array{id: string, email: string, nama: string}
     */
    private function ambilProfilApple(Request $request): array
    {
        $idToken = (string) $request->input('id_token', '');
        $code = (string) $request->input('code', '');

        if ($code !== '' && filled(config('services.apple.client_secret'))) {
            $tokenResponse = Http::asForm()
                ->timeout(15)
                ->post('https://appleid.apple.com/auth/token', [
                    'client_id' => config('services.apple.client_id'),
                    'client_secret' => config('services.apple.client_secret'),
                    'code' => $code,
                    'grant_type' => 'authorization_code',
                    'redirect_uri' => config('services.apple.redirect'),
                ]);

            if ($tokenResponse->successful() && $tokenResponse->json('id_token')) {
                $idToken = (string) $tokenResponse->json('id_token');
            }
        }

        $claims = $this->decodeJwtPayload($idToken);
        $sub = (string) ($claims['sub'] ?? '');
        $iss = (string) ($claims['iss'] ?? '');
        $aud = (string) ($claims['aud'] ?? '');

        if ($sub === '' || $iss !== 'https://appleid.apple.com' || $aud !== (string) config('services.apple.client_id')) {
            throw new \RuntimeException('Token ID Apple tidak valid.');
        }

        $userJson = $request->input('user');
        $userPayload = is_string($userJson) ? json_decode($userJson, true) : (is_array($userJson) ? $userJson : []);

        $email = Str::lower(trim((string) ($claims['email'] ?? ($userPayload['email'] ?? ''))));
        if ($email === '') {
            $email = "apple.{$sub}@privaterelay.appleid.com";
        }

        $firstName = trim((string) ($userPayload['name']['firstName'] ?? ''));
        $lastName = trim((string) ($userPayload['name']['lastName'] ?? ''));
        $nama = trim("{$firstName} {$lastName}");

        return [
            'id' => $sub,
            'email' => $email,
            'nama' => $nama !== '' ? $nama : Str::before($email, '@'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJwtPayload(string $jwt): array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            throw new \RuntimeException('Format JWT tidak valid.');
        }

        $payload = base64_decode(strtr($parts[1], '-_', '+/'), true);
        if ($payload === false) {
            throw new \RuntimeException('Gagal mendekode payload JWT.');
        }

        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function selesaikanLoginSosial(
        Request $request,
        string $provider,
        string $providerId,
        string $email,
        string $nama,
    ): RedirectResponse {
        $kolomId = $provider === 'google' ? 'google_id' : 'apple_id';
        $labelProvider = ucfirst($provider);

        $user = User::query()->where($kolomId, $providerId)->first()
            ?? User::query()->where('email', $email)->first();

        $userBaru = false;

        if ($user !== null) {
            if (!$user->aktif) {
                return redirect()->route('masuk')->withErrors([
                    'sosial' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi tim Sembada.',
                ]);
            }

            $updates = [];
            if (empty($user->{$kolomId})) {
                $updates[$kolomId] = $providerId;
            }
            if ($user->email_verified_at === null) {
                $updates['email_verified_at'] = now();
            }
            if ($updates !== []) {
                $user->update($updates);
            }

            if ($user->peran === Peran::Pelanggan && $user->member === null) {
                $this->buatProfilMember($user);
            }
        } else {
            $user = DB::transaction(function () use ($nama, $email, $kolomId, $providerId): User {
                $createdUser = User::query()->create([
                    'nama' => $nama,
                    'email' => $email,
                    'password' => Hash::make(Str::random(32)),
                    'peran' => Peran::Pelanggan,
                    $kolomId => $providerId,
                    'aktif' => true,
                    'email_verified_at' => now(),
                ]);

                $this->buatProfilMember($createdUser);

                return $createdUser;
            });

            $userBaru = true;
        }

        Auth::login($user, true);
        $this->sesiGuestMigrator->migrasikan($request, $user);
        $request->session()->regenerate();

        AuditLog::catat("login_{$provider}", 'users', $user->id);

        if ($user->adalahOwner()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->adalahKasir()) {
            return redirect()->intended(route('admin.pos.kasir'));
        }

        if ($user->adalahAdminAtauKasir()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($userBaru) {
            return redirect()->route('akun.profil')
                ->with('sukses', "Selamat bergabung di Sembada via {$labelProvider}! Anda mendapatkan bonus 25 Poin.");
        }

        return redirect()->intended(route('beranda'))
            ->with('sukses', "Berhasil masuk menggunakan akun {$labelProvider}.");
    }

    private function buatProfilMember(User $user): void
    {
        $member = Member::query()->create([
            'user_id' => $user->id,
            'kode_member' => 'MBR-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
            'tier' => TierMember::Bronze,
            'poin_aktif' => 25,
            'poin_tertahan' => 0,
            'poin_12_bulan' => 25,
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
    }

    private function kredensialTerpasang(string $provider): bool
    {
        return filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret"));
    }

    private function verifikasiState(Request $request, string $provider): bool
    {
        $expected = (string) $request->session()->pull($this->stateSessionKey($provider), '');
        $actual = (string) $request->input('state', '');

        return $expected !== '' && $actual !== '' && hash_equals($expected, $actual);
    }

    private function stateSessionKey(string $provider): string
    {
        return "oauth_state_{$provider}";
    }
}
