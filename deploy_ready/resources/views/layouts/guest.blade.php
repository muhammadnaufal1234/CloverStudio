{{--
    ============================================================
    LAYOUT — layouts/guest.blade.php (Layout untuk Guest)
    ============================================================
    Layout modern untuk halaman login, register, dll
    ============================================================
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Welcome') — {{ config('app.name') }}</title>

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css'])

    @stack('styles')
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">

    {{-- =============================================================
         BACKGROUND DECORATION
         ============================================================= --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        {{-- Gradient Orbs --}}
        <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse-soft"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse-soft" style="animation-delay: 1s;"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse-soft" style="animation-delay: 2s;"></div>

        {{-- Grid Pattern --}}
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSA2MCAwIEwgMCAwIDAgNjAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzMzNDU1NiIgc3Ryb2tlLXdpZHRoPSIxIiBzdHJva2Utb3BhY2l0eT0iMC4xIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI2dyaWQpIi8+PC9zdmc+')] opacity-40"></div>
    </div>

    {{-- =============================================================
         MAIN CARD
         ============================================================= --}}
    <div class="relative min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">

            {{-- Logo & Header --}}
            <div class="text-center mb-8 animate-fade-in">
                <a href="/" class="inline-flex items-center gap-3 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-purple-500/30">
                        C
                    </div>
                </a>
                <h1 class="text-3xl font-bold text-white mb-2">{{ config('app.name') }}</h1>
                <p class="text-gray-400">@yield('subtitle', 'Welcome back!')</p>
            </div>

            {{-- Auth Card --}}
            <div class="card p-8 shadow-2xl border border-white/10 animate-fade-in" style="animation-delay: 200ms;">
                <div class="text-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">@yield('form_title', 'Sign in to your account')</h2>
                    <p class="text-sm text-gray-500 mt-1">@yield('form_subtitle', 'Enter your credentials to continue')</p>
                </div>

                @yield('content')
            </div>

            {{-- Footer --}}
            <div class="text-center mt-6 animate-fade-in" style="animation-delay: 400ms;">
                @yield('footer')
            </div>

        </div>
    </div>

    @stack('scripts')
</body>
</html>
