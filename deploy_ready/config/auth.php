<?php

/**
 * ============================================================
 * CONFIG — auth.php
 * ============================================================
 * Konfigurasi sistem autentikasi Laravel.
 *
 * Konsep utama:
 * - Guard:    Bagaimana user diautentikasi (session/token)
 * - Provider: Dari mana data user diambil (eloquent/database)
 *
 * ALUR AUTH:
 *  Login Request
 *    → Auth::attempt($credentials)
 *    → Guard 'web' (session driver)
 *    → Provider 'users' (Eloquent, model: User::class)
 *    → Query ke DB: SELECT * FROM users WHERE email = ?
 *    → Verifikasi password hash
 *    → Simpan user ID ke session
 * ============================================================
 */

return [

    // Guard default untuk request web (session-based)
    'defaults' => [
        'guard'     => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    // Daftar guard yang tersedia
    'guards' => [
        // Guard 'web' — autentikasi berbasis session (browser)
        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],
    ],

    // User provider — bagaimana cara mengambil data user
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model'  => env('AUTH_MODEL', App\Models\User::class),
        ],
    ],

    // Konfigurasi reset password
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table'    => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire'   => 60,  // Token expired dalam 60 menit
            'throttle' => 60,  // Tunggu 60 detik antar request reset
        ],
    ],

    // Timeout konfirmasi password (detik)
    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
