{{--
    ============================================================
    LAYOUT — layouts/guest.blade.php (Layout untuk Guest)
    ============================================================
    Layout minimalis untuk halaman yang tidak memerlukan navbar:
    - Login
    - Register
    - Forgot Password
    ============================================================
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Welcome') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .guest-card {
            background: #fff;
            border-radius: 1rem;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .guest-header { text-align: center; margin-bottom: 2rem; }
        .guest-header h1 { font-size: 1.75rem; font-weight: 700; color: #1e293b; }
        .guest-header p  { color: #64748b; font-size: .875rem; margin-top: .5rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; font-size: .875rem; font-weight: 500; color: #374151; margin-bottom: .4rem; }
        .form-group input {
            width: 100%; padding: .625rem .875rem;
            border: 1px solid #d1d5db; border-radius: .5rem;
            font-size: .875rem; transition: .2s;
        }
        .form-group input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.15); }
        .form-error { color: #ef4444; font-size: .75rem; margin-top: .25rem; }
        .btn-full { width: 100%; padding: .75rem; background: #1e293b; color: #fff;
                    border: none; border-radius: .5rem; font-size: .875rem; font-weight: 600;
                    cursor: pointer; transition: .2s; }
        .btn-full:hover { background: #334155; }
        .guest-footer { text-align: center; margin-top: 1.5rem; font-size: .8rem; color: #64748b; }
        .guest-footer a { color: #3b82f6; text-decoration: none; }
    </style>

    @stack('styles')
</head>
<body>
    <div class="guest-card">
        <div class="guest-header">
            <h1>🎨 {{ config('app.name') }}</h1>
            <p>@yield('subtitle', 'Selamat datang kembali')</p>
        </div>

        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
