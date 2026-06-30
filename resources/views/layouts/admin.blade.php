{{--
    LAYOUT — layouts/admin.blade.php
    Filament-style Admin Panel Layout
    Sidebar putih/terang dengan navigasi modern, header breadcrumb, user avatar
--}}
@php
    $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        * { font-family: 'Inter', sans-serif; }
        html, body { height: 100%; }

        /* ── CSS Variables ── */
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #ffffff;
            --sidebar-border: #e5e7eb;
            --nav-hover: #f9fafb;
            --nav-active-bg: #f0fdf4;
            --nav-active-text: #15803d;
            --nav-active-border: #22c55e;
            --header-height: 56px;
            --accent: #22c55e;
        }

        /* ── Layout ── */
        .admin-wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
            background: #f9fafb;
        }

        /* ── Sidebar ── */
        .admin-sidebar {
            width: var(--sidebar-width);
            flex-shrink: 0;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 30;
        }

        .sidebar-logo {
            padding: 16px 16px 14px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(34,197,94,0.35);
        }

        .sidebar-logo-text {
            font-size: 15px;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.01em;
        }

        /* ── Navigation ── */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 8px;
            scrollbar-width: none;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; }

        .nav-section-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            padding: 10px 10px 6px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            color: #4b5563;
            text-decoration: none;
            transition: all 0.15s;
            margin-bottom: 1px;
            position: relative;
        }

        .admin-nav-link:hover {
            background: var(--nav-hover);
            color: #111827;
        }

        .admin-nav-link.active {
            background: var(--nav-active-bg);
            color: var(--nav-active-text);
            font-weight: 600;
        }

        .admin-nav-link svg {
            flex-shrink: 0;
            opacity: 0.7;
        }
        .admin-nav-link.active svg, .admin-nav-link:hover svg {
            opacity: 1;
        }

        .nav-badge {
            margin-left: auto;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 999px;
            min-width: 18px;
            text-align: center;
        }

        .nav-divider {
            height: 1px;
            background: var(--sidebar-border);
            margin: 8px 6px;
        }

        /* ── Sidebar User ── */
        .sidebar-user {
            padding: 12px;
            border-top: 1px solid var(--sidebar-border);
        }

        .sidebar-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #16a34a, #4ade80);
            color: white;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-email {
            font-size: 11px;
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ── Main Content ── */
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* ── Header ── */
        .admin-header {
            height: var(--header-height);
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            flex-shrink: 0;
            z-index: 20;
        }

        .header-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #6b7280;
        }

        .header-breadcrumb-sep {
            color: #d1d5db;
        }

        .header-breadcrumb-current {
            color: #111827;
            font-weight: 600;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.15s;
            position: relative;
        }

        .header-icon-btn:hover {
            background: #f9fafb;
            color: #111827;
        }

        .notif-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #ef4444;
            border: 1.5px solid white;
        }

        .header-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #16a34a, #4ade80);
            color: white;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid #e5e7eb;
            position: relative;
        }

        /* ── Logout Dropdown ── */
        .user-dropdown {
            position: relative;
        }

        .user-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            padding: 6px;
            min-width: 180px;
            z-index: 100;
        }

        .user-dropdown:hover .user-dropdown-menu,
        .user-dropdown-menu:hover {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 7px;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            transition: background 0.15s;
            text-decoration: none;
        }

        .dropdown-item:hover { background: #f9fafb; }
        .dropdown-item.danger { color: #ef4444; }
        .dropdown-item.danger:hover { background: #fef2f2; }

        .dropdown-divider {
            height: 1px;
            background: #f3f4f6;
            margin: 4px 0;
        }

        /* ── Page Content ── */
        .admin-content {
            flex: 1;
            overflow-y: auto;
            padding: 28px;
        }

        /* ── Page Header ── */
        .page-heading {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.02em;
            margin: 0 0 4px;
        }

        /* ── Card (override) ── */
        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: box-shadow 0.2s;
        }

        .card-hover:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            transform: translateY(-1px);
        }

        /* ── Flash Alert ── */
        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 16px;
            color: #15803d;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 16px;
            color: #dc2626;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
    </style>

    @stack('styles')
</head>
<body class="h-full bg-gray-50">

<div class="admin-wrapper">

    {{-- ═══════════════════════════════════════════
         SIDEBAR
         ═══════════════════════════════════════════ --}}
    <aside class="admin-sidebar">

        {{-- Logo --}}
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
            <div class="sidebar-logo-icon">
                {{ substr(config('app.name'), 0, 1) }}
            </div>
            <span class="sidebar-logo-text">{{ config('app.name') }}</span>
        </a>

        {{-- Navigation --}}
        <nav class="sidebar-nav">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               id="nav-dashboard">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            {{-- Content Section --}}
            <p class="nav-section-label">Content</p>

            <a href="{{ route('admin.portfolio.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}"
               id="nav-portfolio">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Portfolio
            </a>

            <a href="{{ route('admin.team.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.team.*') ? 'active' : '' }}"
               id="nav-team">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Team Members
            </a>

            <div class="nav-divider"></div>

            {{-- CRM Section --}}
            <p class="nav-section-label">CRM</p>

            <a href="{{ route('admin.contact.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}"
               id="nav-contact">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Contact Messages
                @if($unreadCount > 0)
                    <span class="nav-badge">{{ $unreadCount }}</span>
                @endif
            </a>

            <div class="nav-divider"></div>

            {{-- System Section --}}
            <p class="nav-section-label">System</p>

            <a href="{{ route('home') }}"
               class="admin-nav-link"
               target="_blank"
               id="nav-view-site">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                View Website
            </a>

        </nav>

        {{-- User Profile ── Bottom --}}
        <div class="sidebar-user">
            <div class="sidebar-user-card">
                <div class="sidebar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="sidebar-user-info">
                    <p class="sidebar-user-name">{{ auth()->user()->name }}</p>
                    <p class="sidebar-user-email">{{ auth()->user()->email }}</p>
                </div>
                {{-- Logout --}}
                <form action="{{ route('logout') }}" method="POST" class="ml-auto">
                    @csrf
                    <button type="submit"
                            title="Logout"
                            class="w-7 h-7 rounded-md flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    {{-- ═══════════════════════════════════════════
         MAIN CONTENT
         ═══════════════════════════════════════════ --}}
    <div class="admin-main">

        {{-- Header --}}
        <header class="admin-header">
            {{-- Breadcrumb --}}
            <div class="header-breadcrumb">
                <span>{{ config('app.name') }}</span>
                @if(View::hasSection('breadcrumb_parent'))
                    <span class="header-breadcrumb-sep">›</span>
                    <span>@yield('breadcrumb_parent')</span>
                @endif
                <span class="header-breadcrumb-sep">›</span>
                <span class="header-breadcrumb-current">@yield('page_title', 'Dashboard')</span>
            </div>

            {{-- Right Actions --}}
            <div class="header-right">
                {{-- Notification Bell --}}
                <div class="header-icon-btn" title="Notifications">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($unreadCount > 0)
                        <span class="notif-dot"></span>
                    @endif
                </div>

                {{-- User Avatar + Dropdown --}}
                <div class="user-dropdown">
                    <div class="header-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-dropdown-menu">
                        <div style="padding: 8px 10px 6px; border-bottom: 1px solid #f3f4f6; margin-bottom: 4px;">
                            <p style="font-size:13px; font-weight:600; color:#111827;">{{ auth()->user()->name }}</p>
                            <p style="font-size:11px; color:#6b7280;">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Dashboard
                        </a>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item danger w-full text-left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="admin-content">

            {{-- Page Heading --}}
            <div style="margin-bottom: 24px;">
                <h1 class="page-heading">@yield('page_title', 'Dashboard')</h1>
                @if(View::hasSection('page_subtitle'))
                    <p style="font-size:13px; color:#6b7280; margin: 4px 0 0;">@yield('page_subtitle')</p>
                @endif
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert-success">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>

</div>

@stack('scripts')
</body>
</html>
