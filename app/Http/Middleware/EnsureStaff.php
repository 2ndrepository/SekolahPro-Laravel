<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Area admin hanya untuk staf; akun pendaftar diarahkan ke portalnya. */
class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isApplicant()) {
            abort(403, 'Area ini hanya untuk staf sekolah.');
        }

        return $next($request);
    }
}
