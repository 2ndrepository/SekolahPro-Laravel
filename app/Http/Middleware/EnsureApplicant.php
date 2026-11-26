<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Portal pendaftar hanya untuk akun dengan role "pendaftar". */
class EnsureApplicant
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isApplicant()) {
            abort(403, 'Portal ini hanya untuk calon peserta didik.');
        }

        return $next($request);
    }
}
