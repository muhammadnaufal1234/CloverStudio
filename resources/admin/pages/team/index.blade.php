{{--
    Admin: Team List
--}}
@extends('admin.layouts.app')

@section('title', 'Team Management')
@section('page_title', 'Team Members')
@section('page_subtitle', 'Manage your team')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">All Members</h2>
        <p class="text-gray-500 mt-1">{{ \App\Models\TeamMember::count() }} team members</p>
    </div>
    <a href="{{ route('admin.team.create') }}" class="btn btn-primary">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Add Member
    </a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse(\App\Models\TeamMember::orderBy('sort_order')->get() as $member)
    <div class="card overflow-hidden">
        <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
            @if($member->photo)
                <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
            @else
                <div class="text-6xl font-bold text-blue-300">{{ substr($member->name, 0, 1) }}</div>
            @endif
        </div>
        <div class="p-4">
            <h3 class="font-bold text-gray-900">{{ $member->name }}</h3>
            <p class="text-blue-600 text-sm font-medium">{{ $member->position }}</p>
            <p class="text-gray-500 text-sm mt-2 line-clamp-2">{{ $member->bio ?? 'No bio' }}</p>

            <div class="flex items-center justify-between mt-4 pt-4 border-t">
                <span class="badge {{ $member->is_active ? 'badge-success' : 'badge-primary' }}">
                    {{ $member->is_active ? 'Active' : 'Inactive' }}
                </span>
                <div class="flex gap-2">
                    <a href="{{ route('admin.team.edit', $member) }}" class="btn btn-ghost p-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>
                    <form action="{{ route('admin.team.destroy', $member) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost p-2 text-red-500 hover:bg-red-50" onclick="return confirm('Delete this member?')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 text-center py-12">
        <p class="text-gray-500">No team members yet.</p>
    </div>
    @endforelse
</div>

@endsection
