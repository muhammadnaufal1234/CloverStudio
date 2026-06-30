<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Route Publik ────────────────────────────────────────────────
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/team', [PublicController::class, 'team'])->name('team');
Route::get('/portfolio', [PublicController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [PublicController::class, 'portfolioShow'])->name('portfolio.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ── Auth Routes ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// ── Admin Routes (prefix: /admin, middleware: auth) ────────────
Route::prefix('admin')->middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Portfolio CRUD
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('admin.portfolio.index');
    Route::get('/portfolio/create', [PortfolioController::class, 'create'])->name('admin.portfolio.create');
    Route::post('/portfolio', [PortfolioController::class, 'store'])->name('admin.portfolio.store');
    Route::get('/portfolio/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('admin.portfolio.edit');
    Route::put('/portfolio/{portfolio}', [PortfolioController::class, 'update'])->name('admin.portfolio.update');
    Route::delete('/portfolio/{portfolio}', [PortfolioController::class, 'destroy'])->name('admin.portfolio.destroy');

    // Team Member CRUD
    Route::get('/team', [TeamMemberController::class, 'index'])->name('admin.team.index');
    Route::get('/team/create', [TeamMemberController::class, 'create'])->name('admin.team.create');
    Route::post('/team', [TeamMemberController::class, 'store'])->name('admin.team.store');
    Route::get('/team/{member}/edit', [TeamMemberController::class, 'edit'])->name('admin.team.edit');
    Route::put('/team/{member}', [TeamMemberController::class, 'update'])->name('admin.team.update');
    Route::delete('/team/{member}', [TeamMemberController::class, 'destroy'])->name('admin.team.destroy');

    // Contact Messages
    Route::get('/contact', [ContactController::class, 'indexAdmin'])->name('admin.contact.index');
    Route::post('/contact/{message}/mark', [ContactController::class, 'markAsRead'])->name('admin.contact.mark');
    Route::delete('/contact/{message}', [ContactController::class, 'destroy'])->name('admin.contact.destroy');
});

// ── User Management (harus login) ─────────────────────────────
Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
});
