<?php

/**
 * ============================================================
 * ROUTES — CONSOLE (routes/console.php)
 * ============================================================
 * Mendefinisikan custom Artisan commands menggunakan closure.
 * Dijalankan via: php artisan nama:command
 * ============================================================
 */

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// ── Contoh Custom Command ─────────────────────────────────────
// Jalankan: php artisan inspire
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// ── Contoh Scheduled Task ─────────────────────────────────────
// Jadwalkan command untuk berjalan otomatis (via cron)
Schedule::command('inspire')->daily();
