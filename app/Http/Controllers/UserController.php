<?php

/**
 * ============================================================
 * CONTROLLER — UserController (RESTful Resource)
 * ============================================================
 * Menangani operasi CRUD (Create, Read, Update, Delete) untuk User.
 * Mengikuti konvensi RESTful Laravel Resource Controller.
 *
 * Didaftarkan di routes/web.php dengan: Route::resource('users', UserController::class)
 *
 * Method yang tersedia:
 *  index()   → GET  /users          → daftar semua user
 *  create()  → GET  /users/create   → form tambah user
 *  store()   → POST /users          → simpan user baru
 *  show()    → GET  /users/{user}   → detail user
 *  edit()    → GET  /users/{user}/edit → form edit user
 *  update()  → PUT  /users/{user}   → simpan perubahan
 *  destroy() → DELETE /users/{user} → hapus user
 * ============================================================
 */

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    // Inject UserService melalui Constructor Injection
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Tampilkan daftar semua user.
     * VIEW: resources/views/users/index.blade.php
     */
    public function index(): View
    {
        // Pagination: tampilkan 10 user per halaman
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Tampilkan form untuk menambah user baru.
     * VIEW: resources/views/users/create.blade.php
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Simpan user baru ke database.
     * UserRequest otomatis memvalidasi input sebelum masuk sini.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        // Delegate ke Service Layer untuk business logic
        $this->userService->createUser($request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail satu user.
     * Route model binding: Laravel otomatis inject User berdasarkan {user} di URL
     */
    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    /**
     * Tampilkan form untuk mengedit user.
     * VIEW: resources/views/users/edit.blade.php
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Simpan perubahan data user ke database.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->userService->updateUser($user, $request->validated());

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Hapus user dari database.
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
