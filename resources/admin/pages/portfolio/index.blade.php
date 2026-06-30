{{--
    Admin: Portfolio List
--}}
@extends('admin.layouts.app')

@section('title', 'Portfolio Management')
@section('page_title', 'Portfolio')
@section('page_subtitle', 'Manage your portfolio projects')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">All Projects</h2>
        <p class="text-gray-500 mt-1">{{ \App\Models\Portfolio::count() }} total projects</p>
    </div>
    <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Add Project
    </a>
</div>

<div class="card overflow-hidden">
    <div class="table-container border-0 rounded-none">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Portfolio::withTrashed()->orderBy('created_at', 'desc')->get() as $portfolio)
                <tr>
                    <td>
                        <div class="w-16 h-12 rounded-lg overflow-hidden bg-gray-100">
                            @if($portfolio->image)
                                <img src="{{ asset('storage/' . $portfolio->image) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <p class="font-medium text-gray-900">{{ $portfolio->title }}</p>
                        @if($portfolio->is_featured)
                            <span class="text-xs text-amber-600">Featured</span>
                        @endif
                    </td>
                    <td>
                        @if($portfolio->category)
                            <span class="badge badge-primary">{{ $portfolio->category }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td>
                        @if($portfolio->is_active)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-primary">Inactive</span>
                        @endif
                    </td>
                    <td class="text-gray-500">{{ $portfolio->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.portfolio.edit', $portfolio) }}" class="btn btn-ghost p-2" title="Edit">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form action="{{ route('admin.portfolio.destroy', $portfolio) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost p-2 text-red-500 hover:bg-red-50"
                                        onclick="return confirm('Delete this project?')" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12">
                        <p class="text-gray-500">No projects found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
