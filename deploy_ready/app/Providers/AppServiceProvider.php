<?php

/**
 * ============================================================
 * SERVICE PROVIDER — AppServiceProvider
 * ============================================================
 * Service Provider adalah tempat untuk mendaftarkan (bind)
 * service, listener, dan konfigurasi global aplikasi.
 *
 * register() → dipanggil saat container di-build (awal sekali)
 * boot()     → dipanggil setelah semua provider ter-register
 *
 * ALUR:
 *  bootstrap/app.php → load semua providers
 *    → AppServiceProvider::register()
 *    → AppServiceProvider::boot()
 * ============================================================
 */

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan service ke dalam container dependency injection.
     * Gunakan untuk binding interface ke implementasi.
     */
    public function register(): void
    {
        // Contoh: binding Interface ke Implementasi
        // $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    /**
     * Bootstrap service aplikasi.
     * Dipanggil setelah semua service terdaftar.
     */
    public function boot(): void
    {
        // Konfigurasi Vite untuk prefetch assets
        Vite::prefetch(concurrency: 3);
    }
}
