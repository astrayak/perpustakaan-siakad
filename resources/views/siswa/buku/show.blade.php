@extends('layouts.siswa')

@section('content')
    <div class="mb-5 flex items-center gap-3">
        <a href="{{ route('siswa.buku.index') }}" class="w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-600 hover:text-[#111827] transition-colors">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Detail Buku</h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-6">
        <div class="flex flex-col md:flex-row gap-6">

            <!-- Cover -->
            <div class="w-full md:w-1/3 shrink-0">
                <div class="w-full max-w-[220px] mx-auto aspect-[3/4] bg-gray-100 rounded-xl overflow-hidden shadow-md flex items-center justify-center text-gray-300">
                    @if($buku->cover_url)
                        <img src="{{ $buku->cover_url }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover">
                    @else
                        <i class="fa-solid fa-book text-6xl"></i>
                    @endif
                </div>
            </div>

            <!-- Info -->
            <div class="w-full md:w-2/3 flex flex-col">
                <span class="bg-gray-100 text-[#111827] text-xs font-bold px-2.5 py-1 rounded-lg w-fit mb-2">
                    {{ $buku->kategori->nama_kategori }}
                </span>

                <h1 class="text-2xl font-bold text-gray-900 leading-tight">{{ $buku->judul }}</h1>
                <p class="text-sm text-gray-500 mt-1 mb-4">{{ $buku->penulis }}</p>

                <div class="grid grid-cols-2 gap-3 mb-4 text-xs">
                    <div class="bg-gray-50 p-3 rounded-xl">
                        <p class="text-gray-500 mb-0.5">Penerbit</p>
                        <p class="font-semibold text-gray-800">{{ $buku->penerbit ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-xl">
                        <p class="text-gray-500 mb-0.5">Tahun Terbit</p>
                        <p class="font-semibold text-gray-800">{{ $buku->tahun_terbit ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-xl">
                        <p class="text-gray-500 mb-0.5">Lokasi Rak</p>
                        <p class="font-semibold text-gray-800">{{ $buku->lokasi_rak ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-xl">
                        <p class="text-gray-500 mb-0.5">Stok Tersedia</p>
                        <p class="font-bold text-[#111827] text-base">{{ $buku->stok_tersedia }}</p>
                    </div>
                </div>

                <div class="mb-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-1.5 border-b pb-1.5">Sinopsis</h3>
                    <p class="text-sm text-gray-600 leading-relaxed text-justify">
                        {{ $buku->deskripsi ?? 'Belum ada sinopsis untuk buku ini.' }}
                    </p>
                </div>

                <div class="mt-auto">
                    @if($buku->stok_tersedia > 0)
                        <form action="{{ route('siswa.peminjaman.pinjam') }}" method="POST">
                            @csrf
                            <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                            <button type="submit" class="w-full bg-[#111827] hover:bg-[#1f2937] text-white py-3 rounded-xl font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-hand-holding-hand"></i> Pinjam Buku Sekarang
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl font-bold text-sm cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Buku digital -->
        @if($buku->file_digital)
            <div class="mt-6 border-t pt-5">
                <h3 class="font-bold text-sm mb-2.5 text-gray-800">
                    <i class="fa-solid fa-book-open text-[#111827] mr-1.5"></i> Baca Buku Digital
                </h3>

                <div class="relative w-full h-[480px] border border-gray-200 rounded-xl overflow-hidden bg-gray-100 shadow-inner" oncontextmenu="return false;">
                    <iframe src="{{ asset('storage/' . $buku->file_digital) }}#toolbar=0&navpanes=0&scrollbar=0" class="w-full h-full" style="pointer-events: none;"></iframe>
                    <div class="absolute inset-0 z-10" style="background: transparent;"></div>
                </div>

                <p class="text-[11px] text-red-500 mt-2 font-semibold bg-red-50 p-2 rounded-lg inline-block">
                    <i class="fa-solid fa-lock"></i> Buku ini dilindungi hak cipta. Dilarang menyalin, mengunduh, atau menyebarluaskannya.
                </p>
            </div>
        @endif
    </div>
@endsection
