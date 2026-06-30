{{--
    ============================================================
    VIEW — auth/register.blade.php
    ============================================================
    Halaman Registrasi dengan desain modern
    ============================================================
--}}
@extends('layouts.guest')

@section('title', 'Register')
@section('subtitle', 'Create your account')
@section('form_title', 'Get Started')
@section('form_subtitle', 'Fill in your details to create a new account')

@section('content')

{{-- Flash Error Message --}}
@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
        <div class="flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-medium">Please fix the following errors:</p>
                <ul class="mt-1 list-disc list-inside text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<form action="{{ route('register.post') }}" method="POST" class="space-y-5">
    @csrf

    {{-- Full Name --}}
    <div class="form-group">
        <label for="name" class="label">Full Name</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Budi Santoso"
                autocomplete="name"
                autofocus
                class="input pl-12"
                required
            >
        </div>
        @error('name')
            <p class="form-error flex items-center gap-1 mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Email --}}
    <div class="form-group">
        <label for="email" class="label">Email Address</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="budi@example.com"
                autocomplete="email"
                class="input pl-12"
                required
            >
        </div>
        @error('email')
            <p class="form-error flex items-center gap-1 mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Password --}}
    <div class="form-group">
        <label for="password" class="label">Password</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Min. 8 characters"
                autocomplete="new-password"
                class="input pl-12"
                required
            >
        </div>
        @error('password')
            <p class="form-error flex items-center gap-1 mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Confirm Password --}}
    <div class="form-group">
        <label for="password_confirmation" class="label">Confirm Password</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Re-enter your password"
                autocomplete="new-password"
                class="input pl-12"
                required
            >
        </div>
    </div>

    {{-- Terms Checkbox --}}
    <div class="flex items-start gap-3">
        <input type="checkbox" id="terms" name="terms" class="w-4 h-4 mt-1 rounded border-gray-300 text-blue-500 focus:ring-blue-500" required>
        <label for="terms" class="text-sm text-gray-600">
            I agree to the
            <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Terms of Service</a>
            and
            <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Privacy Policy</a>
        </label>
    </div>

    {{-- Submit Button --}}
    <button type="submit" class="btn btn-primary w-full py-3 text-base shadow-lg shadow-blue-500/30">
        Create Account
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
    </button>

</form>

@endsection

@section('footer')
<p class="text-gray-400 text-sm">
    Already have an account?
    <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors">
        Sign in instead
    </a>
</p>
@endsection
