@extends('layouts.siswa')

@section('title', 'Pengumuman')

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900">Pengumuman</h2>
            <p class="text-gray-500 text-sm mt-1">Informasi terbaru dari perpustakaan sekolah.</p>
        </div>
        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">{{ $pengumumans->total() }} pengumuman</span>
    </div>

    <form action="{{ route('siswa.pengumuman.index') }}" method="GET"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-3 mb-4 flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari pengumuman..."
                   class="w-full text-sm border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 sm:flex-none text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-opacity hover:opacity-90" style="background: #111827;">
                Cari
            </button>
            @if(request()->filled('search'))
                <a href="{{ route('siswa.pengumuman.index') }}"
                   class="inline-flex items-center justify-center text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 px-4 py-2.5 rounded-xl">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="space-y-3">
        @forelse($pengumumans as $p)
            <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-6">
                <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                    <h3 class="text-lg font-bold text-gray-800">{{ $p->judul }}</h3>
                    <span class="text-xs text-gray-500">
                        <i class="fa-regular fa-calendar mr-1"></i>
                        {{ ($p->published_at ?? $p->created_at)->format('d M Y H:i') }}
                    </span>
                </div>
                <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $p->isi }}</div>
                <div class="text-xs text-gray-400 mt-4">
                    <i class="fa-solid fa-user-pen mr-1"></i> {{ $p->author->name ?? 'Perpustakaan' }}
                </div>
            </article>
        @empty
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center">
                <i class="fa-solid fa-bullhorn text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-sm">
                    {{ request()->filled('search') ? 'Tidak ada pengumuman yang cocok.' : 'Belum ada pengumuman.' }}
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $pengumumans->links() }}</div>
@endsection
