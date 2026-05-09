{{--
    ============================================================
    VIEW — users/index.blade.php (Daftar User)
    ============================================================
    Menampilkan daftar semua user dengan fitur:
    - Pagination otomatis Laravel
    - Tombol tambah, edit, hapus
    - Flash message sukses/error

    Data dari UserController::index():
    - $users → koleksi user dengan pagination (LengthAwarePaginator)
    ============================================================
--}}
@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')

    {{-- Header + Tombol Tambah --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.5rem; font-weight:700;">Manajemen User</h1>
            <p style="color:#64748b; font-size:.875rem; margin-top:.25rem;">
                Total {{ $users->total() }} user terdaftar
            </p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Tambah User
        </a>
    </div>

    {{-- Tabel User --}}
    <div style="background:#fff; border-radius:.75rem; padding:1.5rem; box-shadow:0 1px 4px rgba(0,0,0,.08);">
        <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
            <thead>
                <tr style="border-bottom:2px solid #e2e8f0;">
                    <th style="text-align:left; padding:.75rem .5rem; color:#64748b;">No</th>
                    <th style="text-align:left; padding:.75rem .5rem; color:#64748b;">Nama</th>
                    <th style="text-align:left; padding:.75rem .5rem; color:#64748b;">Email</th>
                    <th style="text-align:left; padding:.75rem .5rem; color:#64748b;">Bergabung</th>
                    <th style="text-align:center; padding:.75rem .5rem; color:#64748b;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr style="border-bottom:1px solid #f1f5f9; transition:.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                        <td style="padding:.75rem .5rem; color:#94a3b8;">{{ $users->firstItem() + $loop->index }}</td>
                        <td style="padding:.75rem .5rem; font-weight:500;">{{ $user->name }}</td>
                        <td style="padding:.75rem .5rem; color:#64748b;">{{ $user->email }}</td>
                        <td style="padding:.75rem .5rem; color:#64748b;">{{ $user->created_at->format('d M Y') }}</td>
                        <td style="padding:.75rem .5rem; text-align:center;">
                            {{-- Edit --}}
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-primary" style="font-size:.75rem; padding:.35rem .75rem; margin-right:.25rem;">
                                Edit
                            </a>
                            {{-- Delete (menggunakan form POST karena HTML tidak support DELETE) --}}
                            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="font-size:.75rem; padding:.35rem .75rem;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:2rem; text-align:center; color:#94a3b8;">
                            Belum ada user. <a href="{{ route('users.create') }}" style="color:#3b82f6;">Tambah sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination — Laravel generate otomatis --}}
        <div style="margin-top:1.5rem;">
            {{ $users->links() }}
        </div>
    </div>

@endsection
