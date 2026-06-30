{{--
    ============================================================
    VIEW — portfolio/index.blade.php
    ============================================================
    Halaman daftar portofolio dengan desain modern
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Portfolio Management')
@section('page_title', 'Portfolio')
@section('page_subtitle', 'Manage your portfolio projects')

@section('content')

{{-- =============================================================
     HEADER & ACTIONS
     ============================================================= --}}
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">All Projects</h2>
        <p class="text-gray-500 mt-1">Total {{ $portfolios->total() }} portfolio items</p>
    </div>
    <a href="{{ route('portfolio.create') }}" class="btn btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Add New Project
    </a>
</div>

{{-- =============================================================
     FILTER & SEARCH BAR
     ============================================================= --}}
<div class="card p-4 mb-6">
    <form method="GET" action="{{ route('portfolio.index') }}" class="flex flex-col md:flex-row gap-4">
        {{-- Search --}}
        <div class="flex-1 relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects..." class="input pl-12">
        </div>

        {{-- Category Filter --}}
        <select name="category" class="input w-full md:w-48" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>

        {{-- Status Filter --}}
        <select name="status" class="input w-full md:w-48" onchange="this.form.submit()">
            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
            <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
        </select>

        <button type="submit" class="btn btn-secondary">
            Filter
        </button>
    </form>
</div>

{{-- =============================================================
     PORTFOLIO GRID
     ============================================================= --}}
@if($portfolios->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($portfolios as $portfolio)
            <div class="card overflow-hidden card-hover animate-fade-in">
                {{-- Image --}}
                <div class="relative h-48 bg-gray-100">
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif

                    {{-- Status Badge --}}
                    <div class="absolute top-3 left-3">
                        @if($portfolio->status == 'published')
                            <span class="badge badge-success">Published</span>
                        @elseif($portfolio->status == 'draft')
                            <span class="badge badge-warning">Draft</span>
                        @else
                            <span class="badge badge-primary">Archived</span>
                        @endif
                    </div>

                    {{-- Featured Badge --}}
                    @if($portfolio->is_featured)
                        <div class="absolute top-3 right-3">
                            <span class="badge bg-amber-100 text-amber-700">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Featured
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        @if($portfolio->category)
                            <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">
                                {{ $portfolio->category }}
                            </span>
                        @endif
                        @if(!$portfolio->is_active)
                            <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                Inactive
                            </span>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1">{{ $portfolio->title }}</h3>
                    <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $portfolio->description ?? 'No description' }}</p>

                    {{-- Actions --}}
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex gap-2">
                            <a href="{{ route('portfolio.edit', $portfolio) }}" class="btn btn-ghost p-2" title="Edit">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>

                            <form action="{{ route('portfolio.destroy', $portfolio) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost p-2 text-red-500 hover:bg-red-50"
                                        onclick="return confirm('Are you sure you want to delete this project?')" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <a href="{{ route('portfolio.show', $portfolio) }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                            View →
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($portfolios->hasPages())
        <div class="mt-8">
            {{ $portfolios->links() }}
        </div>
    @endif
@else
    {{-- Empty State --}}
    <div class="card p-16 text-center">
        <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No projects yet</h3>
        <p class="text-gray-500 mb-6">Get started by creating your first portfolio project</p>
        <a href="{{ route('portfolio.create') }}" class="btn btn-primary inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Create First Project
        </a>
    </div>
@endif

@endsection
