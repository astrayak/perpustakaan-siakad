@extends('layouts.siswa')

@section('title', 'Katalog Buku')

@section('content')
    @php
        $adaFilter = request()->filled('search') || request()->filled('kategori_id') || request()->boolean('digital');
    @endphp

    {{-- Banner --}}
    <div class="relative overflow-hidden rounded-3xl p-6 md:p-8 bg-white border border-gray-200 mb-5"
        <i class="fa-solid fa-book-open-reader absolute -right-4 -bottom-6 text-[120px] text-gray-100"></i>
        <div class="relative max-w-xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500">Koleksi Perpustakaan</p>
            <h2 class="text-2xl md:text-3xl font-extrabold mt-1 leading-tight text-gray-900">Temukan bacaan berikutnya</h2>
            <p class="text-sm text-gray-500 mt-1.5">Cari berdasarkan judul atau penulis, saring per kategori, dan pinjam langsung.</p>
        </div>
    </div>

    {{-- Filter --}}
    <form action="{{ route('siswa.buku.index') }}" method="GET"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-3 md:p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-[1.6fr_1fr_auto] gap-2.5 items-center">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau penerbit..."
                       class="w-full text-sm border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400">
            </div>

            <select name="kategori_id" class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 md:flex-none inline-flex items-center justify-center gap-2 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-opacity hover:opacity-90"
                        style="background: #111827;">
                    <i class="fa-solid fa-sliders"></i> Terapkan
                </button>
                @if($adaFilter)
                    <a href="{{ route('siswa.buku.index') }}"
                       class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 px-4 py-2.5 rounded-xl">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </a>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 mt-2.5">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600">
                <input type="checkbox" name="digital" value="1" onchange="this.form.submit()"
                       class="rounded border-gray-300 text-gray-900 focus:ring-gray-900" @checked(request()->boolean('digital'))>
                Hanya koleksi digital (PDF)
            </label>

            <p class="text-xs text-gray-400">
                <b class="text-gray-700">{{ $bukus->total() }}</b> buku ditemukan
                @if(request('search'))
                    untuk “{{ request('search') }}”
                @endif
            </p>
        </div>
    </form>

    {{-- Grid buku --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($bukus as $buku)
            <div class="cull-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition-shadow group">
                <a href="{{ route('siswa.buku.show', $buku->id) }}" class="bg-gray-100 flex items-center justify-center text-gray-300 relative overflow-hidden block" style="height:190px;">
                    @if($buku->cover_url)
                        <img src="{{ $buku->cover_url }}" alt="{{ $buku->judul }}" loading="lazy" decoding="async" class="group-hover:scale-105 transition-transform duration-500" style="width:100%;height:100%;object-fit:cover;display:block;">
                    @else
                        <i class="fa-solid fa-book text-5xl group-hover:scale-105 transition-transform duration-300"></i>
                    @endif

                    <span class="absolute top-2.5 right-2.5 bg-white/95 backdrop-blur text-gray-900 text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm">
                        {{ $buku->kategori->nama_kategori }}
                    </span>

                    @if($buku->is_digital)
                        <span class="absolute top-2.5 left-2.5 bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm">
                            <i class="fa-solid fa-file-pdf mr-1"></i> Digital
                        </span>
                    @endif
                </a>

                <div class="p-4 flex-1 flex flex-col">
                    <a href="{{ route('siswa.buku.show', $buku->id) }}" class="hover:text-gray-900 transition-colors">
                        <h3 class="font-bold text-base text-gray-800 leading-tight mb-1 line-clamp-2" title="{{ $buku->judul }}">{{ $buku->judul }}</h3>
                    </a>
                    <p class="text-xs text-gray-500">{{ $buku->penulis }}</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">{{ $buku->penerbit }} {{ $buku->tahun_terbit ? '('.$buku->tahun_terbit.')' : '' }}</p>

                    <div class="mt-auto pt-3 flex items-center justify-between">
                        <span class="text-[11px] text-gray-400">Stok tersedia</span>
                        <span class="bg-gray-100 text-gray-900 font-bold text-xs px-2.5 py-1 rounded-lg">{{ $buku->stok_tersedia }}</span>
                    </div>

                    <form action="{{ route('siswa.peminjaman.pinjam') }}" method="POST" class="mt-2.5">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit" class="w-full text-white py-2.5 rounded-xl text-sm font-semibold shadow-sm transition-opacity hover:opacity-90 flex items-center justify-center gap-2"
                                style="background: #111827;">
                            <i class="fa-solid fa-hand-holding-hand"></i> Pinjam Buku
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-10 rounded-2xl text-center border border-gray-100">
                <i class="fa-solid fa-box-open text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-bold text-gray-700">Tidak ada buku yang cocok</h3>
                <p class="text-gray-500 text-sm mt-1">Coba ubah kata kunci atau filter kategori.</p>
                <a href="{{ route('siswa.buku.index') }}" class="inline-block mt-3 text-sm font-bold text-gray-900 hover:underline">Lihat semua buku</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $bukus->links() }}</div>
@endsection
