<?php

/**
 * ============================================================
 * CONTROLLER — Auth/RegisterController
 * ============================================================
 * Menangani proses registrasi user baru.
 *
 * ALUR:
 *  Route /register (GET)  → showForm() → tampilkan form registrasi
 *  Route /register (POST) → register() → validasi, buat user, login
 *    ├── Sukses → redirect ke dashboard (auto-login)
 *    └── Gagal  → kembali ke form dengan pesan error
 * ============================================================
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman form registrasi.
     */
    public function showForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran user baru.
     * Validasi dilakukan inline menggunakan $request->validate().
     */
    public function register(Request $request): RedirectResponse
    {
        // ── Validasi Input ─────────────────────────────────────
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // ── Buat User Baru di Database ─────────────────────────
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // Hash password sebelum simpan!
        ]);

        // ── Trigger Event Registered ───────────────────────────
        // Berguna untuk kirim email verifikasi, dsb.
        event(new Registered($user));

        // ── Login Otomatis Setelah Registrasi ──────────────────
        Auth::login($user);

        return redirect(route('admin.dashboard'));
    }
}
