<?php

/**
 * ============================================================
 * CONFIG — app.php
 * ============================================================
 * Konfigurasi inti aplikasi Laravel.
 * Semua nilai diambil dari .env menggunakan helper env().
 * ============================================================
 */

return [
    // Nama aplikasi (dari .env APP_NAME)
    'name' => env('APP_NAME', 'CloveraStudio'),

    // Versi Laravel
    'env' => env('APP_ENV', 'production'),

    // Debug mode — MATIKAN saat production!
    'debug' => (bool) env('APP_DEBUG', false),

    // URL aplikasi
    'url' => env('APP_URL', 'http://localhost'),

    // Timezone default (penting untuk Carbon/tanggal)
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),

    // Bahasa default
    'locale' => env('APP_LOCALE', 'id'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'id_ID'),

    // Kunci enkripsi aplikasi (generate via: php artisan key:generate)
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    // Kelas maintenance mode handler
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store'  => env('APP_MAINTENANCE_STORE', 'database'),
    ],
];
