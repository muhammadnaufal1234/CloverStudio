<?php

/**
 * ============================================================
 * FORM REQUEST — Auth/LoginRequest
 * ============================================================
 * Form Request adalah class validasi khusus yang dijalankan
 * SEBELUM controller method dipanggil.
 *
 * Jika validasi GAGAL → Laravel otomatis redirect kembali
 *                        dengan error messages (tanpa masuk controller).
 * Jika validasi SUKSES → Controller method dieksekusi.
 *
 * ALUR:
 *  POST /login → LoginRequest::authorize() → LoginRequest::rules()
 *    ├── Gagal  → redirect kembali ke form + flash errors
 *    └── Sukses → LoginController::login() dieksekusi
 * ============================================================
 */

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Tentukan apakah user ini berhak membuat request ini.
     * Return true = semua user boleh (tidak perlu otorisasi khusus).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk data login.
     * Dieksekusi otomatis oleh Laravel sebelum masuk ke Controller.
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Autentikasi user setelah validasi berhasil.
     * Dipanggil manual dari LoginController::login().
     * Termasuk Rate Limiting (mencegah brute-force 5x per menit).
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Coba autentikasi dengan credentials dari form
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Login berhasil → reset rate limiter
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Pastikan request ini tidak terkena rate limit.
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Key unik untuk rate limiter per email + IP address.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
