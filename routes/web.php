<?php

/**
 * ============================================================
 * ROUTES — WEB (routes/web.php)
 * ============================================================
 * Menangani semua request dari browser (HTML response).
 * Middleware 'web' otomatis diterapkan (session, CSRF, cookies).
 *
 * ALUR:
 *  HTTP Request → Router → route cocok → middleware → Controller
 * ============================================================
 */

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Route Publik (tanpa login) ────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ── Route Autentikasi (hanya untuk 'guest' / belum login) ─────
// Middleware 'guest' akan redirect ke dashboard jika sudah login
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [LoginController::class, 'showForm'])
         ->name('login');
    Route::post('/login', [LoginController::class, 'login'])
         ->name('login.post');

    // Register
    Route::get('/register', [RegisterController::class, 'showForm'])
         ->name('register');
    Route::post('/register', [RegisterController::class, 'register'])
         ->name('register.post');
});

// ── Route Terproteksi (harus login) ──────────────────────────
// Middleware 'auth' akan redirect ke /login jika belum login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Logout
    Route::post('/logout', [LogoutController::class, 'logout'])
         ->name('logout');

    // Manajemen User — RESTful Resource
    // GET    /users          → index   (daftar user)
    // GET    /users/create   → create  (form tambah)
    // POST   /users          → store   (simpan baru)
    // GET    /users/{id}     → show    (detail)
    // GET    /users/{id}/edit → edit   (form edit)
    // PUT    /users/{id}     → update  (simpan edit)
    // DELETE /users/{id}     → destroy (hapus)
    Route::resource('users', UserController::class);
});
