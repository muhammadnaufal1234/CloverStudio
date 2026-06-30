<?php

/**
 * ============================================================
 * SERVICE PROVIDER — RouteServiceProvider
 * ============================================================
 * Mendefinisikan konstanta HOME yang digunakan sebagai
 * redirect default setelah login berhasil.
 * ============================================================
 */

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Path redirect setelah login berhasil.
     * Digunakan oleh middleware 'guest' (RedirectIfAuthenticated).
     */
    public const HOME = '/admin/dashboard';
}
