{{--
    Halaman Home / Beranda
--}}
@extends('layouts.public')

@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Professional<br>
                <span class="text-blue-200">Consulting Services</span>
            </h1>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl">
                We help businesses grow and succeed with expert consulting solutions tailored to your needs. Transform your vision into reality with our dedicated team.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('contact') }}" class="px-8 py-4 bg-white text-blue-600 rounded-xl font-semibold hover:bg-blue-50 transition shadow-lg">
                    Contact Us
                </a>
                <a href="{{ route('portfolio') }}" class="px-8 py-4 bg-white/10 backdrop-blur text-white rounded-xl font-semibold hover:bg-white/20 transition border border-white/30">
                    View Our Work
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-gray-50 to-transparent"></div>
</section>

{{-- About Section --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">About Us</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-6">
                    Your Trusted Partner in Business Success
                </h2>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    With years of experience in the consulting industry, our team of experts is dedicated to helping businesses navigate challenges and seize opportunities. We believe in building lasting relationships based on trust, transparency, and results.
                </p>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Our approach combines deep industry knowledge with innovative strategies to deliver solutions that truly make a difference. Whether you're a startup or an established enterprise, we're here to support your growth journey.
                </p>
                <div class="grid grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">50+</div>
                        <div class="text-gray-500 text-sm">Projects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">4</div>
                        <div class="text-gray-500 text-sm">Experts</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">100%</div>
                        <div class="text-gray-500 text-sm">Satisfaction</div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-2xl p-8">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900">Our Mission</h3>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            To empower businesses with strategic insights and practical solutions that drive sustainable growth and lasting success.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 mt-4">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900">Our Vision</h3>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            To be the leading consulting firm known for innovation, integrity, and measurable impact on client success.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Portfolio Section --}}
@if($featuredPortfolios->count() > 0)
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Our Work</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Featured Projects</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Discover some of our recent consulting projects and see how we've helped businesses achieve their goals.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredPortfolios as $portfolio)
            <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition group">
                <div class="relative h-56 overflow-hidden">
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

        <div class="text-center mt-12">
            <a href="{{ route('portfolio') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition">
                View All Projects
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Team Preview Section --}}
@if($teamMembers->count() > 0)
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Our Team</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Meet Our Experts</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Our dedicated team of professionals brings diverse expertise and a shared commitment to your success.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($teamMembers as $member)
            <div class="text-center group">
                <div class="relative inline-block mb-4">
                    <div class="w-40 h-40 rounded-full overflow-hidden bg-gradient-to-br from-blue-100 to-purple-100 mx-auto">
                        @if($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-4xl font-bold text-blue-600">
                                {{ substr($member->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div class="absolute inset-0 rounded-full border-4 border-transparent group-hover:border-blue-200 transition"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900">{{ $member->name }}</h3>
                <p class="text-blue-600 font-medium text-sm mt-1">{{ $member->position }}</p>
                <p class="text-gray-500 text-sm mt-2 line-clamp-2">{{ $member->bio }}</p>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('team') }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700">
                Learn More About Our Team
                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Grow Your Business?</h2>
        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
            Let's discuss how we can help you achieve your goals. Schedule a free consultation with our team today.
        </p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-white text-blue-600 rounded-xl font-semibold hover:bg-blue-50 transition shadow-lg">
            Get Started Now
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

@endsection
