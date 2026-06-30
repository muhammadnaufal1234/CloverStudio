{{--
    Admin: Create/Edit Team Member
--}}
@extends('admin.layouts.app')

@section('title', isset($member) ? 'Edit Member' : 'Add Member')
@section('page_title', isset($member) ? 'Edit Member' : 'Add Member')
@section('page_subtitle', isset($member) ? 'Update team member' : 'Add a new team member')

@section('content')

<nav class="flex items-center gap-2 text-sm mb-6">
    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a>
    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <a href="{{ route('admin.team.index') }}" class="text-gray-500 hover:text-gray-700">Team</a>
    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-gray-900 font-medium">{{ isset($member) ? 'Edit' : 'Create' }}</span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <form action="{{ isset($member) ? route('admin.team.update', $member) : route('admin.team.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($member))
                @method('PUT')
            @endif

            <div class="card p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Member Details</h3>

                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <p class="font-medium text-red-800">Please fix the following errors:</p>
                    <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-group">
                    <label for="name" class="label">Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $member->name ?? '') }}"
                           class="input" required placeholder="Full name">
                </div>

                <div class="form-group">
                    <label for="position" class="label">Position <span class="text-red-500">*</span></label>
                    <input type="text" id="position" name="position"
                           value="{{ old('position', $member->position ?? '') }}"
                           class="input" required placeholder="e.g. Lead Consultant">
                </div>

                <div class="form-group mb-0">
                    <label for="bio" class="label">Bio</label>
                    <textarea id="bio" name="bio" rows="4" class="input"
                              placeholder="Short biography">{{ old('bio', $member->bio ?? '') }}</textarea>
                </div>
            </div>

            <div class="card p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Photo</h3>

                @if(isset($member) && $member->photo)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $member->photo) }}" alt="" class="w-32 h-32 rounded-full object-cover">
                </div>
                @endif

                <div class="form-group mb-0">
                    <label class="label">{{ isset($member) ? 'Upload New Photo' : 'Upload Photo' }}</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition cursor-pointer"
                         onclick="document.getElementById('photo').click()">
                        <input type="file" id="photo" name="photo" accept="image/*" class="hidden" onchange="previewImage(this)">

                        <div id="image-preview-container" class="hidden mb-4">
                            <img id="image-preview" src="" alt="Preview" class="w-32 h-32 rounded-full object-cover mx-auto">
                        </div>

                        <div id="image-placeholder">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-gray-600 font-medium">Click to upload</p>
                            <p class="text-gray-400 text-sm mt-1">PNG, JPG, max 2MB</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-primary">
                    {{ isset($member) ? 'Save Changes' : 'Add Member' }}
                </button>
                <a href="{{ route('admin.team.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Settings</h3>

            <div class="form-group">
                <label for="sort_order" class="label">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order"
                       value="{{ old('sort_order', $member->sort_order ?? 0) }}"
                       class="input" min="0">
            </div>

            <div class="form-group mb-0">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-blue-500">
                    <span class="text-sm font-medium text-gray-700">Active</span>
                </label>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    const container = document.getElementById('image-preview-container');
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('image-placeholder');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
