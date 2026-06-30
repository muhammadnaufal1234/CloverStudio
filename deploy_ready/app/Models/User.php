<?php

/**
 * ============================================================
 * MODEL — User (app/Models/User.php)
 * ============================================================
 * Merepresentasikan tabel 'users' di database.
 * Menggunakan Eloquent ORM untuk interaksi dengan database.
 *
 * ALUR:
 *  Controller memanggil User::find(1)
 *    → Eloquent generate SQL: SELECT * FROM users WHERE id = 1
 *    → Mengembalikan instance Model User
 *    → Controller kirim ke View
 * ============================================================
 */

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database.
     * Jika tidak didefinisikan, Laravel otomatis gunakan 'users' (plural dari 'User').
     */
    protected $table = 'users';

    /**
     * Field yang boleh diisi secara massal (mass assignment).
     * Hanya field yang ada di sini yang bisa di-create()/update() sekaligus.
     * Ini adalah WHITELIST — lebih aman dari $guarded.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Field yang DISEMBUNYIKAN dari output array/JSON.
     * Password dan remember_token tidak akan tampil saat $user->toArray()
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Type casting — Laravel otomatis konversi tipe data.
     * 'email_verified_at' akan menjadi Carbon instance (objek tanggal).
     * 'password' otomatis di-hash saat di-set.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── RELATIONSHIPS (Contoh) ─────────────────────────────────
    // Jika user memiliki banyak posts:
    // public function posts(): HasMany
    // {
    //     return $this->hasMany(Post::class);
    // }
}
