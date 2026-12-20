<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CatatAudit
{
    public function handle(Request $request, Closure $next, string $aksi = 'mutasi_admin'): Response
    {
        $response = $next($request);

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) && $response->getStatusCode() < 400) {
            $payloadAman = collect($request->except(['_token', '_method', 'password', 'password_confirmation']))->toArray();

            AuditLog::catat(
                aksi: $aksi . ':' . strtolower($request->method()) . ':' . $request->path(),
                objekTipe: 'http_request',
                objekId: (string) ($request->route('id') ?? $request->route('kode') ?? '-'),
                sebelum: null,
                sesudah: $payloadAman,
                alasan: $request->input('catatan_audit') ?? $request->input('alasan')
            );
        }

        return $response;
    }
}
