<?php

/**
 * ============================================================
 * SEEDER — UserSeeder
 * ============================================================
 * Seeder mengisi database dengan data awal (initial data).
 * Berguna untuk: data admin default, data referensi, data demo.
 *
 * Jalankan: php artisan db:seed --class=UserSeeder
 *           php artisan migrate:fresh --seed (reset + seed semua)
 * ============================================================
 */

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Isi tabel users dengan data awal.
     */
    public function run(): void
    {
        // ── Buat Admin Default ─────────────────────────────────
        User::create([
            'name'              => 'Administrator',
            'email'             => 'admin@clovera.studio',
            'password'          => Hash::make('Admin@12345'),
            'email_verified_at' => now(),
        ]);

        // ── Buat User Demo ─────────────────────────────────────
        User::create([
            'name'              => 'Demo User',
            'email'             => 'demo@clovera.studio',
            'password'          => Hash::make('Demo@12345'),
            'email_verified_at' => now(),
        ]);

        // ── Buat 10 User Acak Menggunakan Factory ──────────────
        User::factory()->count(10)->create();

        $this->command->info('✅ UserSeeder: Berhasil membuat 12 user.');
    }
}
