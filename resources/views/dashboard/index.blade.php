{{--
    ============================================================
    VIEW — dashboard/index.blade.php
    ============================================================
    Halaman Dashboard dengan statistik visual yang menarik
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Overview & Statistics')

@section('content')

{{-- =============================================================
     STATS CARDS
     ============================================================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    {{-- Card 1: Total Users --}}
    <div class="card p-6 card-hover animate-fade-in" style="animation-delay: 100ms;">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Users</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $totalUsers }}</h3>
                <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                    +12% from last month
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4">
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" style="width: 75%;"></div>
            </div>
        </div>
    </div>

    {{-- Card 2: Active Sessions --}}
    <div class="card p-6 card-hover animate-fade-in" style="animation-delay: 200ms;">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Active Sessions</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $activeSessions ?? 1 }}</h3>
                <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    Live now
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728m-9.9-2.829a5 5 0 010-7.07m7.072 0a5 5 0 010 7.07M13 12a1 1 0 11-2 0 1 1 0 012 0z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
            <div class="flex -space-x-2">
                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 border-2 border-white"></div>
                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 border-2 border-white"></div>
                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-pink-400 to-pink-600 border-2 border-white"></div>
            </div>
            <span class="text-xs text-gray-500">3 online</span>
        </div>
    </div>

    {{-- Card 3: Projects --}}
    <div class="card p-6 card-hover animate-fade-in" style="animation-delay: 300ms;">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Projects</p>
                <h3 class="text-3xl font-bold text-gray-900">24</h3>
                <p class="text-xs text-amber-600 mt-2 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    4 completed
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex gap-1">
                <div class="flex-1 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-xs font-medium text-blue-700">F</div>
                <div class="flex-1 h-8 bg-purple-100 rounded-lg flex items-center justify-center text-xs font-medium text-purple-700">D</div>
                <div class="flex-1 h-8 bg-emerald-100 rounded-lg flex items-center justify-center text-xs font-medium text-emerald-700">S</div>
                <div class="flex-1 h-8 bg-pink-100 rounded-lg flex items-center justify-center text-xs font-medium text-pink-700">M</div>
            </div>
        </div>
    </div>

    {{-- Card 4: Disk Usage --}}
    <div class="card p-6 card-hover animate-fade-in" style="animation-delay: 400ms;">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Disk Usage</p>
                <h3 class="text-3xl font-bold text-gray-900">67%</h3>
                <p class="text-xs text-gray-500 mt-2">
                    13.4 GB / 20 GB
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                </svg>
            </div>
        </div>
        <div class="mt-4">
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-rose-400 to-rose-600 rounded-full" style="width: 67%;"></div>
            </div>
        </div>
    </div>

</div>

{{-- =============================================================
     MAIN CONTENT GRID
     ============================================================= --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- =============================================================
         RECENT USERS TABLE
         ============================================================= --}}
    <div class="lg:col-span-2">
        <div class="card animate-fade-in" style="animation-delay: 500ms;">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Recent Users</h2>
                        <p class="text-sm text-gray-500 mt-1">Latest registered members</p>
                    </div>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary text-sm">
                        View All
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="table-container border-0 rounded-none">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Joined</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $index => $user)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar avatar-sm">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <span class="font-medium">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-gray-500">{{ $user->email }}</td>
                                <td class="text-gray-500">{{ $user->created_at->diffForHumans() }}</td>
                                <td>
                                    <span class="badge badge-success">Active</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    No users found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- =============================================================
         QUICK ACTIONS & INFO
         ============================================================= --}}
    <div class="space-y-6">

        {{-- Quick Actions --}}
        <div class="card p-6 animate-fade-in" style="animation-delay: 600ms;">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('users.create') }}" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 transition-colors group">
                    <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-blue-700">Add New User</p>
                        <p class="text-xs text-gray-500">Create a new account</p>
                    </div>
                </a>

                <a href="{{ route('users.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-purple-50 hover:bg-purple-100 transition-colors group">
                    <div class="w-10 h-10 rounded-lg bg-purple-500 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-purple-700">Manage Users</p>
                        <p class="text-xs text-gray-500">View & edit all users</p>
                    </div>
                </a>

                <a href="#" class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 transition-colors group">
                    <div class="w-10 h-10 rounded-lg bg-emerald-500 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-emerald-700">View Reports</p>
                        <p class="text-xs text-gray-500">Analytics & insights</p>
                    </div>
                </a>
            </div>
        </div>

        {{-- User Profile Card --}}
        <div class="card p-6 animate-fade-in" style="animation-delay: 700ms;">
            <div class="text-center">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                </div>
                <h3 class="text-lg font-bold text-gray-900">{{ $currentUser->name }}</h3>
                <p class="text-sm text-gray-500">{{ $currentUser->email }}</p>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $currentUser->created_at->diffInDays() }}</p>
                            <p class="text-xs text-gray-500">Days Active</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $currentUser->created_at->format('M Y') }}</p>
                            <p class="text-xs text-gray-500">Joined</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- =============================================================
     ACTIVITY TIMELINE
     ============================================================= --}}
<div class="mt-6">
    <div class="card p-6 animate-fade-in" style="animation-delay: 800ms;">
        <h2 class="text-lg font-bold text-gray-900 mb-6">Recent Activity</h2>
        <div class="space-y-4">
            {{-- Activity Item 1 --}}
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div class="flex-1 pb-4 border-b border-gray-100">
                    <p class="text-sm text-gray-900"><span class="font-medium">New user registered</span></p>
                    <p class="text-xs text-gray-500 mt-1">Admin created a new account for Marketing Team</p>
                    <p class="text-xs text-gray-400 mt-1">2 minutes ago</p>
                </div>
            </div>

            {{-- Activity Item 2 --}}
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 pb-4 border-b border-gray-100">
                    <p class="text-sm text-gray-900"><span class="font-medium">Project completed</span></p>
                    <p class="text-xs text-gray-500 mt-1">Website redesign has been approved</p>
                    <p class="text-xs text-gray-400 mt-1">1 hour ago</p>
                </div>
            </div>

            {{-- Activity Item 3 --}}
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-900"><span class="font-medium">Server warning</span></p>
                    <p class="text-xs text-gray-500 mt-1">High disk usage detected on production server</p>
                    <p class="text-xs text-gray-400 mt-1">3 hours ago</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
