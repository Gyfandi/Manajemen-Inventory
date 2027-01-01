<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    // Token lama ikut ditolak kalau akunnya dinonaktifkan setelah login.
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isActive(), 403, 'Akun Anda dinonaktifkan.');

        return $next($request);
    }
}
