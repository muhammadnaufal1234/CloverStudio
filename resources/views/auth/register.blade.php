{{--
    ============================================================
    VIEW — auth/register.blade.php
    ============================================================
    Halaman form registrasi user baru.

    ALUR:
    GET /register → RegisterController::showForm() → view ini
    POST /register (submit) → RegisterController::register()
      → Validasi → Buat User → Auto Login → Redirect Dashboard
    ============================================================
--}}
@extends('layouts.guest')

@section('title', 'Daftar')
@section('subtitle', 'Buat akun baru')

@section('content')
    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Budi Santoso"
                autocomplete="name"
                autofocus
            >
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="budi@example.com"
                autocomplete="email"
            >
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Min. 8 karakter"
                autocomplete="new-password"
            >
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password"
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn-full">Daftar</button>
    </form>

    <div class="guest-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </div>
@endsection
