{{--
    VIEW — auth/register.blade.php
    Register form — Green & White modern theme
--}}
@extends('admin.layouts.guest')

@section('title', 'Create Account')
@section('form_title', 'Create Account ✨')
@section('form_subtitle', 'Fill in your details to get started')

@section('content')

{{-- Flash Errors --}}
@if($errors->any())
<div class="auth-error mb-5 flex-col items-start gap-2">
    <div class="flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="font-semibold">Please fix the following errors:</span>
    </div>
    <ul class="list-disc list-inside text-xs mt-1 ml-6">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('register.post') }}" method="POST" class="space-y-4">
    @csrf

    {{-- Full Name --}}
    <div>
        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
        <div class="relative input-wrapper">
            <span class="input-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </span>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   placeholder="Budi Santoso" autocomplete="name" autofocus
                   class="auth-input @error('name') !border-red-400 @enderror" required>
        </div>
        @error('name')<p class="field-error"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $message }}</p>@enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
        <div class="relative input-wrapper">
            <span class="input-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </span>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   placeholder="budi@example.com" autocomplete="email"
                   class="auth-input @error('email') !border-red-400 @enderror" required>
        </div>
        @error('email')<p class="field-error"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $message }}</p>@enderror
    </div>

    {{-- Password --}}
    <div>
        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
        <div class="relative input-wrapper">
            <span class="input-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </span>
            <input id="password" type="password" name="password"
                   placeholder="Min. 8 characters" autocomplete="new-password"
                   class="auth-input pr-12 @error('password') !border-red-400 @enderror" required>
            <button type="button" id="toggle-password"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-green-600 transition">
                <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
            </button>
        </div>
        @error('password')<p class="field-error"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $message }}</p>@enderror
    </div>

    {{-- Confirm Password --}}
    <div>
        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password</label>
        <div class="relative input-wrapper">
            <span class="input-icon">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </span>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   placeholder="Re-enter your password" autocomplete="new-password"
                   class="auth-input" required>
        </div>
    </div>

    {{-- Terms --}}
    <div class="flex items-start gap-3 pt-1">
        <input type="checkbox" id="terms" name="terms"
               class="w-4 h-4 mt-0.5 rounded border-gray-300 cursor-pointer" required>
        <label for="terms" class="text-sm text-gray-500 cursor-pointer select-none">
            I agree to the
            <a href="#" class="text-green-700 hover:text-green-600 font-semibold">Terms of Service</a>
            and
            <a href="#" class="text-green-700 hover:text-green-600 font-semibold">Privacy Policy</a>
        </label>
    </div>

    {{-- Submit --}}
    <button type="submit" class="btn-auth">
        Create Account
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
    </button>
</form>

@endsection

@section('footer')
<p class="text-sm text-gray-400">
    Already have an account?
    <a href="{{ route('login') }}" class="text-green-700 hover:text-green-600 font-semibold transition">
        Sign in instead
    </a>
</p>
@endsection

@push('scripts')
<script>
    const toggleBtn = document.getElementById('toggle-password');
    const pwdInput  = document.getElementById('password');
    const eyeOpen   = document.getElementById('eye-open');
    const eyeClosed = document.getElementById('eye-closed');

    toggleBtn.addEventListener('click', () => {
        const isPassword = pwdInput.type === 'password';
        pwdInput.type = isPassword ? 'text' : 'password';
        eyeOpen.classList.toggle('hidden', isPassword);
        eyeClosed.classList.toggle('hidden', !isPassword);
    });
</script>
@endpush
