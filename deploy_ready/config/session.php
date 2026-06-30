<?php

/**
 * ============================================================
 * CONFIG — session.php
 * ============================================================
 * Konfigurasi session Laravel.
 * Session menyimpan data user antar request (login state, flash data, dll.)
 *
 * Driver session: file | cookie | database | redis | memcached | array
 * Rekomendasi: 'database' untuk multi-server, 'file' untuk single-server
 * ============================================================
 */

use Illuminate\Support\Str;

return [

    // Driver penyimpanan session (dari .env SESSION_DRIVER)
    'driver' => env('SESSION_DRIVER', 'database'),

    // Waktu hidup session dalam MENIT (dari .env SESSION_LIFETIME)
    'lifetime' => env('SESSION_LIFETIME', 120),

    // Hapus session saat browser ditutup
    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    // Enkripsi payload session
    'encrypt' => env('SESSION_ENCRYPT', false),

    // Lokasi file session (jika driver = 'file')
    'files' => storage_path('framework/sessions'),

    // Nama tabel session (jika driver = 'database')
    'table' => env('SESSION_TABLE', 'sessions'),

    // Koneksi database untuk session
    'connection' => env('SESSION_CONNECTION'),

    // Nama cookie session
    'cookie' => env('SESSION_COOKIE', Str::slug(env('APP_NAME', 'laravel'), '_').'_session'),

    // Path cookie
    'path' => env('SESSION_PATH', '/'),

    // Domain cookie
    'domain' => env('SESSION_DOMAIN'),

    // Cookie hanya via HTTPS
    'secure' => env('SESSION_SECURE_COOKIE'),

    // Cegah akses JavaScript ke cookie session
    'http_only' => env('SESSION_HTTP_ONLY', true),

    // SameSite policy (lax | strict | none | null)
    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    // Partitioned cookie (CHIPS)
    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
