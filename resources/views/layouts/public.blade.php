{{--
    Layout utama untuk halaman publik — Green & White Modern Theme
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Professional consulting services to help your business grow and succeed.')">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css'])

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f0fdf4; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #22c55e, #16a34a); border-radius: 99px; }

        /* ── Navbar ── */
        .navbar {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(22,163,74,0.1);
            transition: all 0.3s ease;
        }
        .navbar.scrolled {
            background: rgba(255,255,255,0.97);
            box-shadow: 0 4px 24px rgba(22,163,74,0.08);
        }
        .nav-item {
            position: relative;
            color: #374151;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.35rem 0;
            transition: color 0.2s;
        }
        .nav-item::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: linear-gradient(90deg, #16a34a, #22c55e);
            border-radius: 99px;
            transition: width 0.3s ease;
        }
        .nav-item:hover, .nav-item.active { color: #16a34a; }
        .nav-item:hover::after, .nav-item.active::after { width: 100%; }

        .btn-nav {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            padding: 0.5rem 1.25rem;
            border-radius: 99px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.25s;
            box-shadow: 0 4px 14px rgba(34,197,94,0.35);
        }
        .btn-nav:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(34,197,94,0.45);
        }

        /* ── Mobile menu ── */
        #mobile-menu {
            transform: translateY(-8px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s ease;
        }
        #mobile-menu.open {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        /* ── Footer ── */
        .footer-gradient {
            background: linear-gradient(160deg, #064e3b 0%, #052e16 100%);
        }

        /* ── Fade-in on scroll ── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    @stack('styles')
</head>
<body class="bg-white text-gray-800 antialiased">

    {{-- ═══════════════════════════════════════ Navigation ═══════════════════════════════════════ --}}
    <nav class="navbar sticky top-0 z-50" id="main-navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-base shadow-lg shadow-green-500/30"
                         style="background: linear-gradient(135deg,#16a34a,#22c55e)">
                        {{ substr(config('app.name'), 0, 1) }}
                    </div>
                    <span class="font-bold text-lg text-gray-900 group-hover:text-green-700 transition">
                        {{ config('app.name') }}
                    </span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}"      class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('portfolio') }}" class="nav-item {{ request()->routeIs('portfolio*') ? 'active' : '' }}">Portfolio</a>
                    <a href="{{ route('team') }}"      class="nav-item {{ request()->routeIs('team') ? 'active' : '' }}">Team</a>
                    <a href="{{ route('contact') }}"   class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>

                </div>

                {{-- Mobile hamburger --}}
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-green-50 transition" aria-label="Toggle menu">
                    <svg id="icon-open"  class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="icon-close" class="w-6 h-6 text-gray-600 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="md:hidden border-t border-green-100">
            <div class="px-4 pt-3 pb-5 space-y-1 bg-white/95 backdrop-blur">
                <a href="{{ route('home') }}"      class="block px-4 py-2.5 rounded-xl text-gray-700 font-medium hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('home') ? 'bg-green-50 text-green-700' : '' }}">Home</a>
                <a href="{{ route('portfolio') }}" class="block px-4 py-2.5 rounded-xl text-gray-700 font-medium hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('portfolio*') ? 'bg-green-50 text-green-700' : '' }}">Portfolio</a>
                <a href="{{ route('team') }}"      class="block px-4 py-2.5 rounded-xl text-gray-700 font-medium hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('team') ? 'bg-green-50 text-green-700' : '' }}">Team</a>
                <a href="{{ route('contact') }}"   class="block px-4 py-2.5 rounded-xl text-gray-700 font-medium hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('contact') ? 'bg-green-50 text-green-700' : '' }}">Contact</a>

            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════ Footer ═══════════════════════════════════════ --}}
    <footer class="footer-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

                {{-- Brand --}}
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-black text-lg"
                             style="background:linear-gradient(135deg,#22c55e,#4ade80)">
                            {{ substr(config('app.name'), 0, 1) }}
                        </div>
                        <span class="font-bold text-xl">{{ config('app.name') }}</span>
                    </div>
                    <p class="text-green-200/70 text-sm leading-relaxed max-w-sm">
                        Professional consulting services designed to help your business grow, innovate, and succeed in a competitive market.
                    </p>
                    {{-- Social --}}
                    <div class="flex gap-3 mt-6">
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-green-500/30 flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557a9.83 9.83 0 01-2.828.775 4.932 4.932 0 002.165-2.724 9.864 9.864 0 01-3.127 1.195 4.916 4.916 0 00-8.384 4.482A13.944 13.944 0 011.64 3.161a4.916 4.916 0 001.523 6.574 4.903 4.903 0 01-2.229-.616v.061a4.918 4.918 0 003.946 4.827 4.936 4.936 0 01-2.224.085 4.918 4.918 0 004.6 3.417A9.867 9.867 0 010 19.54a13.94 13.94 0 007.548 2.212c9.057 0 14.01-7.503 14.01-14.01 0-.213-.005-.425-.014-.636A10.012 10.012 0 0024 4.557z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-green-500/30 flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-green-500/30 flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="font-bold text-sm uppercase tracking-widest text-green-400 mb-5">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}"      class="text-green-100/70 hover:text-white text-sm transition">Home</a></li>
                        <li><a href="{{ route('portfolio') }}" class="text-green-100/70 hover:text-white text-sm transition">Portfolio</a></li>
                        <li><a href="{{ route('team') }}"      class="text-green-100/70 hover:text-white text-sm transition">Our Team</a></li>
                        <li><a href="{{ route('contact') }}"   class="text-green-100/70 hover:text-white text-sm transition">Contact</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="font-bold text-sm uppercase tracking-widest text-green-400 mb-5">Contact Us</h4>
                    <ul class="space-y-3 text-sm text-green-100/70">
                        <li class="flex items-center gap-2">
                            <span class="text-green-400">✉</span> info@cloverastudio.com
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-green-400">📱</span> +62 812 3456 7890
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-green-400">📍</span> Jakarta, Indonesia
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-green-200/50">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                <p>Built with ❤ for excellence</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('main-navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 10);
        });

        // Mobile menu toggle
        const btn   = document.getElementById('mobile-menu-btn');
        const menu  = document.getElementById('mobile-menu');
        const open  = document.getElementById('icon-open');
        const close = document.getElementById('icon-close');
        btn.addEventListener('click', () => {
            menu.classList.toggle('open');
            open.classList.toggle('hidden');
            close.classList.toggle('hidden');
        });

        // Reveal on scroll
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        reveals.forEach(el => observer.observe(el));
    </script>

    @stack('scripts')
</body>
</html>
