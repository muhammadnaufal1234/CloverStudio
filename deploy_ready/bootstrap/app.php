<?php

/**
 * ============================================================
 * LARAVEL 12 — APPLICATION BOOTSTRAP
 * ============================================================
 * File ini dijalankan SETELAH public/index.php.
 * Tugasnya: membuat instance Application, mendaftarkan
 * middleware global, exception handler, dan mengonfigurasi
 * routing dasar.
 *
 * ALUR:
 *  public/index.php
 *    → bootstrap/app.php  (file ini)
 *      → Daftarkan Middleware
 *      → Daftarkan Exception Handler
 *      → Tentukan path routing (web.php, api.php)
 * ============================================================
 */

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    // ── 1. Konfigurasi Routing ────────────────────────────────
    // Tentukan file route untuk web, API, console, dan channels
    ->withRouting(
        web: __DIR__.'/../routes/web.php',      // Route HTML/browser
        api: __DIR__.'/../routes/api.php',      // Route JSON/API (prefix: /api)
        commands: __DIR__.'/../routes/console.php',  // Artisan commands
        channels: __DIR__.'/../routes/channels.php', // Broadcast channels
        health: '/up',                          // Health check endpoint
    )

    // ── 2. Konfigurasi Middleware ─────────────────────────────
    // Daftarkan middleware alias untuk digunakan di route/controller
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware — bisa dipanggil di route dengan nama pendek
        $middleware->alias([
            'auth'       => Authenticate::class,
            'guest'      => RedirectIfAuthenticated::class,
        ]);

        // Middleware yang dijalankan di SEMUA request web
        // (sudah ada default: EncryptCookies, AddQueuedCookies, dll.)
    })

    // ── 3. Konfigurasi Exception Handler ─────────────────────
    // Tentukan bagaimana error/exception ditangani dan dirender
    ->withExceptions(function (Exceptions $exceptions) {
        // Contoh: render exception tertentu sebagai JSON untuk API
        // $exceptions->render(function (NotFoundHttpException $e, Request $request) {
        //     if ($request->is('api/*')) {
        //         return response()->json(['message' => 'Not Found'], 404);
        //     }
        // });
    })

    ->create();
