{{--
    ============================================================
    VIEW — users/edit.blade.php (Form Edit User)
    ============================================================
    Form untuk mengedit data user yang sudah ada.

    Perbedaan dengan create.blade.php:
    1. action → PUT ke /users/{user} (bukan POST)
    2. @method('PUT') → spoofing method HTTP
    3. Value field diisi dari data $user yang sudah ada
    4. Password opsional (biarkan kosong = tidak berubah)

    ALUR:
    GET /users/{user}/edit → UserController::edit($user) → view ini
    PUT /users/{user} (submit) → UserController::update($user)
      → UserRequest validasi → UserService::updateUser() → DB
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <div style="margin-bottom:1.5rem; font-size:.875rem; color:#64748b;">
        <a href="{{ route('users.index') }}" style="color:#3b82f6; text-decoration:none;">Users</a>
        <span style="margin:0 .5rem;">›</span>
        <span>Edit: {{ $user->name }}</span>
    </div>

    <div style="background:#fff; border-radius:.75rem; padding:2rem; box-shadow:0 1px 4px rgba(0,0,0,.08); max-width:600px;">
        <h1 style="font-size:1.25rem; font-weight:700; margin-bottom:1.5rem;">Edit User</h1>

        {{-- Gunakan @method('PUT') karena HTML hanya support GET & POST --}}
        {{-- Laravel akan membaca _method=PUT dan memprosesnya sebagai PUT request --}}
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Nama Lengkap <span style="color:#ef4444;">*</span>
                </label>
                {{-- old('name', $user->name) → gunakan input lama jika ada, fallback ke data DB --}}
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       style="width:100%; padding:.625rem .875rem; border:1px solid #d1d5db; border-radius:.5rem; font-size:.875rem;">
                @error('name')
                    <p style="color:#ef4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Email <span style="color:#ef4444;">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       style="width:100%; padding:.625rem .875rem; border:1px solid #d1d5db; border-radius:.5rem; font-size:.875rem;">
                @error('email')
                    <p style="color:#ef4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password (Opsional saat Edit) --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Password Baru
                    <span style="font-weight:400; color:#94a3b8;">(kosongkan jika tidak ingin mengubah)</span>
                </label>
                <input type="password" name="password" placeholder="••••••••"
                       style="width:100%; padding:.625rem .875rem; border:1px solid #d1d5db; border-radius:.5rem; font-size:.875rem;">
                @error('password')
                    <p style="color:#ef4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div style="margin-bottom:1.75rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                       style="width:100%; padding:.625rem .875rem; border:1px solid #d1d5db; border-radius:.5rem; font-size:.875rem;">
            </div>

            <div style="display:flex; gap:1rem;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('users.index') }}" class="btn" style="background:#f1f5f9; color:#475569;">Batal</a>
            </div>
        </form>
    </div>

@endsection
