<?php

declare(strict_types=1);

use App\Enums\Peran;
use App\Models\User;
use Illuminate\Support\Facades\Http;

test('tombol google dan apple mengarah ke endpoint oauth masing-masing', function (): void {
    $this->get(route('masuk'))
        ->assertOk()
        ->assertSee(route('auth.sosial.redirect', 'google'))
        ->assertSee(route('auth.sosial.redirect', 'apple'));

    $this->get(route('daftar'))
        ->assertOk()
        ->assertSee(route('auth.sosial.redirect', 'google'))
        ->assertSee(route('auth.sosial.redirect', 'apple'));
});

test('redirect ke google oauth asli ketika kredensial terpasang', function (): void {
    config([
        'services.google.client_id' => 'google-client-test',
        'services.google.client_secret' => 'google-secret-test',
        'services.google.redirect' => 'http://localhost/auth/google/callback',
    ]);

    $response = $this->get(route('auth.sosial.redirect', 'google'));

    $response->assertRedirect();
    expect($response->headers->get('Location'))
        ->toContain('https://accounts.google.com/o/oauth2/v2/auth')
        ->toContain('client_id=google-client-test');
});

test('redirect ke apple oauth asli ketika kredensial terpasang', function (): void {
    config([
        'services.apple.client_id' => 'id.sembada.web',
        'services.apple.client_secret' => 'apple-jwt-secret-test',
        'services.apple.redirect' => 'http://localhost/auth/apple/callback',
    ]);

    $response = $this->get(route('auth.sosial.redirect', 'apple'));

    $response->assertRedirect();
    expect($response->headers->get('Location'))
        ->toContain('https://appleid.apple.com/auth/authorize')
        ->toContain('client_id=id.sembada.web')
        ->toContain('response_mode=form_post');
});

test('callback google oauth membuat user dan member baru serta login otomatis', function (): void {
    config([
        'services.google.client_id' => 'google-client-test',
        'services.google.client_secret' => 'google-secret-test',
        'services.google.redirect' => 'http://localhost/auth/google/callback',
    ]);

    Http::fake([
        'https://oauth2.googleapis.com/token' => Http::response([
            'access_token' => 'fake-access-token',
            'token_type' => 'Bearer',
        ], 200),
        'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
            'sub' => 'google-sub-123456',
            'email' => 'siti.google@gmail.com',
            'name' => 'Siti Kopi',
        ], 200),
    ]);

    $response = $this->withSession(['oauth_state_google' => 'state-valid-123'])
        ->get(route('auth.sosial.callback', [
            'provider' => 'google',
            'code' => 'auth-code-xyz',
            'state' => 'state-valid-123',
        ]));

    $response->assertRedirect(route('akun.profil'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'siti.google@gmail.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->google_id)->toBe('google-sub-123456')
        ->and($user->peran)->toBe(Peran::Pelanggan)
        ->and($user->member)->not->toBeNull()
        ->and($user->member->poin_aktif)->toBe(25);
});

test('callback apple form_post menautkan apple_id ke akun yang sudah ada', function (): void {
    config([
        'services.apple.client_id' => 'id.sembada.web',
        'services.apple.client_secret' => 'apple-jwt-secret-test',
        'services.apple.redirect' => 'http://localhost/auth/apple/callback',
    ]);

    $existing = User::factory()->create([
        'nama' => 'Budi Apple',
        'email' => 'budi.apple@icloud.com',
        'peran' => Peran::Pelanggan,
        'aktif' => true,
        'apple_id' => null,
    ]);

    $payload = rtrim(strtr(base64_encode(json_encode([
        'iss' => 'https://appleid.apple.com',
        'aud' => 'id.sembada.web',
        'sub' => 'apple-sub-999',
        'email' => 'budi.apple@icloud.com',
    ], JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
    $fakeJwt = 'eyJhbGciOiJSUzI1NiJ9.' . $payload . '.fakesig';

    Http::fake([
        'https://appleid.apple.com/auth/token' => Http::response([
            'id_token' => $fakeJwt,
        ], 200),
    ]);

    $response = $this->withSession(['oauth_state_apple' => 'apple-state-789'])
        ->post(route('auth.sosial.callback', 'apple'), [
            'state' => 'apple-state-789',
            'code' => 'apple-code-abc',
            'id_token' => $fakeJwt,
        ]);

    $response->assertRedirect(route('beranda'));
    $this->assertAuthenticatedAs($existing->fresh());
    expect($existing->fresh()->apple_id)->toBe('apple-sub-999');
});

test('mode lokal tanpa kredensial menampilkan halaman simulasi oauth dan bisa login', function (): void {
    config([
        'services.google.client_id' => null,
        'services.google.client_secret' => null,
    ]);

    $this->get(route('auth.sosial.redirect', 'google'))
        ->assertOk()
        ->assertSee('Masuk dengan Google');

    $state = session('oauth_state_google');

    $response = $this->post(route('auth.sosial.simulasi', 'google'), [
        'state' => $state,
        'nama' => 'Andi Lokal',
        'email' => 'andi.lokal@gmail.com',
    ]);

    $response->assertRedirect(route('akun.profil'));
    $this->assertAuthenticated();
    expect(User::query()->where('email', 'andi.lokal@gmail.com')->exists())->toBeTrue();
});

test('callback oauth dengan state tidak valid ditolak', function (): void {
    $this->withSession(['oauth_state_google' => 'state-benar'])
        ->get(route('auth.sosial.callback', [
            'provider' => 'google',
            'code' => 'abc',
            'state' => 'state-salah',
        ]))
        ->assertRedirect(route('masuk'))
        ->assertSessionHasErrors('sosial');

    $this->assertGuest();
});
