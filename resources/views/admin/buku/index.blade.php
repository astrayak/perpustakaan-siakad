@extends('layouts.admin')

@section('title', 'Data Buku')

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Data Buku</h2>
            <p class="text-sm text-gray-500 mt-1">Tambah dan edit buku lewat dialog mengambang, tanpa pindah halaman.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('admin.buku.index') }}" method="GET" class="relative w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau kode..."
                       class="w-full border border-gray-200 bg-white rounded-xl pl-9 pr-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
            </form>
            <button type="button" data-modal-open="modal-denda-buku"
                    class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-xl font-semibold transition-colors hover:bg-gray-50">
                <i class="fa-solid fa-scale-balanced"></i> Atur Denda
            </button>
            <button type="button" data-modal-open="modal-buku-create"
                    class="inline-flex items-center gap-2 text-white px-4 py-2.5 rounded-xl font-semibold shadow-md transition-opacity hover:opacity-90"
                    style="background: #111827;">
                <i class="fa-solid fa-plus"></i> Tambah Buku
            </button>
        </div>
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

    {{-- Tabel --}}
    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Tersedia</th>
                        <th class="cell-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $b)
                        <tr>
                            <td class="cell-no">{{ $bukus->firstItem() + $loop->index }}</td>
                            <td>
                                @if($b->cover_url)
                                    <img src="{{ $b->cover_url }}" alt="Cover {{ $b->judul }}" loading="lazy" decoding="async" class="w-11 object-cover rounded-lg shadow-sm" style="height: 60px;">
                                @else
                                    <div class="w-11 grid place-items-center bg-gray-100 rounded-lg text-gray-400" style="height: 60px;">
                                        <i class="fa-solid fa-book"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="font-medium text-gray-800">{{ $b->judul }}</td>
                            <td>
                                <span class="text-xs text-gray-600">{{ $b->kategori->nama_kategori }}</span>
                            </td>
                            <td class="text-gray-600">{{ $b->penulis }}</td>
                            <td class="text-center text-gray-600">{{ $b->stok_total }}</td>
                            <td class="text-center font-semibold text-gray-900">{{ $b->stok_tersedia }}</td>
                            <td class="cell-actions">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" data-modal-open="modal-buku-edit-{{ $b->id }}"
                                            class="icon-btn is-warn" title="Ubah buku" aria-label="Ubah {{ $b->judul }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn is-danger" title="Hapus buku" aria-label="Hapus {{ $b->judul }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="cell-empty">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-table-pagination :paginator="$bukus" label="buku" />

    {{-- Dialog atur denda: satu tarif untuk semua buku --}}
    <x-app-modal name="modal-denda-buku" title="Atur Denda Keterlambatan"
                 description="Tarif ini berlaku untuk semua buku." width="max-w-xl">
        <form action="{{ route('admin.buku.denda') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="_modal" value="modal-denda-buku">

            <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700">
                Tarif saat ini:
                <b>Rp {{ number_format($dendaPerHari, 0, ',', '.') }} / hari</b>.
                <p class="text-[11px] text-gray-500 mt-1">Contoh: 1 hari terlewat = Rp {{ number_format($dendaPerHari, 0, ',', '.') }}.</p>
            </div>

            <div>
                <label for="denda_per_hari" class="block text-xs font-bold text-gray-600 mb-1">Denda per hari</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-gray-500">Rp</span>
                    <input id="denda_per_hari" type="text" inputmode="numeric" name="denda_per_hari"
                           value="{{ number_format((int) old('denda_per_hari', $dendaPerHari), 0, ',', '.') }}"
                           required
                           class="w-full text-sm border border-gray-200 rounded-xl pl-11 pr-3 py-2.5 font-semibold text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>
                <p class="text-[11px] text-gray-400 mt-1">Contoh: 7.000 (tanpa titik saat menyimpan).</p>
                @error('denda_per_hari')
                    <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition-colors">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Tarif
                </button>
            </div>
        </form>
    </x-app-modal>

    {{-- Dialog tambah buku --}}
    <x-app-modal name="modal-buku-create" title="Tambah Buku"
                 description="Isi data buku atau ambil otomatis dari tautan." width="max-w-4xl">
        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data"
              data-buku-form data-ambil-url="{{ route('admin.buku.ambil') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-buku-create">

            @if($errors->any() && old('_modal') === 'modal-buku-create')
                <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Ambil data buku dari tautan (OpenLibrary / Google Books / halaman lain) --}}
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                <label class="block text-xs font-bold text-gray-600 mb-1">Ambil dari Tautan <span class="font-normal text-gray-400">(opsional)</span></label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="url" name="url" placeholder="https://openlibrary.org/isbn/9780141439518 atau tautan buku lain"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    <button type="button" data-ambil
                            class="shrink-0 inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-cloud-arrow-down"></i> Ambil Data Buku
                    </button>
                </div>
                <input type="hidden" name="cover_url" value="">
                <p class="text-[11px] text-gray-400 mt-1.5">Judul, penulis, penerbit, tahun, dan sampul akan terisi otomatis bila tersedia.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Kategori</label>
                    <select name="kategori_id" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Kode Buku</label>
                    <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" required placeholder="BK-001"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis') }}" required
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Tahun</label>
                        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="2024"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Stok</label>
                        <input type="number" name="stok_total" value="{{ old('stok_total', 1) }}" min="1" required
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Lokasi Rak</label>
                    <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak') }}" placeholder="Rak A-1"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Cover (opsional)</label>
                    <input type="file" name="cover" accept="image/*"
                           class="w-full text-xs border border-gray-200 rounded-xl px-2 py-2 bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white">
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Sinopsis / Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Ringkasan buku..."
                              class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold px-4 py-2.5 rounded-xl">
                    Batal
                </button>
                <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-6 py-2.5 rounded-xl shadow-md transition-colors">
                    Simpan Buku
                </button>
            </div>
        </form>
    </x-app-modal>

    {{-- Dialog edit per buku --}}
    @foreach($bukus as $b)
        @php
            $sama = old('id') == $b->id;
            $nilai = fn ($kolom) => $sama ? old($kolom, $b->{$kolom}) : $b->{$kolom};
        @endphp

        <x-app-modal name="modal-buku-edit-{{ $b->id }}" title="Ubah Buku"
                     description="{{ $b->judul }} · {{ $b->kode_buku }}" width="max-w-4xl">
            <form action="{{ route('admin.buku.update', $b->id) }}" method="POST" enctype="multipart/form-data"
                  data-buku-form data-ambil-url="{{ route('admin.buku.ambil') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $b->id }}">
                <input type="hidden" name="_modal" value="modal-buku-edit-{{ $b->id }}">

                @if($errors->any() && old('_modal') === 'modal-buku-edit-'.$b->id)
                    <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Ambil dari Tautan <span class="font-normal text-gray-400">(opsional, menimpa data di bawah)</span></label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="url" name="url" placeholder="https://openlibrary.org/isbn/9780141439518 atau tautan buku lain"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        <button type="button" data-ambil
                                class="shrink-0 inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                            <i class="fa-solid fa-cloud-arrow-down"></i> Ambil Data Buku
                        </button>
                    </div>
                    <input type="hidden" name="cover_url" value="">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kategori</label>
                        <select name="kategori_id" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}" @selected(($sama ? old('kategori_id', $b->kategori_id) : $b->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kode Buku</label>
                        <input type="text" name="kode_buku" value="{{ $nilai('kode_buku') }}" required
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Judul Buku</label>
                        <input type="text" name="judul" value="{{ $nilai('judul') }}" required
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Penulis</label>
                        <input type="text" name="penulis" value="{{ $nilai('penulis') }}" required
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ $nilai('penerbit') }}"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Tahun</label>
                            <input type="number" name="tahun_terbit" value="{{ $nilai('tahun_terbit') }}"
                                   class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Stok</label>
                            <input type="number" name="stok_total" value="{{ $nilai('stok_total') }}" min="1" required
                                   class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Lokasi Rak</label>
                        <input type="text" name="lokasi_rak" value="{{ $nilai('lokasi_rak') }}"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Ganti Cover (opsional)</label>
                        <input type="file" name="cover" accept="image/*"
                               class="w-full text-xs border border-gray-200 rounded-xl px-2 py-2 bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white">
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Sinopsis / Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                                  class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ $nilai('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" data-modal-close
                            class="bg-white border border-gray-200 text-gray-600 text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-6 py-2.5 rounded-xl shadow-md transition-colors">
                        Update Buku
                    </button>
                </div>
            </form>
        </x-app-modal>
    @endforeach
@endsection

@push('scripts')
<script>
    (function () {
        // Tampilkan tarif denda dalam format Rupiah (7.000), kirim sebagai angka.
        const inputDenda = document.getElementById('denda_per_hari');
        if (inputDenda) {
            const formatRupiah = function (nilai) {
                return String(nilai).replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            };

            inputDenda.value = formatRupiah(inputDenda.value);
            inputDenda.addEventListener('input', function () {
                this.value = formatRupiah(this.value);
            });

            if (inputDenda.form) {
                inputDenda.form.addEventListener('submit', function () {
                    inputDenda.value = inputDenda.value.replace(/\D/g, '');
                });
            }
        }

        document.querySelectorAll('form[data-buku-form]').forEach(function (form) {
            const tombol = form.querySelector('[data-ambil]');
            const inputUrl = form.querySelector('input[name="url"]');
            if (! tombol || ! inputUrl) return;

            tombol.addEventListener('click', async function () {
                const url = inputUrl.value.trim();

                if (url === '') {
                    Swal.fire({icon: 'warning', title: 'URL belum diisi', text: 'Masukkan alamat tautan buku terlebih dahulu.'});
                    inputUrl.focus();
                    return;
                }

                const asli = tombol.innerHTML;
                tombol.disabled = true;
                tombol.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengambil...';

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
                        throw new Error(hasil.message || 'Gagal mengambil data buku dari tautan tersebut.');
                    }

                    const isi = function (nama, nilai) {
                        const el = form.querySelector('[name="' + nama + '"]');
                        if (el && nilai) el.value = nilai;
                    };

                    isi('judul', hasil.judul);
                    isi('penulis', hasil.penulis);
                    isi('penerbit', hasil.penerbit);
                    isi('tahun_terbit', hasil.tahun_terbit);
                    isi('deskripsi', hasil.deskripsi);
                    isi('cover_url', hasil.cover_url);

                    Swal.fire({icon: 'success', title: 'Data buku diambil', text: 'Periksa kembali data yang terisi, lalu simpan.', timer: 2600, showConfirmButton: false});
                } catch (error) {
                    Swal.fire({icon: 'error', title: 'Gagal mengambil', text: error.message});
                } finally {
                    tombol.disabled = false;
                    tombol.innerHTML = asli;
                }
            });
        });
    })();
</script>
@endpush
