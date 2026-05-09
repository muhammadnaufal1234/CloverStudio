<?php

/**
 * ============================================================
 * MIGRATION — Create Sessions Table
 * ============================================================
 * Tabel ini digunakan ketika SESSION_DRIVER=database di .env.
 * Laravel akan menyimpan session user di tabel ini,
 * bukan di file system.
 *
 * Jalankan: php artisan session:table
 *           php artisan migrate
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel sessions di database.
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();          // Session ID (unik)
            $table->foreignId('user_id')->nullable()->index(); // Link ke user (nullable untuk guest)
            $table->string('ip_address', 45)->nullable();  // IPv4/IPv6 address
            $table->text('user_agent')->nullable();    // Browser info
            $table->longText('payload');               // Data session terenkripsi
            $table->integer('last_activity')->index(); // Unix timestamp terakhir aktif
        });
    }

    /**
     * Hapus tabel sessions.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
