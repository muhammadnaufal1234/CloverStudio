{{--
    ============================================================
    VIEW — auth/login.blade.php
    ============================================================
    Halaman form login.

    Blade:
    @extends('layouts.guest') → gunakan layout guest
    @section('content')       → isi bagian @yield('content')

    ALUR:
    GET /login → LoginController::showForm() → view ini
    POST /login (submit) → LoginController::login()
    ============================================================
--}}
@extends('layouts.guest')

@section('title', 'Login')
@section('subtitle', 'Masuk ke akun Anda')

@section('content')
    {{-- Form Login --}}
    {{-- action="{{ route('login.post') }}" → POST ke /login --}}
    {{-- @csrf → wajib ada! Token CSRF untuk keamanan --}}
    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email</label>
            {{-- old('email') → isi ulang field jika validasi gagal --}}
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="admin@clovera.studio"
                autocomplete="email"
                autofocus
            >
            {{-- Tampilkan error validasi untuk field 'email' --}}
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
                placeholder="••••••••"
                autocomplete="current-password"
            >
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="form-group" style="display:flex; align-items:center; gap:.5rem;">
            <input id="remember" type="checkbox" name="remember">
            <label for="remember" style="margin:0; font-weight:400;">Ingat saya</label>
        </div>

        <button type="submit" class="btn-full">Masuk</button>
    </form>

    <div class="guest-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
@endsection
