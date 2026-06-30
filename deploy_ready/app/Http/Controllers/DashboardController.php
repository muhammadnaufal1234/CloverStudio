<?php

/**
 * ============================================================
 * CONTROLLER — DashboardController
 * ============================================================
 * Menangani halaman utama setelah user berhasil login.
 *
 * ALUR:
 *  Route /dashboard (GET) [middleware: auth]
 *    → Ambil data statistik dari Model
 *    → Kirim data ke View
 *    → View render HTML → Response ke browser
 * ============================================================
 */

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard.
     * Middleware 'auth' di routes/web.php sudah memastikan
     * hanya user yang login yang bisa mengakses method ini.
     */
    public function index(Request $request): View
    {
        // ── Ambil Data untuk Dashboard ─────────────────────────
        $data = [
            'totalUsers'   => User::count(),
            'recentUsers'  => User::latest()->take(5)->get(),
            'currentUser'  => $request->user(),
        ];

        // ── Kirim Data ke View ─────────────────────────────────
        // View: resources/views/dashboard/index.blade.php
        return view('dashboard.index', $data);
    }
}
