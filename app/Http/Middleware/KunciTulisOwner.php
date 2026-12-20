<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KunciTulisOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $user->adalahOwner() && !in_array($request->method(), ['GET', 'HEAD'], true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akses ditolak. Akun Owner hanya memiliki izin lihat saja (read-only) pada modul ini.',
                ], 403);
            }

            return response()->view('admin.errors.403', [
                'pesan' => 'Akses dikunci. Akun Owner hanya memiliki izin lihat saja (read-only) dan tidak dapat mengubah data operasional.',
            ], 403);
        }

        return $next($request);
    }
}
