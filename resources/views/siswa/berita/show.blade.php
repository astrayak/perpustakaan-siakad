@extends('layouts.siswa')

@section('title', $berita->judul)

@section('content')
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('siswa.beranda') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#111827] mb-4">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <article class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            @if($berita->gambarUrl())
                <img src="{{ $berita->gambarUrl() }}" alt="{{ $berita->judul }}" class="w-full h-56 object-cover">
            @else
                <div class="h-32 bg-gradient-to-br from-[#111827] to-[#4b5563] grid place-items-center text-white/30">
                    <i class="fa-solid fa-newspaper text-5xl"></i>
                </div>
            @endif

            <div class="p-5 md:p-7">
                <div class="flex flex-wrap items-center gap-3 text-[11px] text-gray-400 mb-2">
                    <span class="font-bold text-[#111827] bg-gray-100 px-2.5 py-1 rounded-lg">Berita</span>
                    <span><i class="fa-regular fa-calendar mr-1"></i>{{ ($berita->published_at ?? $berita->created_at)->format('d M Y H:i') }}</span>
                    <span><i class="fa-solid fa-user-pen mr-1"></i>{{ $berita->author->name ?? 'Perpustakaan' }}</span>
                </div>

                <h1 class="text-2xl font-extrabold text-gray-900 leading-snug">{{ $berita->judul }}</h1>

                @if($berita->ringkasan)
                    <p class="text-sm text-gray-500 mt-2 italic">{{ $berita->ringkasan }}</p>
                @endif

                <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-line mt-4">{{ $berita->isi }}</div>

                @if($berita->isLink() && $berita->url)
                    <a href="{{ $berita->url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-4 py-2.5 rounded-xl mt-5">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Berita Asli
                    </a>
                @endif
            </div>
        </article>

        @if($lainnya->isNotEmpty())
            <div class="mt-6">
                <h2 class="text-sm font-bold text-gray-800 mb-3">Berita Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($lainnya as $item)
                        <a href="{{ $item->isLink() ? $item->url : route('siswa.berita.show', $item) }}"
                           @if($item->isLink()) target="_blank" rel="noopener" @endif
                           class="bg-white rounded-xl border border-gray-100 p-3.5 hover:shadow-md transition-shadow">
                            <p class="text-xs font-bold text-gray-800 line-clamp-2">{{ $item->judul }}</p>
                            <p class="text-[10px] text-gray-400 mt-1.5">{{ ($item->published_at ?? $item->created_at)->format('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
