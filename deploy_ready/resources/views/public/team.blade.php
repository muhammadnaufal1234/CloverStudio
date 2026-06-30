{{--
    Halaman Team
--}}
@extends('layouts.public')

@section('title', 'Our Team')

@section('content')

{{-- Page Header --}}
<section class="bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Team</h1>
        <p class="text-blue-100 text-lg max-w-2xl mx-auto">
            Meet our team of dedicated professionals who are passionate about helping your business succeed.
        </p>
    </div>
</section>

{{-- Team Grid --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            @forelse($teamMembers as $member)
            <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition group">
                <div class="flex flex-col md:flex-row gap-6">
                    {{-- Photo --}}
                    <div class="flex-shrink-0">
                        <div class="w-32 h-32 rounded-2xl overflow-hidden bg-gradient-to-br from-blue-100 to-purple-100">
                            @if($member->photo)
                                <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-5xl font-bold text-blue-600">
                                    {{ substr($member->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $member->name }}</h3>
                        <p class="text-blue-600 font-medium mb-4">{{ $member->position }}</p>
                        <p class="text-gray-600 leading-relaxed">{{ $member->bio ?? 'No bio available.' }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-12">
                <p class="text-gray-500">No team members found.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Why Choose Us</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">What Sets Us Apart</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Expertise</h3>
                <p class="text-gray-600">Years of combined experience across multiple industries and business challenges.</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Dedication</h3>
                <p class="text-gray-600">We treat every client's business as if it were our own.</p>
            </div>

            <div class="text-center p-6">
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Results</h3>
                <p class="text-gray-600">Measurable outcomes and tangible growth for our clients.</p>
            </div>
        </div>
    </div>
</section>

@endsection
