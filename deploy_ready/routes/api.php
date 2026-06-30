<?php

/**
 * ============================================================
 * ROUTES — API (routes/api.php)
 * ============================================================
 * Menangani request dari frontend (React/Vue/mobile) via JSON.
 * Semua route di sini otomatis mendapat prefix /api
 * dan middleware 'api' (throttle, stateless).
 *
 * ALUR:
 *  API Request (/api/...) → Router → Sanctum Auth → Controller
 * ============================================================
 */

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ── Endpoint Info User yang Sedang Login ──────────────────────
// GET /api/user  →  kembalikan data user saat ini (JSON)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ── API Route Terproteksi (Sanctum Token) ─────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Resource User (API) — mengembalikan JSON
    Route::apiResource('users', UserController::class);
});

// ── Contoh Route Publik API ───────────────────────────────────
Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'app'     => config('app.name'),
        'version' => '1.0.0',
        'time'    => now()->toISOString(),
    ]);
})->name('api.health');
