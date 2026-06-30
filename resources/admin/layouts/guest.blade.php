{{--
    LAYOUT — layouts/guest.blade.php
    Green & White Split-screen modern auth layout
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body { margin: 0; padding: 0; min-height: 100vh; overflow-x: hidden; }

        /* ── Left panel ── */
        .auth-left {
            background: linear-gradient(160deg, #052e16 0%, #064e3b 45%, #047857 100%);
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2322c55e' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            pointer-events: none;
        }

        /* ── Feature list ── */
        .feature-item {
            display: flex; align-items: flex-start; gap: 0.875rem;
            padding: 1rem 1.25rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            transition: background 0.25s;
        }
        .feature-item:hover { background: rgba(255,255,255,0.1); }
        .feature-icon {
            width: 36px; height: 36px; flex-shrink: 0;
            border-radius: 10px;
            background: rgba(34,197,94,0.25);
            display: flex; align-items: center; justify-content: center;
        }

        /* ── Right panel — form ── */
        .auth-right { background: #fff; }

        /* ── Form inputs ── */
        .auth-input {
            width: 100%; box-sizing: border-box;
            padding: 0.875rem 1rem 0.875rem 2.875rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.9rem;
            color: #1f2937;
            background: #fafafa;
            outline: none;
            transition: all 0.2s;
        }
        .auth-input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34,197,94,0.1);
            background: #fff;
        }
        .auth-input::placeholder { color: #9ca3af; }
        .input-icon {
            position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%);
            color: #9ca3af; pointer-events: none;
            transition: color 0.2s;
        }
        .input-wrapper:focus-within .input-icon { color: #22c55e; }

        /* ── Submit button ── */
        .btn-auth {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            border: none; border-radius: 12px;
            font-size: 1rem; font-weight: 700;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            transition: all 0.25s;
            box-shadow: 0 8px 24px rgba(34,197,94,0.35);
        }
        .btn-auth:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(34,197,94,0.45); }
        .btn-auth:active { transform: translateY(0); }

        /* ── Checkbox ── */
        input[type="checkbox"]:checked { accent-color: #16a34a; }

        /* ── Divider ── */
        .divider { position: relative; text-align: center; margin: 1.25rem 0; }
        .divider::before {
            content: ''; position: absolute;
            top: 50%; left: 0; right: 0; height: 1px;
            background: #e5e7eb;
        }
        .divider span {
            position: relative; display: inline-block;
            padding: 0 1rem; background: #fff;
            font-size: 0.8rem; color: #9ca3af;
        }

        /* ── Social buttons ── */
        .btn-social {
            display: flex; align-items: center; justify-content: center; gap: 0.625rem;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.875rem; font-weight: 600;
            color: #374151;
            background: #fff;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-social:hover { border-color: #22c55e; color: #16a34a; background: #f0fdf4; }

        /* ── Error ── */
        .auth-error {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 10px; padding: 0.75rem 1rem;
            color: #dc2626; font-size: 0.85rem;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .field-error { color: #ef4444; font-size: 0.78rem; margin-top: 0.35rem; display: flex; align-items: center; gap: 0.25rem; }

        /* ── Fade-in ── */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeSlideUp 0.5s ease forwards; }
        .fade-up-1 { animation-delay: 0.1s; opacity: 0; }
        .fade-up-2 { animation-delay: 0.2s; opacity: 0; }
        .fade-up-3 { animation-delay: 0.3s; opacity: 0; }
    </style>

    @stack('styles')
</head>
<body>
<div class="flex min-h-screen">

    {{-- ══════════════════════════════════════════════
         LEFT PANEL — Branding & Info
         ══════════════════════════════════════════════ --}}
    <div class="auth-left hidden lg:flex lg:w-1/2 flex-col justify-between p-12 text-white relative">
        {{-- Orbs --}}
        <div class="orb w-80 h-80 bg-green-400/25 top-[-60px] right-[-60px]"></div>
        <div class="orb w-60 h-60 bg-emerald-300/20 bottom-[-40px] left-[-40px]"></div>
        <div class="orb w-40 h-40 bg-teal-400/15 top-1/2 left-1/3"></div>

        {{-- Logo --}}
        <div class="relative">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-xl shadow-black/30"
                     style="background:linear-gradient(135deg,#22c55e,#4ade80)">
                    {{ substr(config('app.name'), 0, 1) }}
                </div>
                <span class="font-bold text-xl">{{ config('app.name') }}</span>
            </a>
        </div>

        {{-- Center content --}}
        <div class="relative">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold mb-6"
                 style="background:rgba(34,197,94,0.2); border:1px solid rgba(34,197,94,0.35); color:#86efac">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                Admin Control Panel
            </div>
            <h1 class="text-4xl lg:text-5xl font-black leading-[1.1] mb-5">
                Manage Your<br>
                <span style="background:linear-gradient(90deg,#4ade80,#86efac,#a7f3d0); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">
                    Studio
                </span><br>
                With Ease
            </h1>
            <p class="text-green-100/70 leading-relaxed max-w-sm mb-10">
                Access your dashboard to manage portfolios, team members, and client messages from one central place.
            </p>

            {{-- Feature list --}}
            <div class="space-y-3">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Portfolio Manager</p>
                        <p class="text-xs text-green-200/60 mt-0.5">Add, edit, and showcase your projects</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Team Management</p>
                        <p class="text-xs text-green-200/60 mt-0.5">Manage your team profiles and roles</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Contact Messages</p>
                        <p class="text-xs text-green-200/60 mt-0.5">View and reply to client inquiries</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom --}}
        <div class="relative">
            <p class="text-green-200/40 text-xs">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         RIGHT PANEL — Auth Form
         ══════════════════════════════════════════════ --}}
    <div class="auth-right w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10 lg:p-16">
        <div class="w-full max-w-md">

            {{-- Mobile logo --}}
            <div class="flex items-center justify-center gap-3 mb-8 lg:hidden">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-black text-lg shadow-lg shadow-green-500/30"
                     style="background:linear-gradient(135deg,#16a34a,#22c55e)">
                    {{ substr(config('app.name'), 0, 1) }}
                </div>
                <span class="font-bold text-lg text-gray-900">{{ config('app.name') }}</span>
            </div>

            {{-- Header --}}
            <div class="mb-8 fade-up">
                <h2 class="text-3xl font-black text-gray-900 mb-2">@yield('form_title', 'Welcome Back')</h2>
                <p class="text-gray-400 text-sm">@yield('form_subtitle', 'Sign in to access your account')</p>
            </div>

            {{-- Form Content --}}
            <div class="fade-up fade-up-1">
                @yield('content')
            </div>

            {{-- Footer links --}}
            <div class="text-center mt-8 fade-up fade-up-2">
                @yield('footer')
            </div>

            {{-- Back to site --}}
            <div class="text-center mt-4 fade-up fade-up-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-400 hover:text-green-700 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Website
                </a>
            </div>
        </div>
    </div>

</div>

@stack('scripts')
</body>
</html>
