<?php

/**
 * ============================================================
 * FACTORY — UserFactory
 * ============================================================
 * Factory digunakan untuk membuat data palsu (fake) yang
 * realistis untuk keperluan testing dan seeding.
 *
 * Penggunaan:
 *  User::factory()->create()           → buat 1 user
 *  User::factory()->count(10)->create() → buat 10 user
 *  User::factory()->make()             → buat tanpa simpan ke DB
 * ============================================================
 */

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Password default yang di-cache untuk efisiensi.
     * Semua user factory akan punya password 'password' (sudah di-hash).
     */
    protected static ?string $password;

    /**
     * Definisi state default untuk model User.
     * Faker otomatis generate data acak yang realistis.
     */
    public function definition(): array
    {
        return [
            'name'              => fake()->name(),           // "Budi Santoso"
            'email'             => fake()->unique()->safeEmail(), // "budi@example.com"
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'), // password = "password"
            'remember_token'    => Str::random(10),
        ];
    }

    /**
     * State untuk user yang EMAIL-nya belum diverifikasi.
     * Penggunaan: User::factory()->unverified()->create()
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
