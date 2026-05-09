{{--
    ============================================================
    VIEW — dashboard/index.blade.php
    ============================================================
    Halaman utama setelah user berhasil login.
    Menggunakan data yang dikirim dari DashboardController::index().

    Data yang tersedia (dari Controller):
    - $totalUsers   → jumlah total user
    - $recentUsers  → 5 user terbaru
    - $currentUser  → user yang sedang login

    ALUR:
    GET /dashboard → DashboardController::index()
      → query DB → compact($data) → view ini → render HTML
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Header --}}
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 1.75rem; font-weight: 700;">
            👋 Selamat datang, {{ $currentUser->name }}!
        </h1>
        <p style="color: #64748b; margin-top: .5rem;">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>

    {{-- Statistik Cards --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

        {{-- Card: Total User --}}
        <div style="background:#fff; border-radius:.75rem; padding:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,.08); border-left: 4px solid #3b82f6;">
            <p style="font-size:.875rem; color:#64748b; margin-bottom:.5rem;">Total Users</p>
            <p style="font-size:2rem; font-weight:700; color:#1e293b;">{{ $totalUsers }}</p>
        </div>

        {{-- Card: User Login --}}
        <div style="background:#fff; border-radius:.75rem; padding:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,.08); border-left: 4px solid #10b981;">
            <p style="font-size:.875rem; color:#64748b; margin-bottom:.5rem;">Login Sebagai</p>
            <p style="font-size:1rem; font-weight:600; color:#1e293b;">{{ $currentUser->email }}</p>
        </div>

    </div>

    {{-- Tabel User Terbaru --}}
    <div style="background:#fff; border-radius:.75rem; padding:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,.08);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
            <h2 style="font-size:1rem; font-weight:600;">User Terbaru</h2>
            <a href="{{ route('users.index') }}" class="btn btn-primary">Lihat Semua</a>
        </div>

        <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
            <thead>
                <tr style="border-bottom:2px solid #e2e8f0;">
                    <th style="text-align:left; padding:.5rem; color:#64748b; font-weight:500;">#</th>
                    <th style="text-align:left; padding:.5rem; color:#64748b; font-weight:500;">Nama</th>
                    <th style="text-align:left; padding:.5rem; color:#64748b; font-weight:500;">Email</th>
                    <th style="text-align:left; padding:.5rem; color:#64748b; font-weight:500;">Bergabung</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop menggunakan Blade directive @foreach --}}
                @forelse ($recentUsers as $index => $user)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:.625rem .5rem; color:#94a3b8;">{{ $index + 1 }}</td>
                        <td style="padding:.625rem .5rem; font-weight:500;">{{ $user->name }}</td>
                        <td style="padding:.625rem .5rem; color:#64748b;">{{ $user->email }}</td>
                        <td style="padding:.625rem .5rem; color:#64748b;">{{ $user->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    {{-- Tampil jika tidak ada data --}}
                    <tr>
                        <td colspan="4" style="padding:1rem; text-align:center; color:#94a3b8;">
                            Belum ada user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
