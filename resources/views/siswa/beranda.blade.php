@extends('layouts.siswa')

@section('title', 'Beranda')

@section('content')
    @php
        $jam = (int) now()->format('H');
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
        $namaDepan = \Illuminate\Support\Str::of(auth()->user()->name ?? 'Siswa')->explode(' ')->first();
        $beritaUtama = $beritas->first();
        $beritaLain = $beritas->slice(1);
        $beritaPopup = $beritas->mapWithKeys(function ($berita) {
            return [$berita->id => [
                'judul' => $berita->judul,
                'gambar' => $berita->gambarUrl(),
                'ringkasan' => $berita->ringkasan,
                'isi' => $berita->isi,
                'url' => $berita->url,
                'jenis' => $berita->jenis,
                'tanggal' => ($berita->published_at ?? $berita->created_at)->translatedFormat('d M Y'),
                'penulis' => $berita->author->name ?? 'Perpustakaan',
            ]];
        });
    @endphp

    {{-- ============ HERO ============ --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 mb-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-center">
            <div class="lg:col-span-2">
                <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <i class="fa-regular fa-calendar"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>

                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-2">
                    {{ $sapaan }}, {{ $namaDepan }}
                </h1>
                <p class="text-sm text-gray-500 mt-1.5 max-w-lg">
                    Pantau pinjaman Anda, baca berita perpustakaan, dan temukan koleksi terbaru.
                </p>

                <div class="flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('siswa.buku.index') }}"
                       class="inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-magnifying-glass"></i> Jelajahi Katalog
                    </a>
                    <a href="{{ route('siswa.peminjaman.index') }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Saya
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <div class="rounded-xl border border-gray-200 p-3">
                    <p class="text-xs text-gray-500">Pinjaman aktif</p>
                    <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $pinjamanAktif }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 p-3">
                    <p class="text-xs text-gray-500">Total riwayat</p>
                    <p class="text-2xl font-extrabold text-gray-900 leading-none mt-1">{{ $totalRiwayat }}</p>
                </div>
                <div class="col-span-2 rounded-xl border border-gray-200 px-3 py-2.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-xs text-gray-500">Denda belum dibayar</p>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">
                            {{ $totalDenda > 0 ? 'Rp '.number_format($totalDenda, 0, ',', '.') : 'Tidak ada' }}
                        </p>
                    </div>
                    <i class="fa-solid {{ $totalDenda > 0 ? 'fa-triangle-exclamation text-amber-500' : 'fa-circle-check text-emerald-500' }}"></i>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STATISTIK ============ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
        @foreach([
            ['label' => 'Pinjaman Aktif', 'nilai' => $pinjamanAktif, 'ikon' => 'fa-hand-holding-hand', 'catatan' => 'Sedang berjalan'],
            ['label' => 'Riwayat Pinjam', 'nilai' => $totalRiwayat, 'ikon' => 'fa-clock-rotate-left', 'catatan' => 'Sepanjang waktu'],
            ['label' => 'Koleksi Buku', 'nilai' => $totalBuku, 'ikon' => 'fa-book', 'catatan' => 'Siap dipinjam'],
            ['label' => 'Kategori', 'nilai' => $totalKategori, 'ikon' => 'fa-layer-group', 'catatan' => 'Ragam koleksi'],
        ] as $stat)
            <div class="bg-white rounded-2xl border border-gray-200 p-3.5">
                <span class="w-9 h-9 rounded-lg grid place-items-center text-sm bg-gray-100 text-gray-700 mb-2">
                    <i class="fa-solid {{ $stat['ikon'] }}"></i>
                </span>
                <p class="text-2xl font-extrabold text-gray-900 leading-none">{{ number_format($stat['nilai'], 0, ',', '.') }}</p>
                <p class="text-xs font-semibold text-gray-600 mt-1.5">{{ $stat['label'] }}</p>
                <p class="text-xs text-gray-400">{{ $stat['catatan'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- ============ PINJAMAN BERJALAN + AKSES CEPAT ============ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
        <div class="lg:col-span-2">
            @if($pinjamanBerjalan)
                @php
                    $jatuhTempo = $pinjamanBerjalan->tanggal_jatuh_tempo->copy()->startOfDay();
                    $sisaHari = (int) now()->startOfDay()->diffInDays($jatuhTempo, false);
                    $mulaiPinjam = $pinjamanBerjalan->tanggal_pinjam->copy()->startOfDay();
                    $totalHari = max(1, (int) $mulaiPinjam->diffInDays($jatuhTempo));
                    $lewatHari = max(0, (int) $mulaiPinjam->diffInDays(now()->startOfDay()));
                    $persen = min(100, (int) round($lewatHari / $totalHari * 100));
                    $terlambat = $sisaHari < 0;
                    $hariTerlambat = $pinjamanBerjalan->hariTerlambat();
                    $tarifDenda = \App\Models\Pengaturan::dendaPerHari();
                    $dendaBerjalan = $pinjamanBerjalan->dendaBerjalan();
                @endphp

                <div class="h-full bg-white rounded-2xl border border-gray-200 overflow-hidden">
                    <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100">
                        <h3 class="text-sm font-extrabold text-gray-900"><i class="fa-solid fa-bookmark mr-1.5 text-gray-400"></i> Pinjaman Berjalan</h3>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $terlambat ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-600' }}">
                            {{ $pinjamanBerjalan->status === 'menunggu_diambil' ? 'Menunggu diambil' : ($terlambat ? 'Terlambat' : 'Dipinjam') }}
                        </span>
                    </div>

                    <div class="p-4 flex flex-col sm:flex-row gap-4">
                        <div class="shrink-0 rounded-lg overflow-hidden bg-gray-100" style="width:76px;height:108px;">
                            @if($pinjamanBerjalan->buku?->cover_url)
                                <img src="{{ $pinjamanBerjalan->buku->cover_url }}" alt="{{ $pinjamanBerjalan->buku->judul }}"
                                     style="width:100%;height:100%;object-fit:cover;display:block;">
                            @else
                                <span class="w-full h-full grid place-items-center text-gray-400"><i class="fa-solid fa-book"></i></span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-gray-900 leading-snug">{{ $pinjamanBerjalan->buku?->judul ?? 'Buku' }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $pinjamanBerjalan->buku?->penulis }}</p>

                            <div class="grid grid-cols-2 gap-2 mt-3">
                                <div class="rounded-lg bg-gray-50 px-3 py-2">
                                    <p class="text-xs text-gray-400">Jatuh tempo</p>
                                    <p class="text-xs font-bold {{ $terlambat ? 'text-red-500' : 'text-gray-700' }}">
                                        {{ $pinjamanBerjalan->tanggal_jatuh_tempo->format('d M Y') }}
                                    </p>
                                </div>
                                <div class="rounded-lg bg-gray-50 px-3 py-2">
                                    <p class="text-xs text-gray-400">Sisa waktu</p>
                                    <p class="text-xs font-bold {{ $terlambat ? 'text-red-500' : 'text-gray-700' }}">
                                        {{ $terlambat ? 'Lewat '.abs($sisaHari).' hari' : $sisaHari.' hari lagi' }}
                                    </p>
                                </div>
                            </div>

                            <div class="h-1.5 rounded-full bg-gray-100 mt-3 overflow-hidden">
                                <div class="h-full rounded-full {{ $terlambat ? 'bg-red-500' : 'bg-gray-900' }}" style="width: {{ $persen }}%;"></div>
                            </div>

                            {{-- Denda keterlambatan: Rp7.000 per hari terlewat --}}
                            <div class="mt-3 flex items-start justify-between gap-3 rounded-lg border px-3 py-2 {{ $hariTerlambat > 0 ? 'border-red-200 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                                <div>
                                    <p class="text-xs text-gray-500">Denda keterlambatan</p>
                                    @if($hariTerlambat > 0)
                                        <p class="text-sm font-extrabold text-red-600">Rp {{ number_format($dendaBerjalan, 0, ',', '.') }}</p>
                                        <p class="text-[10px] text-red-500">
                                            {{ $hariTerlambat }} hari terlewat × Rp {{ number_format($tarifDenda, 0, ',', '.') }} per hari
                                        </p>
                                    @else
                                        <p class="text-sm font-extrabold text-gray-800">Rp 0</p>
                                        <p class="text-[10px] text-gray-400">
                                            Rp {{ number_format($tarifDenda, 0, ',', '.') }} per hari bila melewati jatuh tempo
                                        </p>
                                    @endif
                                </div>
                                <i class="fa-solid {{ $hariTerlambat > 0 ? 'fa-triangle-exclamation text-red-500' : 'fa-circle-info text-gray-400' }} mt-1"></i>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 pb-4">
                        @if($pinjamanBerjalan->status === 'menunggu_diambil')
                            <a href="{{ route('siswa.peminjaman.qr', $pinjamanBerjalan->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-gray-900 hover:bg-gray-800 text-white py-2.5 rounded-xl text-sm font-bold transition-colors">
                                <i class="fa-solid fa-qrcode"></i> Tampilkan QR Pengambilan
                            </a>
                        @else
                            <a href="{{ route('siswa.peminjaman.qr_kembali', $pinjamanBerjalan->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-gray-900 hover:bg-gray-800 text-white py-2.5 rounded-xl text-sm font-bold transition-colors">
                                <i class="fa-solid fa-rotate-left"></i> QR Pengembalian
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="h-full bg-white rounded-2xl border border-gray-200 p-5 flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-700 grid place-items-center mb-3">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>
                        <h3 class="text-base font-extrabold text-gray-900">Belum ada pinjaman berjalan</h3>
                        <p class="text-sm text-gray-500 mt-1 max-w-md">
                            Waktu yang tepat untuk mulai membaca. Pilih buku favorit Anda di katalog. Masa pinjam berlaku 7 hari.
                        </p>
                    </div>
                    <a href="{{ route('siswa.buku.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-bold text-white bg-gray-900 hover:bg-gray-800 px-4 py-2.5 rounded-xl w-fit mt-4 transition-colors">
                        <i class="fa-solid fa-plus"></i> Cari Buku Sekarang
                    </a>
                </div>
            @endif
        </div>

        {{-- Akses cepat --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-4">
            <h3 class="text-sm font-extrabold text-gray-900 mb-3">Akses Cepat</h3>
            <div class="grid grid-cols-2 gap-2">
                @foreach([
                    ['route' => 'siswa.buku.index', 'label' => 'Katalog', 'ikon' => 'fa-book-open'],
                    ['route' => 'siswa.peminjaman.index', 'label' => 'Riwayat', 'ikon' => 'fa-clock-rotate-left'],
                    ['route' => 'siswa.pengumuman.index', 'label' => 'Pengumuman', 'ikon' => 'fa-bullhorn'],
                    ['route' => 'siswa.bantuan.index', 'label' => 'Bantuan', 'ikon' => 'fa-headset'],
                ] as $cepat)
                    <a href="{{ route($cepat['route']) }}"
                       class="flex flex-col gap-2 rounded-xl border border-gray-200 px-3 py-3 hover:bg-gray-50 transition-colors">
                        <span class="w-8 h-8 rounded-lg grid place-items-center text-xs bg-gray-100 text-gray-700">
                            <i class="fa-solid {{ $cepat['ikon'] }}"></i>
                        </span>
                        <span class="text-xs font-bold text-gray-700">{{ $cepat['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="mt-3 rounded-xl bg-gray-50 border border-gray-200 px-3 py-2.5">
                <p class="text-xs font-bold text-gray-700"><i class="fa-solid fa-lightbulb mr-1"></i> Butuh bantuan?</p>
                <p class="text-xs text-gray-500 mt-0.5">Tanyakan kepada asisten virtual perpustakaan kapan saja melalui menu Bantuan.</p>
            </div>
        </div>
    </div>

    {{-- ============ BERITA + PENGUMUMAN ============ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
        <section class="lg:col-span-2">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-extrabold text-gray-900"><i class="fa-regular fa-newspaper mr-2 text-gray-400"></i>Berita Terkini</h3>
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $beritas->count() }} terbaru</span>
            </div>

            @if($beritaUtama)
                @php
                    $tautanUtama = $beritaUtama->isLink() ? $beritaUtama->url : route('siswa.berita.show', $beritaUtama);
                @endphp
                <article class="bg-white rounded-2xl border border-gray-200 overflow-hidden mb-3">
                    <a href="{{ $tautanUtama }}" @if($beritaUtama->isLink()) target="_blank" rel="noopener" @endif
                       data-berita-id="{{ $beritaUtama->id }}"
                       class="block relative overflow-hidden bg-gray-100" style="height:220px;">
                        @if($beritaUtama->gambarUrl())
                            <img src="{{ $beritaUtama->gambarUrl() }}" alt="{{ $beritaUtama->judul }}"
                                 style="width:100%;height:100%;object-fit:cover;display:block;">
                        @else
                            <span class="absolute inset-0 grid place-items-center text-gray-400">
                                <i class="fa-solid fa-newspaper text-4xl"></i>
                            </span>
                        @endif
                        <span class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-lg bg-white text-gray-700">
                            {{ $beritaUtama->isLink() ? 'Tautan' : 'Berita Utama' }}
                        </span>
                    </a>
                    <div class="p-4">
                        <a href="{{ $tautanUtama }}" @if($beritaUtama->isLink()) target="_blank" rel="noopener" @endif
                           data-berita-id="{{ $beritaUtama->id }}"
                           class="font-extrabold text-lg text-gray-900 leading-snug hover:text-gray-700">
                            {{ $beritaUtama->judul }}
                        </a>
                        <p class="text-sm text-gray-500 mt-1.5 line-clamp-2">
                            {{ \Illuminate\Support\Str::limit($beritaUtama->ringkasan ?: strip_tags($beritaUtama->isi), 160) }}
                        </p>
                        <div class="flex items-center justify-between mt-3 text-xs text-gray-400">
                            <span><i class="fa-regular fa-calendar mr-1"></i>{{ ($beritaUtama->published_at ?? $beritaUtama->created_at)->format('d M Y') }}</span>
                            <a href="{{ $tautanUtama }}" @if($beritaUtama->isLink()) target="_blank" rel="noopener" @endif data-berita-id="{{ $beritaUtama->id }}" class="font-bold text-gray-700 hover:underline">
                                Baca selengkapnya <i class="fa-solid fa-arrow-right ml-0.5"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            @if($beritaLain->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($beritaLain as $berita)
                        @php $tautan = $berita->isLink() ? $berita->url : route('siswa.berita.show', $berita); @endphp
                        <article class="bg-white rounded-2xl border border-gray-200 overflow-hidden flex">
                            <a href="{{ $tautan }}" @if($berita->isLink()) target="_blank" rel="noopener" @endif
                               data-berita-id="{{ $berita->id }}"
                               class="shrink-0 bg-gray-100 relative overflow-hidden block" style="width:84px;height:84px;">
                                @if($berita->gambarUrl())
                                    <img src="{{ $berita->gambarUrl() }}" alt="{{ $berita->judul }}" loading="lazy" decoding="async"
                                         style="width:100%;height:100%;object-fit:cover;display:block;">
                                @else
                                    <span class="absolute inset-0 grid place-items-center text-gray-400"><i class="fa-regular fa-newspaper"></i></span>
                                @endif
                            </a>
                            <div class="p-3 min-w-0 flex flex-col">
                                <a href="{{ $tautan }}" @if($berita->isLink()) target="_blank" rel="noopener" @endif
                                   data-berita-id="{{ $berita->id }}"
                                   class="text-xs font-bold text-gray-800 leading-snug line-clamp-2 hover:text-gray-600">
                                    {{ $berita->judul }}
                                </a>
                                <span class="text-xs text-gray-400 mt-auto pt-1.5">
                                    {{ ($berita->published_at ?? $berita->created_at)->format('d M Y') }}
                                </span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if($beritas->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center">
                    <i class="fa-regular fa-newspaper text-3xl text-gray-300 mb-2"></i>
                    <p class="text-sm text-gray-500">Belum ada berita terbaru.</p>
                </div>
            @endif
        </section>

        <aside>
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-extrabold text-gray-900"><i class="fa-solid fa-bullhorn mr-2 text-gray-400"></i>Pengumuman</h3>
                <a href="{{ route('siswa.pengumuman.index') }}" class="text-xs font-bold text-gray-600 hover:underline">Lihat semua</a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                @forelse($pengumumans as $p)
                    <div class="relative pl-6 pb-4 last:pb-0">
                        @unless($loop->last)
                            <span class="absolute left-1 top-3 bottom-0 w-px bg-gray-200"></span>
                        @endunless
                        <span class="absolute left-0 top-1.5 w-2.5 h-2.5 rounded-full bg-gray-900"></span>

                        <a href="{{ route('siswa.pengumuman.index') }}" class="block">
                            <p class="text-xs font-bold text-gray-800 leading-snug">{{ $p->judul }}</p>
                            <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ \Illuminate\Support\Str::limit($p->isi, 100) }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="fa-regular fa-clock mr-1"></i>{{ ($p->published_at ?? $p->created_at)->diffForHumans() }}
                            </p>
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </aside>
    </div>

    {{-- ============ KOLEKSI TERBARU ============ --}}
    @if($bukuTerbaru->isNotEmpty())
        <section>
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-extrabold text-gray-900"><i class="fa-solid fa-book mr-2 text-gray-400"></i>Koleksi Terbaru</h3>
                <a href="{{ route('siswa.buku.index') }}" class="text-xs font-bold text-gray-600 hover:underline">
                    Semua buku <i class="fa-solid fa-arrow-right ml-0.5"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($bukuTerbaru as $buku)
                    <a href="{{ route('siswa.buku.show', $buku->id) }}"
                       class="cull-card bg-white rounded-2xl border border-gray-200 overflow-hidden hover:bg-gray-50 transition-colors">
                        <div class="bg-gray-100 relative overflow-hidden" style="height:150px;">
                            @if($buku->cover_url)
                                <img src="{{ $buku->cover_url }}" alt="{{ $buku->judul }}" loading="lazy" decoding="async"
                                     style="width:100%;height:100%;object-fit:cover;display:block;">
                            @else
                                <span class="absolute inset-0 grid place-items-center text-gray-400"><i class="fa-solid fa-book text-2xl"></i></span>
                            @endif
                            <span class="absolute top-2 left-2 text-xs font-semibold px-2 py-0.5 rounded bg-white text-gray-700">
                                {{ $buku->kategori->nama_kategori }}
                            </span>
                        </div>
                        <div class="p-3">
                            <p class="text-xs font-bold text-gray-800 leading-snug line-clamp-2">{{ $buku->judul }}</p>
                            <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $buku->penulis }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ============ POPUP BERITA ============ --}}
    <div id="beritaPopup" class="hidden fixed inset-0 z-50 p-3 sm:p-5 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/50" data-berita-tutup></div>
        <div class="relative bg-white w-full max-w-2xl rounded-2xl shadow-xl overflow-hidden flex flex-col"
             style="max-height: calc(100dvh - 1.5rem);">
                <div class="flex items-center justify-between px-4 md:px-5 py-3 border-b border-gray-100 shrink-0">
                    <p class="text-sm font-extrabold text-gray-900"><i class="fa-regular fa-newspaper mr-1.5"></i> Berita Perpustakaan</p>
                    <button type="button" data-berita-tutup class="w-8 h-8 grid place-items-center rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600" aria-label="Tutup berita">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="overflow-y-auto flex-1">
                    <div class="relative bg-gray-100" style="height: clamp(140px, 22vh, 220px);">
                        <img id="beritaPopupGambar" src="" alt="" class="hidden w-full h-full object-cover">
                        <span id="beritaPopupGambarKosong" class="absolute inset-0 grid place-items-center text-gray-400">
                            <i class="fa-solid fa-newspaper text-4xl"></i>
                        </span>
                        <span id="beritaPopupJenis" class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-lg bg-white text-gray-700">Berita</span>
                    </div>

                    <div class="p-4 md:p-6">
                        <div class="flex flex-wrap items-center gap-3 text-[11px] text-gray-400 mb-2">
                            <span id="beritaPopupTanggal"><i class="fa-regular fa-calendar mr-1"></i></span>
                            <span id="beritaPopupPenulis"><i class="fa-solid fa-user-pen mr-1"></i></span>
                        </div>
                        <h3 id="beritaPopupJudul" class="text-xl font-extrabold text-gray-900 leading-snug"></h3>
                        <p id="beritaPopupRingkasan" class="text-sm text-gray-500 mt-2 italic"></p>
                        <div id="beritaPopupIsi" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line mt-4"></div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 px-4 md:px-5 py-3 border-t border-gray-100 bg-gray-50/70 shrink-0">
                    <p class="text-[11px] text-gray-400">Berita ini terbuka di halaman perpustakaan.</p>
                    <div class="flex flex-wrap gap-2">
                        <a id="beritaPopupSumber" href="#" target="_blank" rel="noopener"
                           class="hidden inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold px-4 py-2 rounded-xl">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Berita Asli
                        </a>
                        <button type="button" data-berita-tutup class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold px-4 py-2 rounded-xl">
                            Tutup
                        </button>
                    </div>
                </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const data = @json($beritaPopup);
        const modal = document.getElementById('beritaPopup');
        if (! modal) return;

        // Pindahkan popup ke body agar posisinya relatif ke viewport,
        // bukan ke elemen .siswa-main yang punya transform (animation).
        document.body.appendChild(modal);

        const el = {
            gambar: document.getElementById('beritaPopupGambar'),
            kosong: document.getElementById('beritaPopupGambarKosong'),
            jenis: document.getElementById('beritaPopupJenis'),
            judul: document.getElementById('beritaPopupJudul'),
            tanggal: document.getElementById('beritaPopupTanggal'),
            penulis: document.getElementById('beritaPopupPenulis'),
            ringkasan: document.getElementById('beritaPopupRingkasan'),
            isi: document.getElementById('beritaPopupIsi'),
            sumber: document.getElementById('beritaPopupSumber'),
        };

        function tutup() {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function buka(item) {
            if (item.gambar) {
                el.gambar.src = item.gambar;
                el.gambar.classList.remove('hidden');
                el.kosong.classList.add('hidden');
            } else {
                el.gambar.classList.add('hidden');
                el.gambar.removeAttribute('src');
                el.kosong.classList.remove('hidden');
            }

            el.jenis.textContent = item.jenis === 'link' ? @json(__('Tautan')) : @json(__('Berita'));
            el.judul.textContent = item.judul || @json(__('Tanpa judul'));
            el.tanggal.innerHTML = '<i class="fa-regular fa-calendar mr-1"></i>' + (item.tanggal || '');
            el.penulis.innerHTML = '<i class="fa-solid fa-user-pen mr-1"></i>' + (item.penulis || @json(__('Perpustakaan')));
            el.ringkasan.textContent = item.ringkasan || '';
            el.ringkasan.classList.toggle('hidden', ! item.ringkasan);
            el.isi.textContent = item.isi || @json(__('Isi berita belum tersedia.'));

            if (item.jenis === 'link' && item.url) {
                el.sumber.href = item.url;
                el.sumber.classList.remove('hidden');
            } else {
                el.sumber.classList.add('hidden');
                el.sumber.removeAttribute('href');
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        document.querySelectorAll('[data-berita-tutup]').forEach(function (tombol) {
            tombol.addEventListener('click', tutup);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                tutup();
            }
        });

        document.addEventListener('click', function (event) {
            const anchor = event.target.closest('[data-berita-id]');
            if (! anchor) return;

            const item = data[anchor.getAttribute('data-berita-id')];
            if (! item) return;

            event.preventDefault();
            buka(item);
        });
    })();
</script>
@endpush
