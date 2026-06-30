{{--
    Halaman Detail Portfolio — Green & White Modern Theme
--}}
@extends('frontend.layouts.app')

@section('title', $portfolio->title)

@section('styles')
<style>
    .breadcrumb-bar {
        background: #f0fdf4;
        border-bottom: 1px solid #dcfce7;
    }
    .detail-hero {
        background: linear-gradient(135deg, #052e16 0%, #064e3b 60%, #047857 100%);
        position: relative; overflow: hidden;
    }
    .content-card {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #f0fdf4;
        box-shadow: 0 4px 24px rgba(0,0,0,0.06);
    }
    .cta-card {
        background: linear-gradient(135deg, #052e16, #064e3b);
        border-radius: 24px;
        position: relative; overflow: hidden;
    }
    .cta-card::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at 80% 50%, rgba(34,197,94,0.2), transparent 70%);
    }
    .btn-back {
        display: inline-flex; align-items: center; gap: 0.5rem;
        color: #16a34a;
        font-weight: 600;
        font-size: 0.9rem;
        transition: gap 0.2s, color 0.2s;
    }
    .btn-back:hover { gap: 0.75rem; color: #15803d; }
    .btn-contact {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.25s;
        box-shadow: 0 8px 24px rgba(34,197,94,0.4);
    }
    .btn-contact:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(34,197,94,0.5); }
</style>
@endsection

@section('content')

{{-- Breadcrumb --}}
<div class="breadcrumb-bar py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-green-700 transition">Home</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('portfolio') }}" class="text-gray-400 hover:text-green-700 transition">Portfolio</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-700 font-medium truncate max-w-xs">{{ $portfolio->title }}</span>
        </nav>
    </div>
</div>

{{-- Project Detail --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Image --}}
        @if($portfolio->image)
        <div class="rounded-3xl overflow-hidden mb-8 shadow-xl reveal">
            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                 class="w-full h-auto">
        </div>
        @endif

        {{-- Content Card --}}
        <div class="content-card p-8 md:p-12 reveal">

            {{-- Category & date --}}
            <div class="flex flex-wrap items-center gap-3 mb-6">
                @if($portfolio->category)
                <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold text-green-700 bg-green-100">
                    {{ $portfolio->category }}
                </span>
                @endif
                <span class="text-gray-400 text-sm">
                    {{ $portfolio->created_at->format('F d, Y') }}
                </span>
            </div>

            {{-- Title --}}
            <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-8 leading-tight">{{ $portfolio->title }}</h1>

            {{-- Divider --}}
            <div class="h-px bg-gradient-to-r from-green-200 via-emerald-100 to-transparent mb-8"></div>

            {{-- Description --}}
            @if($portfolio->description)
            <p class="text-xl text-gray-600 leading-relaxed mb-8">{{ $portfolio->description }}</p>
            @endif

            {{-- Full Content --}}
            @if($portfolio->content)
            <div class="text-gray-600 leading-relaxed space-y-4 text-base">
                {!! nl2br(e($portfolio->content)) !!}
            </div>
            @endif

            {{-- Back Button --}}
            <div class="mt-12 pt-8 border-t border-green-50">
                <a href="{{ route('portfolio') }}" class="btn-back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Portfolio
                </a>
            </div>
        </div>

        {{-- CTA Card --}}
        <div class="cta-card p-10 mt-8 text-center text-white reveal">
            <h2 class="text-2xl font-black mb-3">Interested in Working Together?</h2>
            <p class="text-green-200/70 mb-8">Let's discuss how we can help you achieve similar results.</p>
            <a href="{{ route('contact') }}" class="btn-contact">
                Contact Us
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
