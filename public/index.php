<?php

/**
 * ============================================================
 * LARAVEL 12 — ENTRY POINT
 * ============================================================
 * File ini adalah SATU-SATUNYA pintu masuk semua request HTTP.
 * Web server (Apache/Nginx) diarahkan ke folder /public ini.
 *
 * ALUR:
 *  Browser → public/index.php
 *           → bootstrap/app.php (inisialisasi app)
 *           → HTTP Kernel (global middleware)
 *           → Router (web.php / api.php)
 *           → Controller → Model → View → Response
 * ============================================================
 */

use Illuminate\Http\Request;

// ── 1. Cek apakah aplikasi dalam mode maintenance ─────────────
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// ── 2. Register Composer Autoloader ───────────────────────────
// Memuat semua class dari vendor/ dan app/ secara otomatis
require __DIR__.'/../vendor/autoload.php';

// ── 3. Bootstrap Aplikasi Laravel ─────────────────────────────
// Membuat instance Application dan binding core services
$app = require_once __DIR__.'/../bootstrap/app.php';

// ── 4. Tangkap Request & Kirim ke HTTP Kernel ─────────────────
// Kernel memproses middleware → route → controller → response
$app->handleRequest(Request::capture());
