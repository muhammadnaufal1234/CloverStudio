<?php

/**
 * ============================================================
 * CONTROLLER — Auth/LogoutController
 * ============================================================
 * Menangani proses logout user.
 *
 * ALUR:
 *  Route /logout (POST) → logout()
 *    → Hapus data auth dari session
 *    → Invalidate session (keamanan)
 *    → Regenerate CSRF token
 *    → Redirect ke halaman login
 * ============================================================
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Logout user dari aplikasi.
     * Menggunakan POST request (bukan GET) untuk keamanan CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        // ── Hapus Status Login User ────────────────────────────
        Auth::logout();

        // ── Invalidate Session (keamanan) ─────────────────────
        // Menghapus semua data session yang tersimpan
        $request->session()->invalidate();

        // ── Regenerate CSRF Token ──────────────────────────────
        // Mencegah CSRF token lama digunakan kembali
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
