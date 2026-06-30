{{--
    Dashboard Admin
--}}
@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Welcome back!')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Portfolios</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Portfolio::count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="card p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Published</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Portfolio::where('is_active', true)->count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="card p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Team Members</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\TeamMember::count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="card p-6 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Messages</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\ContactMessage::where('is_read', false)->count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card p-6 mb-8">
    <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.portfolio.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition">
            <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <span class="font-medium text-gray-900">Add Portfolio</span>
        </a>

        <a href="{{ route('admin.team.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-purple-50 hover:bg-purple-100 transition">
            <div class="w-10 h-10 rounded-lg bg-purple-500 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <span class="font-medium text-gray-900">Add Team</span>
        </a>

        <a href="{{ route('admin.portfolio.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 transition">
            <div class="w-10 h-10 rounded-lg bg-emerald-500 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="font-medium text-gray-900">Manage Portfolio</span>
        </a>

        <a href="{{ route('admin.contact.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-amber-50 hover:bg-amber-100 transition">
            <div class="w-10 h-10 rounded-lg bg-amber-500 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="font-medium text-gray-900">View Messages</span>
        </a>
    </div>
</div>

{{-- Recent Messages --}}
<div class="card">
    <div class="p-6 border-b">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-gray-900">Recent Messages</h3>
            <a href="{{ route('admin.contact.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All</a>
        </div>
    </div>
    <div class="divide-y">
        @forelse(\App\Models\ContactMessage::latest()->take(5)->get() as $message)
        <div class="p-4 flex items-center gap-4 {{ !$message->is_read ? 'bg-blue-50/50' : '' }}">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold">
                {{ strtoupper(substr($message->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-gray-900 truncate">{{ $message->name }}</p>
                <p class="text-sm text-gray-500 truncate">{{ $message->message }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</p>
                @if(!$message->is_read)
                    <span class="inline-block mt-1 px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">New</span>
                @endif
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">
            No messages yet.
        </div>
        @endforelse
    </div>
</div>

@endsection
