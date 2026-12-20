<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPeran
{
    public function handle(Request $request, Closure $next, string ...$daftarPeran): Response
    {
        $user = $request->user();

        if ($user === null || !$user->aktif) {
            return redirect()->route('masuk')->with('galat', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        $peranUser = $user->peran->value;
        if (!in_array($peranUser, $daftarPeran, true)) {
            if ($request->is('admin*')) {
                return response()->view('admin.errors.403', [
                    'pesan' => 'Peran Anda (' . $user->peran->label() . ') tidak memiliki izin untuk membuka modul ini.',
                ], 403);
            }

            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
