{{--
    ============================================================
    VIEW — users/create.blade.php (Form Tambah User)
    ============================================================
    Form untuk menambah user baru.

    ALUR:
    GET /users/create → UserController::create() → view ini
    POST /users (submit) → UserController::store()
      → UserRequest validasi → UserService::createUser() → DB
      → Redirect ke users.index dengan flash 'success'
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')

    {{-- Breadcrumb --}}
    <div style="margin-bottom:1.5rem; font-size:.875rem; color:#64748b;">
        <a href="{{ route('users.index') }}" style="color:#3b82f6; text-decoration:none;">Users</a>
        <span style="margin:0 .5rem;">›</span>
        <span>Tambah Baru</span>
    </div>

    <div style="background:#fff; border-radius:.75rem; padding:2rem; box-shadow:0 1px 4px rgba(0,0,0,.08); max-width:600px;">
        <h1 style="font-size:1.25rem; font-weight:700; margin-bottom:1.5rem;">Tambah User Baru</h1>

        {{-- action → POST ke /users (UserController::store()) --}}
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            {{-- Nama --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Nama Lengkap <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Budi Santoso"
                       style="width:100%; padding:.625rem .875rem; border:1px solid {{ $errors->has('name') ? '#ef4444' : '#d1d5db' }}; border-radius:.5rem; font-size:.875rem;">
                @error('name')
                    <p style="color:#ef4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Email <span style="color:#ef4444;">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="budi@example.com"
                       style="width:100%; padding:.625rem .875rem; border:1px solid {{ $errors->has('email') ? '#ef4444' : '#d1d5db' }}; border-radius:.5rem; font-size:.875rem;">
                @error('email')
                    <p style="color:#ef4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Password <span style="color:#ef4444;">*</span>
                </label>
                <input type="password" name="password" placeholder="Min. 8 karakter"
                       style="width:100%; padding:.625rem .875rem; border:1px solid {{ $errors->has('password') ? '#ef4444' : '#d1d5db' }}; border-radius:.5rem; font-size:.875rem;">
                @error('password')
                    <p style="color:#ef4444; font-size:.75rem; margin-top:.25rem;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div style="margin-bottom:1.75rem;">
                <label style="display:block; font-size:.875rem; font-weight:500; margin-bottom:.4rem; color:#374151;">
                    Konfirmasi Password <span style="color:#ef4444;">*</span>
                </label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password"
                       style="width:100%; padding:.625rem .875rem; border:1px solid #d1d5db; border-radius:.5rem; font-size:.875rem;">
            </div>

            {{-- Action Buttons --}}
            <div style="display:flex; gap:1rem;">
                <button type="submit" class="btn btn-primary">Simpan User</button>
                <a href="{{ route('users.index') }}" class="btn" style="background:#f1f5f9; color:#475569;">Batal</a>
            </div>
        </form>
    </div>

@endsection
