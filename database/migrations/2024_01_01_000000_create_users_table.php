<?php

/**
 * ============================================================
 * MIGRATION — Create Users Table
 * ============================================================
 * Migration adalah "version control" untuk database schema.
 * Setiap migration mendefinisikan perubahan struktur tabel.
 *
 * Jalankan: php artisan migrate
 * Rollback:  php artisan migrate:rollback
 *
 * ALUR:
 *  php artisan migrate
 *    → Baca semua file migration di /database/migrations/
 *    → Jalankan method up() secara berurutan
 *    → Catat di tabel 'migrations' agar tidak diulang
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration — buat tabel 'users'.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                           // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->string('name');                 // VARCHAR(255) NOT NULL
            $table->string('email')->unique();      // VARCHAR(255) UNIQUE NOT NULL
            $table->timestamp('email_verified_at')->nullable(); // Untuk email verification
            $table->string('password');             // Hashed password
            $table->rememberToken();               // VARCHAR(100) untuk "Remember Me"
            $table->timestamps();                   // created_at & updated_at
        });

        // Tabel password reset tokens
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Rollback migration — hapus tabel 'users'.
     * Dipanggil saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
