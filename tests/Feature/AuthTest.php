<?php

/**
 * ============================================================
 * TEST — Feature/AuthTest.php
 * ============================================================
 * Feature test menguji alur kerja aplikasi secara menyeluruh
 * (dari HTTP request hingga database response).
 *
 * Jalankan: php artisan test
 *           php artisan test --filter AuthTest
 * ============================================================
 */

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

// RefreshDatabase → reset database setelah setiap test
uses(RefreshDatabase::class);

// ── Test Login ────────────────────────────────────────────────

test('halaman login dapat diakses', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $response->assertSee('CloveraStudio');
});

test('user dapat login dengan kredensial yang benar', function () {
    // Siapkan user di database menggunakan factory
    $user = User::factory()->create([
        'email'    => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    // Simulasikan POST ke /login
    $response = $this->post(route('login.post'), [
        'email'    => 'test@example.com',
        'password' => 'password123',
    ]);

    // Pastikan redirect ke dashboard
    $response->assertRedirect(route('dashboard'));

    // Pastikan user terautentikasi
    $this->assertAuthenticatedAs($user);
});

test('login gagal dengan password salah', function () {
    User::factory()->create(['email' => 'test@example.com']);

    $response = $this->post(route('login.post'), [
        'email'    => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    // Pastikan ada error di session
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

// ── Test Register ─────────────────────────────────────────────

test('user dapat mendaftar', function () {
    $response = $this->post(route('register.post'), [
        'name'                  => 'User Baru',
        'email'                 => 'baru@example.com',
        'password'              => 'Password@123',
        'password_confirmation' => 'Password@123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    // Pastikan user tersimpan di database
    $this->assertDatabaseHas('users', [
        'email' => 'baru@example.com',
    ]);
});

// ── Test Logout ───────────────────────────────────────────────

test('user dapat logout', function () {
    $user = User::factory()->create();

    // Login terlebih dahulu
    $this->actingAs($user);

    $response = $this->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

// ── Test Proteksi Route ───────────────────────────────────────

test('dashboard tidak bisa diakses tanpa login', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'));
});
