{{--
    Halaman Contact — Green & White Modern Theme
--}}
@extends('frontend.layouts.app')

@section('title', 'Contact Us')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #052e16 0%, #064e3b 50%, #047857 100%);
        position: relative; overflow: hidden;
    }
    .contact-form-card {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #f0fdf4;
        box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        padding: 2.5rem;
    }
    .form-input {
        width: 100%;
        padding: 0.875rem 1.125rem;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        font-size: 0.9rem;
        transition: all 0.2s;
        outline: none;
        color: #1f2937;
        background: #fafafa;
    }
    .form-input:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 4px rgba(34,197,94,0.1);
        background: #fff;
    }
    .form-input::placeholder { color: #9ca3af; }
    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    .form-error { color: #ef4444; font-size: 0.8rem; margin-top: 0.4rem; font-weight: 500; }
    .btn-submit {
        width: 100%;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        padding: 1rem;
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: #fff;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        border: none; cursor: pointer;
        transition: all 0.25s;
        box-shadow: 0 8px 24px rgba(34,197,94,0.35);
    }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(34,197,94,0.45); }
    .contact-info-item {
        display: flex; align-items: flex-start; gap: 1rem;
        padding: 1.25rem;
        background: #fff;
        border-radius: 16px;
        border: 1px solid #f0fdf4;
        transition: all 0.2s;
    }
    .contact-info-item:hover { border-color: #86efac; box-shadow: 0 8px 24px rgba(22,163,74,0.08); }
    .contact-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    }
    .social-btn {
        width: 40px; height: 40px;
        border-radius: 10px;
        background: #f0fdf4;
        display: flex; align-items: center; justify-content: center;
        color: #16a34a;
        transition: all 0.2s;
    }
    .social-btn:hover { background: linear-gradient(135deg,#16a34a,#22c55e); color: #fff; transform: translateY(-2px); }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<section class="page-header text-white py-24">
    <div class="absolute inset-0 opacity-5" style="background-image:url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2322c55e' fill-opacity='1' fill-rule='evenodd'%3E%3Ccircle cx='4' cy='4' r='2'/%3E%3C/g%3E%3C/svg%3E\");"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest mb-5" style="background:rgba(34,197,94,0.2); color:#86efac; border:1px solid rgba(34,197,94,0.3)">Get In Touch</span>
        <h1 class="text-4xl md:text-5xl font-black mb-4">Contact <span style="background:linear-gradient(90deg,#4ade80,#86efac); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Us</span></h1>
        <p class="text-green-100/70 text-lg max-w-2xl mx-auto">
            Have a question or want to discuss a project? We'd love to hear from you.
        </p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 50L1440 50L1440 10C1200 40 960 50 720 35C480 20 240 5 0 25L0 50Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

{{-- Contact Section --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12 items-start">

            {{-- Contact Form --}}
            <div class="lg:col-span-3 contact-form-card reveal">
                <h2 class="text-2xl font-black text-gray-900 mb-2">Send Us a Message</h2>
                <p class="text-gray-400 text-sm mb-8">Fill in the form below and we'll get back to you within 24 hours.</p>

                {{-- Success Message --}}
                @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-green-700 font-medium text-sm">{{ session('success') }}</p>
                </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="form-input @error('name') border-red-400 @enderror"
                               placeholder="John Doe">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="form-input @error('email') border-red-400 @enderror"
                               placeholder="john@example.com">
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" rows="6" required
                                  class="form-input @error('message') border-red-400 @enderror"
                                  placeholder="Tell us about your project or question...">{{ old('message') }}</textarea>
                        @error('message')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-submit">
                        Send Message
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-2 reveal">
                <h2 class="text-2xl font-black text-gray-900 mb-2">Get in Touch</h2>
                <p class="text-gray-400 text-sm mb-8">We're always happy to talk. Reach out through any channel below.</p>

                <div class="space-y-4">
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm">Email</h3>
                            <p class="text-gray-600 text-sm">info@cloverastudio.com</p>
                            <p class="text-gray-400 text-xs mt-0.5">We reply within 24 hours</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm">Phone</h3>
                            <p class="text-gray-600 text-sm">+62 812 3456 7890</p>
                            <p class="text-gray-400 text-xs mt-0.5">Mon–Fri, 9AM–6PM (WIB)</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg class="w-6 h-6 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm">Office</h3>
                            <p class="text-gray-600 text-sm">Jl. Sudirman No. 123</p>
                            <p class="text-gray-400 text-xs mt-0.5">Jakarta Selatan, 12190</p>
                        </div>
                    </div>
                </div>

                {{-- Social Links --}}
                <div class="mt-8 pt-8 border-t border-green-50">
                    <h3 class="font-bold text-gray-900 text-sm mb-4">Follow Us</h3>
                    <div class="flex gap-3">
                        <a href="#" class="social-btn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="social-btn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="social-btn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
