<?php

declare(strict_types=1);

namespace App\Providers;

use App\Events\StatusPesananBerubah;
use App\Events\StokKritisTerdeteksi;
use App\Listeners\KirimPeringatanStokKritis;
use App\Listeners\TanganiPerubahanStatusPesanan;
use App\Models\Alamat;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Policies\AlamatPolicy;
use App\Policies\PesananPolicy;
use App\Policies\ProdukPolicy;
use App\Services\Pembayaran\FakeGateway;
use App\Services\Pembayaran\MidtransGateway;
use App\Services\Pembayaran\PaymentGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, function ($app): PaymentGateway {
            $driver = (string) config('sembada.payment_gateway', 'fake');

            return $driver === 'midtrans'
                ? $app->make(MidtransGateway::class)
                : $app->make(FakeGateway::class);
        });
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(Pesanan::class, PesananPolicy::class);
        Gate::policy(Alamat::class, AlamatPolicy::class);
        Gate::policy(Produk::class, ProdukPolicy::class);

        Event::listen(StatusPesananBerubah::class, TanganiPerubahanStatusPesanan::class);
        Event::listen(StokKritisTerdeteksi::class, KirimPeringatanStokKritis::class);

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->input('email') . '|' . $request->ip());
        });

        RateLimiter::for('otp', function (Request $request): Limit {
            return Limit::perMinutes(10, 3)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            return Limit::perMinute(10)->by((string) ($request->user()?->id ?? $request->ip()));
        });
    }
}
