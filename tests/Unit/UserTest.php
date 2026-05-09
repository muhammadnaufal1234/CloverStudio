<?php

/**
 * ============================================================
 * TEST — Unit/UserTest.php
 * ============================================================
 * Unit test menguji satu unit kode secara terisolasi
 * (tanpa HTTP request, tanpa database yang sebenarnya).
 *
 * Jalankan: php artisan test --filter UserTest
 * ============================================================
 */

use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

// ── Test Model User ───────────────────────────────────────────

test('user model memiliki fillable yang benar', function () {
    $user = new User();

    expect($user->getFillable())->toContain('name', 'email', 'password');
});

test('password di-hash otomatis saat disimpan', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    // Password yang tersimpan di DB tidak boleh berupa plain text
    expect(Hash::check('secret123', $user->password))->toBeTrue();
    expect($user->password)->not->toBe('secret123');
});

test('hidden field tidak muncul di array', function () {
    $user = User::factory()->make();
    $array = $user->toArray();

    expect($array)->not->toHaveKey('password');
    expect($array)->not->toHaveKey('remember_token');
});

// ── Test UserService ──────────────────────────────────────────

test('UserService dapat membuat user baru', function () {
    $service = new UserService();

    $user = $service->createUser([
        'name'     => 'Test User',
        'email'    => 'test@example.com',
        'password' => 'Password@123',
    ]);

    expect($user)->toBeInstanceOf(User::class);
    expect($user->name)->toBe('Test User');
    expect(Hash::check('Password@123', $user->password))->toBeTrue();
});

test('UserService dapat mengupdate user', function () {
    $service = new UserService();
    $user    = User::factory()->create(['name' => 'Nama Lama']);

    $updated = $service->updateUser($user, ['name' => 'Nama Baru']);

    expect($updated->name)->toBe('Nama Baru');
});
