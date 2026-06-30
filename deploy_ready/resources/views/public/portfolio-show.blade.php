{{--
    Halaman Detail Portfolio
--}}
@extends('layouts.public')

@section('title', $portfolio->title)

@section('content')

{{-- Breadcrumb --}}
<section class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600">Home</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="{{ route('portfolio') }}" class="text-gray-500 hover:text-blue-600">Portfolio</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-900">{{ $portfolio->title }}</span>
        </nav>
    </div>
</section>

{{-- Project Detail --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Image --}}
        @if($portfolio->image)
        <div class="rounded-2xl overflow-hidden mb-8">
            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                 class="w-full h-auto">
        </div>
        @endif

        {{-- Header --}}
        <div class="mb-8">
            @if($portfolio->category)
            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-600 text-sm font-medium rounded-full mb-4">
                {{ $portfolio->category }}
            </span>
            @endif
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $portfolio->title }}</h1>
            <p class="text-gray-500 text-sm">
                Published on {{ $portfolio->created_at->format('F d, Y') }}
            </p>
        </div>

        {{-- Description --}}
        @if($portfolio->description)
        <div class="prose max-w-none mb-8">
            <p class="text-xl text-gray-600 leading-relaxed">{{ $portfolio->description }}</p>
        </div>
        @endif

        {{-- Full Content --}}
        @if($portfolio->content)
        <div class="prose max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($portfolio->content)) !!}
        </div>
        @endif

        {{-- Back Button --}}
        <div class="mt-12 pt-8 border-t">
            <a href="{{ route('portfolio') }}" class="inline-flex items-center text-blue-600 font-medium hover:text-blue-700">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Portfolio
            </a>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Interested in Working Together?</h2>
        <p class="text-gray-600 mb-6">Let's discuss how we can help you achieve similar results.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition">
            Contact Us
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

@endsection
