<?php

/**
 * ============================================================
 * MIDDLEWARE — RedirectIfAuthenticated
 * ============================================================
 * Kebalikan dari Authenticate — middleware ini untuk halaman
 * yang hanya boleh diakses user yang BELUM login (guest).
 * Contoh: halaman login dan register.
 *
 * Dipanggil dengan alias 'guest' di routes/web.php
 * ALUR:
 *  Request → Middleware 'guest' → cek Auth::check()
 *    ├── true  (sudah login) → redirect ke dashboard
 *    └── false (belum login) → lanjut ke Controller
 * ============================================================
 */

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle request yang masuk.
     * Jika user sudah login, redirect ke dashboard.
     * Jika belum, lanjutkan ke halaman login/register.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Cek semua guard yang diberikan (default: 'web')
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // User sudah login → redirect ke dashboard
                return redirect(RouteServiceProvider::HOME);
            }
        }

        // User belum login → lanjutkan ke halaman yang diminta
        return $next($request);
    }
}
