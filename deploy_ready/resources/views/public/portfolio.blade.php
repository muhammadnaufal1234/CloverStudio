{{--
    Halaman Portfolio
--}}
@extends('layouts.public')

@section('title', 'Portfolio')

@section('content')

{{-- Page Header --}}
<section class="bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Portfolio</h1>
        <p class="text-blue-100 text-lg max-w-2xl mx-auto">
            Explore our collection of successful projects and see how we've helped businesses achieve their goals.
        </p>
    </div>
</section>

{{-- Portfolio Grid --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Category Filter --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('portfolio') }}"
               class="px-5 py-2 rounded-full font-medium transition {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                All
            </a>
            @foreach($categories as $category)
            <a href="{{ route('portfolio', ['category' => $category]) }}"
               class="px-5 py-2 rounded-full font-medium transition {{ request('category') == $category ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                {{ $category }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Grid --}}
        @if($portfolios->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($portfolios as $portfolio)
            <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition group">
                <div class="relative h-64 overflow-hidden">
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                            <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                    @if($portfolio->category)
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-blue-600 text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $portfolio->category }}
                        </span>
                    @endif
                </div>
                <div class="p-6">
                    <p class="text-gray-400 text-sm mb-2">{{ $portfolio->created_at->format('M d, Y') }}</p>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">
                        <a href="{{ route('portfolio.show', $portfolio->slug) }}">{{ $portfolio->title }}</a>
                    </h3>
                    <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $portfolio->description }}</p>
                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="inline-flex items-center text-blue-600 font-medium text-sm hover:text-blue-700">
                        View Details
                        <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($portfolios->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $portfolios->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-16">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Projects Yet</h3>
            <p class="text-gray-500">Check back soon for our latest work.</p>
        </div>
        @endif
    </div>
</section>

@endsection
