{{--
    Admin: Contact Messages
--}}
@extends('admin.layouts.app')

@section('title', 'Messages')
@section('page_title', 'Messages')
@section('page_subtitle', 'Manage contact form submissions')

@section('content')

<div class="card overflow-hidden">
    <div class="table-container border-0 rounded-none">
        <table class="data-table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                <tr class="{{ !$message->is_read ? 'bg-blue-50/30' : '' }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($message->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $message->name }}</span>
                        </div>
                    </td>
                    <td class="text-gray-500">{{ $message->email }}</td>
                    <td class="max-w-xs truncate text-gray-600">{{ $message->message }}</td>
                    <td class="text-gray-500 text-sm">
                        <div>{{ $message->created_at->format('M d, Y') }}</div>
                        <div class="text-gray-400">{{ $message->created_at->format('H:i') }}</div>
                    </td>
                    <td>
                        @if($message->is_read)
                            <span class="badge badge-primary">Read</span>
                        @else
                            <span class="badge badge-success">New</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center justify-end gap-2">
                            @if(!$message->is_read)
                            <form action="{{ route('admin.contact.mark', $message) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-ghost p-2" title="Mark as Read">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('admin.contact.destroy', $message) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost p-2 text-red-500 hover:bg-red-50"
                                        onclick="return confirm('Delete this message?')" title="Delete">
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
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-500">No messages yet.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($messages->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $messages->links() }}
    </div>
    @endif
</div>

@endsection
