{{--
    Admin: Create Portfolio
--}}
@extends('admin.layouts.app')

@section('title', 'Create Portfolio')
@section('page_title', 'New Project')
@section('page_subtitle', 'Add a new portfolio project')

@section('content')

<nav class="flex items-center gap-2 text-sm mb-6">
    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a>
    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <a href="{{ route('admin.portfolio.index') }}" class="text-gray-500 hover:text-gray-700">Portfolio</a>
    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-gray-900 font-medium">Create</span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Main Form --}}
    <div class="lg:col-span-2">
        <form action="{{ route('admin.portfolio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Project Details</h3>

                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="font-medium text-red-800">Please fix the following errors:</p>
                            <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <div class="form-group">
                    <label for="title" class="label">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="input" required placeholder="Project title">
                </div>

                <div class="form-group">
                    <label for="description" class="label">Description</label>
                    <textarea id="description" name="description" rows="3" class="input" placeholder="Short description">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="content" class="label">Full Content</label>
                    <textarea id="content" name="content" rows="6" class="input font-mono text-sm" placeholder="Detailed project description">{{ old('content') }}</textarea>
                </div>
            </div>

            {{-- Image Upload --}}
            <div class="card p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Project Image</h3>

                <div class="form-group">
                    <label class="label">Upload Image</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition cursor-pointer"
                         onclick="document.getElementById('image').click()">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">

                        <div id="image-preview-container" class="hidden mb-4">
                            <img id="image-preview" src="" alt="Preview" class="max-h-48 mx-auto rounded-lg">
                        </div>

                        <div id="image-placeholder">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-gray-600 font-medium">Click to upload</p>
                            <p class="text-gray-400 text-sm mt-1">PNG, JPG, max 2MB</p>
                        </div>
                    </div>
                    @error('image')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-primary">Create Project</button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Settings</h3>

            <div class="form-group">
                <label for="category" class="label">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category') }}" class="input" placeholder="e.g. Web Development">
            </div>

            <div class="form-group">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-blue-500">
                    <span class="text-sm font-medium text-gray-700">Featured Project</span>
                </label>
            </div>

            <div class="form-group mb-0">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-blue-500">
                    <span class="text-sm font-medium text-gray-700">Active / Visible</span>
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
