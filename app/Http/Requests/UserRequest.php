<?php

/**
 * ============================================================
 * FORM REQUEST — UserRequest
 * ============================================================
 * Validasi untuk operasi Create dan Update User.
 * Digunakan oleh UserController::store() dan ::update().
 *
 * ALUR:
 *  POST/PUT /users → UserRequest::authorize() → UserRequest::rules()
 *    ├── Gagal  → redirect + flash validation errors
 *    └── Sukses → UserController::store() / ::update() dieksekusi
 * ============================================================
 */

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    /**
     * Hanya user yang sudah login yang boleh membuat request ini.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi yang berbeda untuk CREATE vs UPDATE.
     * $this->isMethod('PUT') = operasi update (ignore unique email milik sendiri).
     */
    public function rules(): array
    {
        // Ambil ID user yang sedang diedit (untuk update)
        $userId = $this->route('user')?->id;

        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],

            // Email harus unik, kecuali email milik user yang sedang diedit
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],

            // Password hanya wajib saat CREATE, opsional saat UPDATE
            'password' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'confirmed',
                Password::defaults(),
            ],
        ];
    }

    /**
     * Pesan error kustom dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required'     => 'Nama wajib diisi.',
            'name.min'          => 'Nama minimal 2 karakter.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ];
    }
}
