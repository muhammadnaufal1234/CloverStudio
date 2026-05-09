<?php

/**
 * ============================================================
 * SEEDER — DatabaseSeeder (Master Seeder)
 * ============================================================
 * DatabaseSeeder adalah entry point untuk semua seeder.
 * Saat menjalankan 'php artisan db:seed', file ini yang
 * pertama kali dipanggil.
 *
 * Jalankan: php artisan db:seed
 *           php artisan migrate:fresh --seed
 * ============================================================
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Panggil semua seeder yang dibutuhkan secara berurutan.
     */
    public function run(): void
    {
        // ── Urutan pemanggilan penting! ────────────────────────
        // Seeder yang datanya dibutuhkan seeder lain harus duluan.
        $this->call([
            UserSeeder::class,    // Harus pertama (data auth dasar)
            // RoleSeeder::class,    // Contoh: seeder lainnya
            // CategorySeeder::class,
        ]);
    }
}
