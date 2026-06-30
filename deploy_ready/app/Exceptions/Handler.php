<?php

/**
 * ============================================================
 * EXCEPTION HANDLER — app/Exceptions/Handler.php
 * ============================================================
 * Menangani semua exception/error yang tidak ter-catch di aplikasi.
 *
 * ALUR:
 *  Error terjadi di Controller/Model
 *    → PHP melempar Exception
 *    → Handler::register() menangkap
 *      → Log error
 *      → Render response (HTML atau JSON tergantung request)
 * ============================================================
 */

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Daftar exception yang TIDAK akan dilaporkan ke log.
     */
    protected $dontReport = [
        //
    ];

    /**
     * Daftar input yang TIDAK akan disimpan di session saat validasi gagal.
     * (untuk keamanan — jangan simpan password di flash session)
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Daftarkan callback untuk pelaporan dan rendering exception.
     */
    public function register(): void
    {
        // ── Laporan ke Error Tracking Service ─────────────────
        $this->reportable(function (Throwable $e) {
            // Contoh: Sentry::captureException($e);
        });

        // ── Custom Render untuk 404 Not Found ─────────────────
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            // Jika request API → return JSON error
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Resource tidak ditemukan.',
                    'status'  => 404,
                ], 404);
            }
        });
    }
}
