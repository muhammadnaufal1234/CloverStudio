{{--
    Halaman Team — Green & White Modern Theme
--}}
@extends('frontend.layouts.app')

@section('title', 'Our Team')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #052e16 0%, #064e3b 50%, #047857 100%);
        position: relative; overflow: hidden;
    }
    .team-card {
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        border: 1px solid #f0fdf4;
        transition: all 0.3s ease;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .team-card:hover {
        border-color: #86efac;
        box-shadow: 0 20px 48px rgba(22,163,74,0.1);
        transform: translateY(-4px);
    }
    .team-photo {
        width: 100px; height: 100px;
        border-radius: 20px;
        overflow: hidden;
        flex-shrink: 0;
        border: 3px solid #dcfce7;
        transition: border-color 0.3s;
    }
    .team-card:hover .team-photo { border-color: #22c55e; }

    .value-card {
        background: #fff;
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid #f0fdf4;
        text-align: center;
        transition: all 0.3s;
    }
    .value-card:hover {
        border-color: #86efac;
        box-shadow: 0 16px 40px rgba(22,163,74,0.1);
        transform: translateY(-4px);
    }
    .value-icon {
        width: 64px; height: 64px;
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1.25rem;
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<section class="page-header text-white py-24">
    <div class="absolute inset-0 opacity-5" style="background-image:url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2322c55e' fill-opacity='1' fill-rule='evenodd'%3E%3Ccircle cx='4' cy='4' r='2'/%3E%3C/g%3E%3C/svg%3E\");"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-5" style="background:rgba(34,197,94,0.2); color:#86efac; border:1px solid rgba(34,197,94,0.3)">People</span>
        <h1 class="text-4xl md:text-5xl font-black mb-4">Our <span style="background:linear-gradient(90deg,#4ade80,#86efac); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Team</span></h1>
        <p class="text-green-100/70 text-lg max-w-2xl mx-auto">
            Meet our dedicated professionals who are passionate about helping your business succeed.
        </p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 50L1440 50L1440 10C1200 40 960 50 720 35C480 20 240 5 0 25L0 50Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

{{-- Team Grid --}}
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8">
            @forelse($teamMembers as $member)
            <div class="team-card reveal flex flex-col md:flex-row gap-6 items-start">
                {{-- Photo --}}
                <div class="team-photo">
                    @if($member->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-3xl font-black text-green-700 bg-gradient-to-br from-green-100 to-emerald-200">
                            {{ substr($member->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                {{-- Info --}}
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $member->name }}</h3>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold text-green-700 bg-green-100 mb-3">{{ $member->position }}</span>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $member->bio ?? 'No bio available.' }}</p>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-16">
                <p class="text-gray-500">No team members found.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest text-green-700 bg-green-100 mb-4">Why Choose Us</span>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">What Sets Us <span class="text-green-600">Apart</span></h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="value-card reveal">
                <div class="value-icon">
                    <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Expertise</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Years of combined experience across multiple industries and complex business challenges.</p>
            </div>

            <div class="value-card reveal" style="transition-delay:0.1s">
                <div class="value-icon">
                    <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Dedication</h3>
                <p class="text-gray-500 text-sm leading-relaxed">We treat every client's business as if it were our own, with full commitment and transparency.</p>
            </div>

            <div class="value-card reveal" style="transition-delay:0.2s">
                <div class="value-icon">
                    <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Results</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Measurable outcomes and tangible growth that prove the value of our consulting work.</p>
            </div>
        </div>
    </div>
</section>

@endsection
