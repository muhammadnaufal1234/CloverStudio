{{--
    LAYOUT — Admin Panel Layout
    Filament-style Admin Panel Layout
    Sidebar putih/terang dengan navigasi modern, header breadcrumb, user avatar
    File: resources/admin/layouts/app.blade.php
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

    @vite(['resources/admin/css/app.css'])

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