<?php

/**
 * ============================================================
 * CONTROLLER — Auth/LoginController
 * ============================================================
 * Menangani proses login user.
 *
 * ALUR:
 *  Route /login (GET)  → showForm()  → tampilkan halaman login
 *  Route /login (POST) → login()     → validasi & autentikasi
 *    ├── Sukses → redirect ke dashboard
 *    └── Gagal  → kembali ke form dengan pesan error
 * ============================================================
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman form login.
     * Method ini dipanggil oleh Route::get('/login')
     */
    public function showForm(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi user.
     * Method ini dipanggil oleh Route::post('/login')
     *
     * LoginRequest otomatis memvalidasi input SEBELUM masuk ke method ini.
     * Jika validasi gagal, Laravel otomatis redirect kembali dengan errors.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        // LoginRequest sudah memvalidasi & mengautentikasi user
        $request->authenticate();

        // Regenerasi session ID untuk mencegah Session Fixation Attack
        $request->session()->regenerate();

        // Redirect ke halaman yang dituju sebelum login, atau ke dashboard
        return redirect()->intended(route('admin.dashboard'));
    }
}
