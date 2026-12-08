@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    @php
        $isSuper = auth()->user()->isSuperAdmin();
    @endphp

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Pengumuman</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $isSuper
                    ? 'Tulis dan ubah pengumuman lewat dialog mengambang, lalu pilih dikirim ke siswa, staff, atau keduanya.'
                    : 'Pengumuman yang ditujukan untuk staff perpustakaan.' }}
            </p>
        </div>

        @if($isSuper)
            <button type="button" data-modal-open="modal-pengumuman-create"
                    class="inline-flex items-center gap-2 text-white px-4 py-2.5 rounded-xl font-semibold shadow-md transition-opacity hover:opacity-90"
                    style="background: #111827;">
                <i class="fa-solid fa-plus"></i> Tambah Pengumuman
            </button>
        @endif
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
                        <th>Judul</th>
                        <th>Ditujukan ke</th>
                        <th>Status</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        @if($isSuper)
                            <th class="cell-actions">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengumumans as $p)
                        <tr>
                            <td class="cell-no">{{ $pengumumans->firstItem() + $loop->index }}</td>
                            <td class="max-w-sm">
                                <div class="font-medium text-gray-800">{{ $p->judul }}</div>
                                <div class="text-xs text-gray-500 mt-1 line-clamp-2">{{ \Illuminate\Support\Str::limit($p->isi, 100) }}</div>
                            </td>
                            <td class="text-gray-600">{{ $p->targetLabel() }}</td>
                            <td>
                                @if($p->is_published)
                                    <span class="status status-green">Terbit</span>
                                @else
                                    <span class="status status-gray">Draf</span>
                                @endif
                            </td>
                            <td class="text-gray-600">{{ $p->author->name ?? '-' }}</td>
                            <td class="text-gray-600 whitespace-nowrap">
                                {{ ($p->published_at ?? $p->created_at)->format('d/m/Y H:i') }}
                            </td>
                            @if($isSuper)
                                <td class="cell-actions">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" data-modal-open="modal-pengumuman-edit-{{ $p->id }}"
                                                class="icon-btn is-warn" title="Ubah pengumuman" aria-label="Ubah {{ $p->judul }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <form action="{{ route('admin.pengumuman.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengumuman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn is-danger" title="Hapus pengumuman" aria-label="Hapus {{ $p->judul }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isSuper ? 7 : 6 }}" class="cell-empty">{{ $isSuper ? 'Belum ada pengumuman.' : 'Belum ada pengumuman untuk staff.' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-table-pagination :paginator="$pengumumans" label="pengumuman" />

    @if($isSuper)
        <x-app-modal name="modal-pengumuman-create" title="Tambah Pengumuman" width="max-w-2xl">
            <form action="{{ route('admin.pengumuman.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_modal" value="modal-pengumuman-create">

                @if($errors->any() && old('_modal') === 'modal-pengumuman-create')
                    <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-[2fr_1fr] gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Judul</label>
                        <input type="text" name="judul" maxlength="200" required value="{{ old('judul') }}"
                               class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kirim Kepada</label>
                        <select name="target" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                            <option value="siswa" @selected(old('target', 'siswa') === 'siswa')>Siswa</option>
                            <option value="staff" @selected(old('target') === 'staff')>Staff Perpustakaan</option>
                            <option value="semua" @selected(old('target') === 'semua')>Siswa &amp; Staff</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Isi Pengumuman</label>
                        <textarea name="isi" rows="5" required
                                  class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ old('isi') }}</textarea>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="flex items-center gap-2 text-xs font-bold text-gray-600">
                        <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900"
                               @checked(old('is_published', true))>
                        Terbitkan sekarang
                    </label>

                    <div class="flex gap-2">
                        <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                        <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition-colors">Simpan Pengumuman</button>
                    </div>
                </div>
            </form>
        </x-app-modal>

        @foreach($pengumumans as $p)
            @php $sama = old('id') == $p->id; @endphp

            <x-app-modal name="modal-pengumuman-edit-{{ $p->id }}" title="Ubah Pengumuman"
                         description="{{ $p->judul }}" width="max-w-2xl">
                <form action="{{ route('admin.pengumuman.update', $p) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $p->id }}">
                    <input type="hidden" name="_modal" value="modal-pengumuman-edit-{{ $p->id }}">

                    @if($errors->any() && old('_modal') === 'modal-pengumuman-edit-'.$p->id)
                        <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-[2fr_1fr] gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Judul</label>
                            <input type="text" name="judul" maxlength="200" required value="{{ $sama ? old('judul', $p->judul) : $p->judul }}"
                                   class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Kirim Kepada</label>
                            <select name="target" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                                @php $target = $sama ? old('target', $p->target) : $p->target; @endphp
                                <option value="siswa" @selected($target === 'siswa')>Siswa</option>
                                <option value="staff" @selected($target === 'staff')>Staff Perpustakaan</option>
                                <option value="semua" @selected($target === 'semua')>Siswa &amp; Staff</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-600 mb-1">Isi Pengumuman</label>
                            <textarea name="isi" rows="5" required
                                      class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ $sama ? old('isi', $p->isi) : $p->isi }}</textarea>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="flex items-center gap-2 text-xs font-bold text-gray-600">
                            <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-gray-900 focus:ring-gray-900"
                                   @checked($sama ? old('is_published', $p->is_published) : $p->is_published)>
                            Terbitkan
                        </label>

                        <div class="flex gap-2">
                            <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                            <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition-colors">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </x-app-modal>
        @endforeach
    @endif
@endsection
