{{--
    ============================================================
    LAYOUT — layouts/app.blade.php (Layout Utama)
    ============================================================
    Ini adalah "master layout" untuk halaman yang membutuhkan
    navigasi (dashboard, manajemen user, dll.)

    Blade Directive yang digunakan:
    @yield('title')    → diisi child view dengan @section('title')
    @yield('content')  → diisi child view dengan @section('content')
    @stack('scripts')  → diisi child view dengan @push('scripts')

    ALUR BLADE:
    Child view (@extends) → Master Layout (@yield) → HTML Final
    ============================================================
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Vite: Kompilasi assets CSS & JS --}}
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #1e293b; }
        .navbar { background: #1e293b; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 1.25rem; font-weight: 700; text-decoration: none; }
        .navbar-nav a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; font-size: .875rem; }
        .navbar-nav a:hover { color: #fff; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; }
        .alert { padding: .75rem 1rem; border-radius: .5rem; margin-bottom: 1rem; font-size: .875rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .btn { display: inline-block; padding: .5rem 1.25rem; border-radius: .5rem; font-size: .875rem; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: .2s; }
        .btn-primary { background: #3b82f6; color: #fff; }
        .btn-primary:hover { background: #2563eb; }
        .btn-danger  { background: #ef4444; color: #fff; }
        .btn-danger:hover  { background: #dc2626; }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ── Navigasi ──────────────────────────────────────────── --}}
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            🎨 {{ config('app.name') }}
        </a>
        <div class="navbar-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('users.index') }}">Users</a>
            {{-- Logout Form (POST untuk keamanan CSRF) --}}
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" style="background:none; border:none; cursor:pointer; color:#94a3b8; font-size:.875rem; margin-left:1.5rem;">
                    Logout ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </nav>

    {{-- ── Konten Utama ─────────────────────────────────────── --}}
    <main class="container">

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        {{-- Child view mengisi bagian ini dengan @section('content') --}}
        @yield('content')

    </main>

    @stack('scripts')
</body>
</html>
