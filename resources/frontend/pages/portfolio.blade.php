{{--
    Halaman Portfolio — Green & White Modern Theme
--}}
@extends('frontend.layouts.app')

@section('title', 'Portfolio')
@section('meta_description', 'Explore our collection of successful consulting projects.')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #052e16 0%, #064e3b 50%, #047857 100%);
        position: relative; overflow: hidden;
    }
    .page-header::after {
        content: '';
        position: absolute; bottom: 0; left: 0; right: 0;
    }
    .filter-pill {
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.2s;
        border: 2px solid transparent;
        cursor: pointer;
    }
    .filter-pill.active {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: #fff;
        box-shadow: 0 4px 14px rgba(34,197,94,0.35);
    }
    .filter-pill:not(.active) {
        background: #fff;
        color: #4b5563;
        border-color: #e5e7eb;
    }
    .filter-pill:not(.active):hover {
        border-color: #86efac;
        color: #16a34a;
    }
    .portfolio-card {
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #f0fdf4;
        transition: all 0.3s ease;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .portfolio-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 48px rgba(22,163,74,0.12);
        border-color: #bbf7d0;
    }
    .category-badge {
        position: absolute; top: 1rem; left: 1rem;
        background: rgba(255,255,255,0.92);
        backdrop-filter: blur(8px);
        color: #15803d;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.3rem 0.75rem;
        border-radius: 99px;
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<section class="page-header text-white py-24">
    <div class="absolute inset-0 opacity-5" style="background-image:url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2322c55e' fill-opacity='1' fill-rule='evenodd'%3E%3Ccircle cx='4' cy='4' r='2'/%3E%3C/g%3E%3C/svg%3E\");"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-5" style="background:rgba(34,197,94,0.2); color:#86efac; border:1px solid rgba(34,197,94,0.3)">Our Work</span>
        <h1 class="text-4xl md:text-5xl font-black mb-4">Our <span style="background:linear-gradient(90deg,#4ade80,#86efac); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Portfolio</span></h1>
        <p class="text-green-100/70 text-lg max-w-2xl mx-auto">
            Explore our collection of successful projects and see how we've helped businesses achieve their goals.
        </p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 50L1440 50L1440 10C1200 40 960 50 720 35C480 20 240 5 0 25L0 50Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

{{-- Portfolio Grid --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Category Filter --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap justify-center gap-3 mb-14">
            <a href="{{ route('portfolio') }}" class="filter-pill {{ !request('category') ? 'active' : '' }}">All</a>
            @foreach($categories as $category)
            <a href="{{ route('portfolio', ['category' => $category]) }}"
               class="filter-pill {{ request('category') == $category ? 'active' : '' }}">
                {{ $category }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Grid --}}
        @if($portfolios->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($portfolios as $portfolio)
            <article class="portfolio-card reveal group">
                <div class="relative h-64 overflow-hidden">
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0)">
                            <svg class="w-16 h-16 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    @if($portfolio->category)
                        <span class="category-badge">{{ $portfolio->category }}</span>
                    @endif
                </div>
                <div class="p-6">
                    <p class="text-gray-400 text-xs mb-2">{{ $portfolio->created_at->format('M d, Y') }}</p>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-green-700 transition">
                        <a href="{{ route('portfolio.show', $portfolio->slug) }}">{{ $portfolio->title }}</a>
                    </h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-5">{{ $portfolio->description }}</p>
                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="inline-flex items-center gap-1.5 text-green-700 font-semibold text-sm hover:gap-3 transition-all">
                        View Details
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($portfolios->hasPages())
        <div class="mt-14 flex justify-center">
            {{ $portfolios->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-24 reveal">
            <div class="w-24 h-24 rounded-3xl flex items-center justify-center mx-auto mb-6" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0)">
                <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">No Projects Yet</h3>
            <p class="text-gray-400">Check back soon for our latest work.</p>
        </div>
        @endif
    </div>
</section>

@endsection
