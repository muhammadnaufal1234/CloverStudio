{{--
    Layout utama untuk halaman publik
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css'])

    @stack('styles')
</head>
<body class="font-sans antialiased">

    {{-- Navigation --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                            {{ substr(config('app.name'), 0, 1) }}
                        </div>
                        <span class="font-bold text-xl text-gray-900">{{ config('app.name') }}</span>
                    </a>
                </div>

                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">Home</a>
                    <a href="{{ route('portfolio') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('portfolio*') ? 'text-blue-600' : '' }}">Portfolio</a>
                    <a href="{{ route('team') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('team') ? 'text-blue-600' : '' }}">Team</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('contact') ? 'text-blue-600' : '' }}">Contact</a>
                    <a href="{{ route('admin.login') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Admin Login
                    </a>
                </div>

                {{-- Mobile menu button --}}
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">Home</a>
                <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">Portfolio</a>
                <a href="{{ route('team') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">Team</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-100">Contact</a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Brand --}}
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                            {{ substr(config('app.name'), 0, 1) }}
                        </div>
                        <span class="font-bold text-xl">{{ config('app.name') }}</span>
                    </div>
                    <p class="text-gray-400 text-sm">Professional consulting services to help your business grow and succeed.</p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('portfolio') }}" class="hover:text-white transition">Portfolio</a></li>
                        <li><a href="{{ route('team') }}" class="hover:text-white transition">Our Team</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                {{-- Contact Info --}}
                <div>
                    <h3 class="font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>📧 info@cloverastudio.com</li>
                        <li>📱 +62 812 3456 7890</li>
                        <li>📍 Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
