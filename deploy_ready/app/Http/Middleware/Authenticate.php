<?php

/**
 * ============================================================
 * MIDDLEWARE — Authenticate (app/Http/Middleware/Authenticate.php)
 * ============================================================
 * Middleware ini memeriksa apakah user sudah login.
 * Jika BELUM login → redirect ke halaman login.
 * Jika SUDAH login → lanjutkan request ke Controller.
 *
 * Dipanggil dengan alias 'auth' di routes/web.php
 * ALUR:
 *  Request → Middleware 'auth' → cek Auth::check()
 *    ├── true  → lanjut ke Controller
 *    └── false → redirect ke route('login')
 * ============================================================
 */

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Tentukan ke mana redirect jika user belum login.
     * Untuk request API (expects JSON), tidak perlu redirect.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Jika request mengharapkan JSON (API), return null (tidak redirect)
        // Jika request HTML (browser), redirect ke halaman login
        return $request->expectsJson() ? null : route('login');
    }
}
