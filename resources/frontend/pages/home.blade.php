{{--
    Halaman Home / Beranda — Green & White Modern Theme
--}}
@extends('frontend.layouts.app')

@section('title', 'Home')
@section('meta_description', 'Professional consulting services to help your business grow and succeed. Transform your vision into reality.')

@section('styles')
<style>
    /* Hero */
    .hero-bg {
        background: linear-gradient(135deg, #052e16 0%, #064e3b 40%, #065f46 70%, #047857 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-bg::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2322c55e' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    }
    .stat-card {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        backdrop-filter: blur(12px);
        border-radius: 16px;
        padding: 1.5rem;
        transition: transform 0.3s, background 0.3s;
    }
    .stat-card:hover { transform: translateY(-4px); background: rgba(255,255,255,0.12); }

    /* Feature cards */
    .feature-card {
        border: 1px solid #dcfce7;
        border-radius: 20px;
        padding: 2rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, #16a34a, #22c55e);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    .feature-card:hover { border-color: #86efac; box-shadow: 0 20px 40px rgba(22,163,74,0.1); transform: translateY(-4px); }
    .feature-card:hover::before { transform: scaleX(1); }

    /* Portfolio card */
    .portfolio-card {
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #f0fdf4;
        transition: all 0.3s ease;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    .portfolio-card:hover { transform: translateY(-6px); box-shadow: 0 24px 48px rgba(22,163,74,0.12); }

    /* Team card */
    .team-card {
        border-radius: 20px;
        padding: 2rem;
        background: #fff;
        border: 1px solid #f0fdf4;
        transition: all 0.3s;
        text-align: center;
    }
    .team-card:hover { border-color: #86efac; box-shadow: 0 20px 40px rgba(22,163,74,0.1); transform: translateY(-4px); }
    .team-avatar {
        width: 96px; height: 96px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 1rem;
        border: 3px solid #dcfce7;
        transition: border-color 0.3s;
    }
    .team-card:hover .team-avatar { border-color: #22c55e; }

    /* CTA */
    .cta-bg {
        background: linear-gradient(135deg, #14532d 0%, #052e16 100%);
        position: relative; overflow: hidden;
    }
    .cta-bg::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at 70% 50%, rgba(34,197,94,0.15) 0%, transparent 70%);
    }
    .btn-cta-primary {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        display: inline-flex; align-items: center; gap: 0.5rem;
        transition: all 0.25s;
        box-shadow: 0 8px 24px rgba(34,197,94,0.4);
    }
    .btn-cta-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(34,197,94,0.5); }
    .btn-cta-ghost {
        border: 2px solid rgba(255,255,255,0.3);
        color: #fff;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        display: inline-flex; align-items: center; gap: 0.5rem;
        transition: all 0.25s;
    }
    .btn-cta-ghost:hover { border-color: rgba(255,255,255,0.6); background: rgba(255,255,255,0.08); }
    .btn-green {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: #fff;
        padding: 0.75rem 1.75rem;
        border-radius: 12px;
        font-weight: 600;
        display: inline-flex; align-items: center; gap: 0.5rem;
        transition: all 0.25s;
        box-shadow: 0 4px 16px rgba(34,197,94,0.3);
    }
    .btn-green:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(34,197,94,0.4); }
</style>
@endsection

@section('content')

{{-- ════════════════════════ Hero Section ════════════════════════ --}}
<section class="hero-bg text-white min-h-[88vh] flex items-center">
    {{-- Orbs --}}
    <div class="hero-orb w-96 h-96 bg-green-400/20 top-[-80px] right-[-60px]"></div>
    <div class="hero-orb w-64 h-64 bg-emerald-300/15 bottom-[-40px] left-[-40px]"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            {{-- Left --}}
            <div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold mb-6"
                     style="background:rgba(34,197,94,0.15); border:1px solid rgba(34,197,94,0.3); color:#86efac">
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    Trusted Consulting Partner
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-[1.1] mb-6">
                    Transform Your<br>
                    <span style="background:linear-gradient(90deg,#4ade80,#86efac); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">
                        Business Vision
                    </span><br>
                    Into Reality
                </h1>
                <p class="text-green-100/80 text-lg leading-relaxed mb-8 max-w-xl">
                    We provide expert consulting solutions tailored to your needs — helping businesses navigate challenges, seize opportunities, and achieve sustainable growth.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('contact') }}" class="btn-cta-primary">
                        Start a Conversation
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('portfolio') }}" class="btn-cta-ghost">
                        View Our Work
                    </a>
                </div>
            </div>

            {{-- Right — Stats --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="stat-card">
                    <div class="text-4xl font-black text-green-400 mb-1">50<span class="text-2xl">+</span></div>
                    <div class="text-green-200/70 text-sm">Projects Delivered</div>
                </div>
                <div class="stat-card">
                    <div class="text-4xl font-black text-green-400 mb-1">4</div>
                    <div class="text-green-200/70 text-sm">Expert Consultants</div>
                </div>
                <div class="stat-card">
                    <div class="text-4xl font-black text-green-400 mb-1">100<span class="text-2xl">%</span></div>
                    <div class="text-green-200/70 text-sm">Client Satisfaction</div>
                </div>
                <div class="stat-card">
                    <div class="text-4xl font-black text-green-400 mb-1">5<span class="text-2xl">yr</span></div>
                    <div class="text-green-200/70 text-sm">Industry Experience</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom wave --}}
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 80L1440 80L1440 20C1200 70 960 80 720 60C480 40 240 10 0 40L0 80Z" fill="white"/>
        </svg>
    </div>
</section>

{{-- ════════════════════════ About / Features ════════════════════════ --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest text-green-700 bg-green-100 mb-4">About Us</span>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">Your Trusted Partner in <span class="text-green-600">Business Success</span></h2>
            <p class="text-gray-500 max-w-2xl mx-auto leading-relaxed">With deep industry knowledge and innovative strategies, we deliver solutions that truly make a difference — for startups and enterprises alike.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            {{-- Feature 1 --}}
            <div class="feature-card reveal bg-white">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0)">
                    <svg class="w-7 h-7 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Strategic Expertise</h3>
                <p class="text-gray-500 leading-relaxed text-sm">Years of combined experience across multiple industries and complex business challenges that deliver real results.</p>
            </div>

            {{-- Feature 2 --}}
            <div class="feature-card reveal bg-white" style="transition-delay: 0.1s">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0)">
                    <svg class="w-7 h-7 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Dedicated Team</h3>
                <p class="text-gray-500 leading-relaxed text-sm">We treat every client's business as if it were our own — with full commitment to transparency and partnership.</p>
            </div>

            {{-- Feature 3 --}}
            <div class="feature-card reveal bg-white" style="transition-delay: 0.2s">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0)">
                    <svg class="w-7 h-7 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Measurable Results</h3>
                <p class="text-gray-500 leading-relaxed text-sm">Tangible outcomes and measurable growth metrics that prove the value of our consulting work.</p>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════ Featured Portfolio ════════════════════════ --}}
@if($featuredPortfolios->count() > 0)
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest text-green-700 bg-green-100 mb-4">Our Work</span>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">Featured <span class="text-green-600">Projects</span></h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Discover some of our recent consulting projects and see how we've helped businesses achieve their goals.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredPortfolios as $portfolio)
            <article class="portfolio-card reveal group">
                <div class="relative h-56 overflow-hidden">
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0)">
                            <svg class="w-16 h-16 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    @if($portfolio->category)
                        <span class="absolute top-4 left-4 text-xs font-bold px-3 py-1.5 rounded-full text-green-800" style="background:rgba(255,255,255,0.92); backdrop-filter:blur(8px)">
                            {{ $portfolio->category }}
                        </span>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-green-700 transition">
                        <a href="{{ route('portfolio.show', $portfolio->slug) }}">{{ $portfolio->title }}</a>
                    </h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-5">{{ $portfolio->description }}</p>
                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="inline-flex items-center gap-1.5 text-green-700 font-semibold text-sm hover:gap-2.5 transition-all">
                        View Details
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-14 reveal">
            <a href="{{ route('portfolio') }}" class="btn-green">
                View All Projects
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ════════════════════════ Team Preview ════════════════════════ --}}
@if($teamMembers->count() > 0)
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest text-green-700 bg-green-100 mb-4">Our Team</span>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">Meet Our <span class="text-green-600">Experts</span></h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Our dedicated professionals bring diverse expertise and a shared commitment to your success.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($teamMembers as $member)
            <div class="team-card reveal">
                <div class="team-avatar">
                    @if($member->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-3xl font-black text-green-700 bg-gradient-to-br from-green-100 to-emerald-200">
                            {{ substr($member->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <h3 class="text-lg font-bold text-gray-900">{{ $member->name }}</h3>
                <p class="text-green-600 font-semibold text-sm mt-1">{{ $member->position }}</p>
                <p class="text-gray-400 text-sm mt-3 line-clamp-2">{{ $member->bio }}</p>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12 reveal">
            <a href="{{ route('team') }}" class="inline-flex items-center gap-2 text-green-700 font-bold hover:text-green-600 transition">
                Learn More About Our Team
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ════════════════════════ CTA Section ════════════════════════ --}}
<section class="cta-bg py-24 text-white">
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-6" style="background:rgba(34,197,94,0.2); color:#86efac; border:1px solid rgba(34,197,94,0.3)">Get Started</span>
        <h2 class="text-3xl md:text-5xl font-black mb-6 leading-tight">
            Ready to Grow<br>
            <span style="background:linear-gradient(90deg,#4ade80,#86efac); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Your Business?</span>
        </h2>
        <p class="text-green-100/70 text-lg mb-10 max-w-2xl mx-auto">
            Let's discuss how we can help you achieve your goals. Schedule a free consultation with our expert team today.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="btn-cta-primary">
                Get Started Now
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('portfolio') }}" class="btn-cta-ghost">
                See Our Work
            </a>
        </div>
    </div>
</section>

@endsection
