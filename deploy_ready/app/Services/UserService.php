<?php

/**
 * ============================================================
 * SERVICE — UserService (app/Services/UserService.php)
 * ============================================================
 * Service Layer memisahkan business logic dari Controller.
 * Controller hanya mengatur HTTP (input/output),
 * sedangkan Service mengurus logika bisnis yang kompleks.
 *
 * Prinsip: Single Responsibility Principle (SRP)
 *
 * ALUR:
 *  UserController::store()
 *    → UserService::createUser($data)
 *      → Proses business logic (hash password, kirim email, dll.)
 *      → User::create($data) → Database
 * ============================================================
 */

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Buat user baru.
     * Menangani: hash password, pemrosesan data sebelum simpan.
     */
    public function createUser(array $data): User
    {
        // Hash password sebelum disimpan ke database
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return User::create($data);
    }

    /**
     * Update data user yang sudah ada.
     * Password hanya di-update jika diberikan (opsional saat edit).
     */
    public function updateUser(User $user, array $data): User
    {
        // Hash password baru hanya jika diisi
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            // Hapus key password agar tidak overwrite dengan null
            unset($data['password']);
        }

        $user->update($data);

        return $user->fresh(); // Return model terbaru dari DB
    }

    /**
     * Hapus user (dengan berbagai pengecekan jika diperlukan).
     */
    public function deleteUser(User $user): bool
    {
        return $user->delete();
    }
}
