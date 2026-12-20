<?php

declare(strict_types=1);

use App\Http\Middleware\CatatAudit;
use App\Http\Middleware\HeaderKeamanan;
use App\Http\Middleware\KunciTulisOwner;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->redirectTo(
            guests: '/masuk',
            users: fn () => auth()->user()?->adalahAdminAtauKasir() ? route('admin.dashboard') : route('beranda')
        );

        $middleware->append(HeaderKeamanan::class);

        $middleware->alias([
            'peran' => PastikanPeran::class,
            'audit' => CatatAudit::class,
            'owner.readonly' => KunciTulisOwner::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'api/webhooks/pembayaran',
            'auth/apple/callback',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handler standar Laravel 11
    })->create();
