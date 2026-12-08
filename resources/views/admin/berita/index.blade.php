@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Berita</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola berita untuk beranda siswa. Tulis sendiri atau ambil dari tautan — semuanya dari halaman ini.</p>
        </div>
        <button type="button" data-modal-open="modal-berita-create"
                class="inline-flex items-center gap-2 text-white px-4 py-2.5 rounded-xl font-semibold shadow-md transition-opacity hover:opacity-90"
                style="background: #111827;">
            <i class="fa-solid fa-plus"></i> Tambah Berita
        </button>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
            <p class="font-bold mb-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> Periksa kembali data Anda:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Dialog tambah berita --}}
    <x-app-modal name="modal-berita-create" title="Tambah Berita"
                 description="Tulis sendiri atau ambil otomatis dari tautan." width="max-w-3xl">
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data"
              data-berita-form data-ambil-url="{{ route('admin.berita.ambil') }}"
              data-penulis="{{ auth()->user()->name ?? 'Perpustakaan' }}"
              data-tanggal="{{ now()->translatedFormat('d M Y') }}">
            @csrf
            <input type="hidden" name="_modal" value="modal-berita-create">

            @if($errors->any() && old('_modal') === 'modal-berita-create')
                <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Jenis Berita</label>
                    <select name="jenis" data-jenis class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        <option value="internal" @selected(old('id') ? false : old('jenis', 'internal') === 'internal')>Tulis sendiri (artikel)</option>
                        <option value="link" @selected(! old('id') && old('jenis') === 'link')>Dari tautan / URL</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Judul</label>
                    <input type="text" name="judul" value="{{ old('id') ? '' : old('judul') }}" maxlength="200"
                           placeholder="Boleh dikosongkan untuk berita dari tautan"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                {{-- Hanya untuk berita dari tautan: ambil otomatis. --}}
                <div data-url class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1">URL Berita</label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="url" name="url" value="{{ old('id') ? '' : old('url') }}" placeholder="https://contoh.com/berita-lengkap"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        <button type="button" data-ambil
                                class="shrink-0 inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-cloud-arrow-down"></i> Ambil Isi Berita
                        </button>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1.5">Judul, gambar, ringkasan, dan isi berita akan terisi otomatis dari halaman tersebut.</p>
                </div>

                {{-- Artikel sendiri: gambar hanya dari file komputer. --}}
                <div data-gambar-file class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Gambar Berita <span class="font-normal text-gray-400">(dari laptop, opsional)</span></label>
                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 bg-white file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-gray-700 focus:outline-none">
                    <p class="text-[11px] text-gray-400 mt-1.5">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                </div>

                {{-- Berita tautan: gambar berasal dari URL hasil ambil. --}}
                <div data-gambar-url class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1">URL Gambar <span class="font-normal text-gray-400">(terisi otomatis)</span></label>
                    <input type="url" name="gambar_url" value="{{ old('id') ? '' : old('gambar_url') }}" placeholder="https://contoh.com/gambar.jpg"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Ringkasan <span class="font-normal text-gray-400">(opsional)</span></label>
                    <input type="text" name="ringkasan" value="{{ old('id') ? '' : old('ringkasan') }}" maxlength="500"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div data-isi class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Isi Berita</label>
                    <textarea name="isi" rows="7" data-isi-input
                              class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ old('id') ? '' : old('isi') }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
                <label class="flex items-center gap-2 text-xs font-bold text-gray-600">
                    <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900"
                           @checked(old('id') ? true : old('is_published', true))>
                    Terbitkan sekarang (tampil di beranda siswa)
                </label>

                <div class="flex flex-wrap gap-2">
                    <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold px-4 py-2.5 rounded-xl">
                        Batal
                    </button>
                    <button type="button" data-pratinjau
                            class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-bold px-4 py-2.5 rounded-xl">
                        <i class="fa-regular fa-eye"></i> Pratinjau Tampilan
                    </button>
                    <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-6 py-2.5 rounded-xl shadow-md transition-colors">
                        Simpan Berita
                    </button>
                </div>
            </div>
        </form>
    </x-app-modal>

    {{-- Tabel --}}
    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="cell-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritas as $berita)
                        <tr>
                            <td class="cell-no">{{ $beritas->firstItem() + $loop->index }}</td>
                            <td class="max-w-xs">
                                <div class="flex items-center gap-2.5">
                                    @if($berita->gambarUrl())
                                        <img src="{{ $berita->gambarUrl() }}" alt="" loading="lazy" decoding="async" class="w-10 h-10 rounded-md object-cover shrink-0 border border-gray-100">
                                    @else
                                        <span class="w-10 h-10 rounded-md bg-gray-100 grid place-items-center text-gray-300 shrink-0"><i class="fa-regular fa-newspaper"></i></span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-800 line-clamp-2">{{ $berita->judul }}</div>
                                        <div class="text-xs text-gray-500 mt-1 line-clamp-1">
                                            {{ $berita->isLink() ? $berita->url : \Illuminate\Support\Str::limit($berita->ringkasan ?: strip_tags($berita->isi), 90) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-600">{{ $berita->isLink() ? 'Tautan' : 'Artikel' }}</td>
                            <td class="text-gray-600">{{ $berita->author->name ?? '-' }}</td>
                            <td class="text-gray-600 whitespace-nowrap">{{ ($berita->published_at ?? $berita->created_at)->format('d/m/Y') }}</td>
                            <td>
                                @if($berita->is_published)
                                    <span class="status status-green">Terbit</span>
                                @else
                                    <span class="status status-gray">Draf</span>
                                @endif
                            </td>
                            <td class="cell-actions">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" data-modal-open="modal-berita-edit-{{ $berita->id }}"
                                            class="icon-btn is-warn" title="Ubah berita" aria-label="Ubah {{ $berita->judul }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn is-danger" title="Hapus berita" aria-label="Hapus {{ $berita->judul }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="cell-empty">Belum ada berita.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-table-pagination :paginator="$beritas" label="berita" />

    {{-- Dialog edit per berita --}}
    @foreach($beritas as $berita)
        @php
            $sama = old('id') == $berita->id;
            $nilai = fn ($kolom) => $sama ? old($kolom, $berita->{$kolom}) : $berita->{$kolom};
            $jenisBerita = $sama ? old('jenis', $berita->jenis) : $berita->jenis;
        @endphp

        <x-app-modal name="modal-berita-edit-{{ $berita->id }}" title="Ubah Berita"
                     description="{{ \Illuminate\Support\Str::limit($berita->judul, 70) }}" width="max-w-3xl">
            <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data"
                  data-berita-form data-ambil-url="{{ route('admin.berita.ambil') }}"
                  data-penulis="{{ $berita->author->name ?? 'Perpustakaan' }}"
                  data-tanggal="{{ ($berita->published_at ?? $berita->created_at)->translatedFormat('d M Y') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $berita->id }}">
                <input type="hidden" name="_modal" value="modal-berita-edit-{{ $berita->id }}">

                @if($errors->any() && old('_modal') === 'modal-berita-edit-'.$berita->id)
                    <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Jenis Berita</label>
                        <select name="jenis" data-jenis class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                            <option value="internal" @selected($jenisBerita === 'internal')>Tulis sendiri (artikel)</option>
                            <option value="link" @selected($jenisBerita === 'link')>Dari tautan / URL</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Judul</label>
                        <input type="text" name="judul" maxlength="200" value="{{ $nilai('judul') }}"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div data-url class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">URL Berita</label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="url" name="url" value="{{ $nilai('url') }}"
                                   class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                            <button type="button" data-ambil
                                    class="shrink-0 inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Ambil Isi Berita
                            </button>
                        </div>
                    </div>

                    <div data-gambar-file class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Gambar Berita <span class="font-normal text-gray-400">(dari laptop, opsional)</span></label>
                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 bg-white file:mr-3 file:rounded-lg file:border-0 file:bg-gray-100 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-gray-700 focus:outline-none">
                        @if($berita->gambar_path)
                            <p class="text-[11px] text-gray-400 mt-1.5">Gambar saat ini sudah tersimpan. Unggah file baru untuk menggantinya.</p>
                        @else
                            <p class="text-[11px] text-gray-400 mt-1.5">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                        @endif
                    </div>

                    <div data-gambar-url class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">URL Gambar <span class="font-normal text-gray-400">(terisi otomatis)</span></label>
                        <input type="url" name="gambar_url" value="{{ $nilai('gambar_url') }}"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Ringkasan <span class="font-normal text-gray-400">(opsional)</span></label>
                        <input type="text" name="ringkasan" maxlength="500" value="{{ $nilai('ringkasan') }}"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div data-isi class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Isi Berita</label>
                        <textarea name="isi" rows="7" data-isi-input
                                  class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ $nilai('isi') }}</textarea>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 mt-3">
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600">
                        <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900"
                               @checked($sama ? old('is_published', $berita->is_published) : $berita->is_published)>
                        Terbitkan (tampil di beranda siswa)
                    </label>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-modal-close
                                class="bg-white border border-gray-200 text-gray-600 text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="button" data-pratinjau
                                class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-bold px-4 py-2.5 rounded-xl">
                            <i class="fa-regular fa-eye"></i> Pratinjau Tampilan
                        </button>
                        <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-6 py-2.5 rounded-xl shadow-md transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </x-app-modal>
    @endforeach

    {{-- Modal pratinjau tampilan siswa sebelum disimpan. --}}
    <div id="pratinjauBerita" class="hidden fixed inset-0 z-[100]">
        <div class="absolute inset-0 bg-black/50" data-tutup-pratinjau></div>
        <div class="absolute inset-0 overflow-y-auto p-4">
            <div class="bg-white w-full max-w-2xl mx-auto my-6 rounded-2xl shadow-xl overflow-hidden">
                <div class="flex items-center justify-between px-4 md:px-5 py-3 border-b border-gray-100">
                    <p class="text-sm font-extrabold text-gray-900"><i class="fa-regular fa-eye mr-1.5"></i> Pratinjau Tampilan Siswa</p>
                    <button type="button" data-tutup-pratinjau class="w-8 h-8 grid place-items-center rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600" aria-label="Tutup pratinjau">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="max-h-[70vh] overflow-y-auto">
                    <div class="relative bg-gray-100" style="height:200px;">
                        <img id="pratinjauGambar" src="" alt="" class="hidden w-full h-full object-cover">
                        <span id="pratinjauGambarKosong" class="absolute inset-0 grid place-items-center text-gray-400">
                            <i class="fa-solid fa-newspaper text-4xl"></i>
                        </span>
                        <span id="pratinjauJenis" class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-lg bg-white text-gray-700">Artikel</span>
                    </div>

                    <div class="p-4 md:p-6">
                        <div class="flex flex-wrap items-center gap-3 text-[11px] text-gray-400 mb-2">
                            <span id="pratinjauTanggal"><i class="fa-regular fa-calendar mr-1"></i></span>
                            <span id="pratinjauPenulis"><i class="fa-solid fa-user-pen mr-1"></i></span>
                        </div>
                        <h3 id="pratinjauJudul" class="text-xl font-extrabold text-gray-900 leading-snug">Judul berita</h3>
                        <p id="pratinjauRingkasan" class="text-sm text-gray-500 mt-2 italic"></p>
                        <div id="pratinjauIsi" class="text-sm text-gray-600 leading-relaxed whitespace-pre-line mt-4"></div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 px-4 md:px-5 py-3 border-t border-gray-100 bg-gray-50/70">
                    <p class="text-[11px] text-gray-400">Hanya pratinjau — belum ada yang disimpan.</p>
                    <div class="flex gap-2">
                        <a id="pratinjauSumber" href="#" target="_blank" rel="noopener"
                           class="hidden inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold px-4 py-2 rounded-xl">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Berita Asli
                        </a>
                        <button type="button" data-tutup-pratinjau class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold px-4 py-2 rounded-xl">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('pratinjauBerita');
        const el = {
            gambar: document.getElementById('pratinjauGambar'),
            kosong: document.getElementById('pratinjauGambarKosong'),
            jenis: document.getElementById('pratinjauJenis'),
            judul: document.getElementById('pratinjauJudul'),
            tanggal: document.getElementById('pratinjauTanggal'),
            penulis: document.getElementById('pratinjauPenulis'),
            ringkasan: document.getElementById('pratinjauRingkasan'),
            isi: document.getElementById('pratinjauIsi'),
            sumber: document.getElementById('pratinjauSumber'),
        };

        let objectUrl = null;

        function bersihkanGambar() {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
        }

        function tutupPratinjau() {
            if (!modal) return;
            modal.classList.add('hidden');
            bersihkanGambar();
        }

        function bukaPratinjau(form) {
            if (!modal) return;
            bersihkanGambar();

            const jenis = form.querySelector('[data-jenis]').value;
            const judul = form.querySelector('input[name="judul"]').value.trim() || 'Tanpa judul';
            const ringkasan = form.querySelector('input[name="ringkasan"]').value.trim();
            const isi = form.querySelector('[data-isi-input]').value.trim();
            const url = form.querySelector('input[name="url"]').value.trim();
            const gambarUrl = form.querySelector('input[name="gambar_url"]').value.trim();
            const file = form.querySelector('[data-gambar-file] input[type="file"]').files[0];

            let sumberGambar = gambarUrl;

            if (jenis === 'internal' && file) {
                objectUrl = URL.createObjectURL(file);
                sumberGambar = objectUrl;
            }

            if (sumberGambar) {
                el.gambar.src = sumberGambar;
                el.gambar.classList.remove('hidden');
                el.kosong.classList.add('hidden');
            } else {
                el.gambar.classList.add('hidden');
                el.gambar.removeAttribute('src');
                el.kosong.classList.remove('hidden');
            }

            el.jenis.textContent = jenis === 'link' ? 'Tautan' : 'Artikel';
            el.judul.textContent = judul;
            el.tanggal.innerHTML = '<i class="fa-regular fa-calendar mr-1"></i>' + (form.dataset.tanggal || '');
            el.penulis.innerHTML = '<i class="fa-solid fa-user-pen mr-1"></i>' + (form.dataset.penulis || 'Perpustakaan');
            el.ringkasan.textContent = ringkasan;
            el.ringkasan.classList.toggle('hidden', ringkasan === '');
            el.isi.textContent = isi || 'Isi berita belum diisi.';

            if (jenis === 'link' && url) {
                el.sumber.href = url;
                el.sumber.classList.remove('hidden');
            } else {
                el.sumber.classList.add('hidden');
                el.sumber.removeAttribute('href');
            }

            modal.classList.remove('hidden');
        }

        document.querySelectorAll('[data-tutup-pratinjau]').forEach(function (tombol) {
            tombol.addEventListener('click', tutupPratinjau);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                tutupPratinjau();
            }
        });

        document.querySelectorAll('form[data-berita-form]').forEach(function (form) {
            const jenis = form.querySelector('[data-jenis]');
            const urlWrap = form.querySelector('[data-url]');
            const fileWrap = form.querySelector('[data-gambar-file]');
            const gambarUrlWrap = form.querySelector('[data-gambar-url]');
            const isi = form.querySelector('[data-isi-input]');

            function atur() {
                const dariTautan = jenis.value === 'link';
                urlWrap.classList.toggle('hidden', ! dariTautan);
                fileWrap.classList.toggle('hidden', dariTautan);
                gambarUrlWrap.classList.toggle('hidden', ! dariTautan);
                if (isi) isi.required = ! dariTautan;
            }

            jenis.addEventListener('change', atur);
            atur();

            const tombolPratinjau = form.querySelector('[data-pratinjau]');
            if (tombolPratinjau) {
                tombolPratinjau.addEventListener('click', function () { bukaPratinjau(form); });
            }

            const tombolAmbil = form.querySelector('[data-ambil]');
            const inputUrl = form.querySelector('input[name="url"]');

            if (tombolAmbil && inputUrl) {
                tombolAmbil.addEventListener('click', async function () {
                    const url = inputUrl.value.trim();

                    if (url === '') {
                        Swal.fire({icon: 'warning', title: 'URL belum diisi', text: 'Masukkan alamat tautan berita terlebih dahulu.'});
                        inputUrl.focus();
                        return;
                    }

                    const asli = tombolAmbil.innerHTML;
                    tombolAmbil.disabled = true;
                    tombolAmbil.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengambil...';

                    try {
                        const token = form.querySelector('input[name="_token"]').value;
                        const response = await fetch(form.dataset.ambilUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token,
                            },
                            body: JSON.stringify({url: url}),
                        });
                        const hasil = await response.json().catch(function () { return {}; });

                        if (! response.ok) {
                            throw new Error(hasil.message || 'Gagal mengambil isi berita dari tautan tersebut.');
                        }

                        if (hasil.judul) {
                            form.querySelector('input[name="judul"]').value = hasil.judul;
                        }
                        if (hasil.ringkasan) {
                            form.querySelector('input[name="ringkasan"]').value = hasil.ringkasan;
                        }
                        if (hasil.isi) {
                            form.querySelector('[data-isi-input]').value = hasil.isi;
                        }
                        if (hasil.gambar_url) {
                            form.querySelector('input[name="gambar_url"]').value = hasil.gambar_url;
                        }

                        Swal.fire({icon: 'success', title: 'Berita diambil', text: 'Judul, gambar, ringkasan dan isi berita sudah terisi. Periksa lalu simpan.', timer: 2600, showConfirmButton: false});
                    } catch (error) {
                        Swal.fire({icon: 'error', title: 'Gagal mengambil', text: error.message});
                    } finally {
                        tombolAmbil.disabled = false;
                        tombolAmbil.innerHTML = asli;
                    }
                });
            }
        });
    })();
</script>
@endpush
