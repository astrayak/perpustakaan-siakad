@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Kategori</h2>
            <p class="text-sm text-gray-500 mt-1">Tambah dan edit kategori lewat dialog mengambang.</p>
        </div>
        <button type="button" data-modal-open="modal-kategori-create"
                class="inline-flex items-center gap-2 text-white px-4 py-2.5 rounded-xl font-semibold shadow-md transition-opacity hover:opacity-90"
                style="background: #111827;">
            <i class="fa-solid fa-plus"></i> Tambah Kategori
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

    {{-- Tabel --}}
    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="cell-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                        <tr>
                            <td class="cell-no">{{ $kategoris->firstItem() + $loop->index }}</td>
                            <td class="font-medium text-gray-800">{{ $k->nama_kategori }}</td>
                            <td class="text-xs font-mono text-gray-500">{{ $k->slug }}</td>
                            <td class="text-gray-500">{{ \Illuminate\Support\Str::limit($k->deskripsi, 60) ?: '-' }}</td>
                            <td class="cell-actions">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" data-modal-open="modal-kategori-edit-{{ $k->id }}"
                                            class="icon-btn is-warn" title="Ubah kategori" aria-label="Ubah {{ $k->nama_kategori }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn is-danger" title="Hapus kategori" aria-label="Hapus {{ $k->nama_kategori }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="cell-empty">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-table-pagination :paginator="$kategoris" label="kategori" />

    <x-app-modal name="modal-kategori-create" title="Tambah Kategori" width="max-w-xl">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-kategori-create">

            @if($errors->any() && old('_modal') === 'modal-kategori-create')
                <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                       class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi <span class="font-normal text-gray-400">(opsional)</span></label>
                <input type="text" name="deskripsi" value="{{ old('deskripsi') }}"
                       class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition-colors">Simpan</button>
            </div>
        </form>
    </x-app-modal>

    @foreach($kategoris as $k)
        @php $sama = old('id') == $k->id; @endphp

        <x-app-modal name="modal-kategori-edit-{{ $k->id }}" title="Ubah Kategori"
                     description="{{ $k->nama_kategori }}" width="max-w-xl">
            <form action="{{ route('admin.kategori.update', $k->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $k->id }}">
                <input type="hidden" name="_modal" value="modal-kategori-edit-{{ $k->id }}">

                @if($errors->any() && old('_modal') === 'modal-kategori-edit-'.$k->id)
                    <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ $sama ? old('nama_kategori', $k->nama_kategori) : $k->nama_kategori }}" required
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi</label>
                    <input type="text" name="deskripsi" value="{{ $sama ? old('deskripsi', $k->deskripsi) : $k->deskripsi }}"
                           class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                </div>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                    <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </x-app-modal>
    @endforeach
@endsection
