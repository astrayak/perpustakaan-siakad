@extends('layouts.admin')

@section('title', 'Manajemen Pembaruan')

@section('content')
    <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Pembaruan</h2>
            <p class="text-sm text-gray-500 mt-1">Siapkan paket pembaruan (.zip) yang nantinya dipasang staff lewat menu Perbarui Sistem.</p>
        </div>
        <button type="button" data-modal-open="modal-create-update"
                class="bg-[#111827] hover:bg-[#1f2937] text-white px-4 py-2.5 rounded-xl font-semibold shadow-md transition-all">
            <i class="fa-solid fa-plus mr-1"></i> Siapkan Pembaruan
        </button>
    </div>

    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Versi</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="cell-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($updates as $update)
                        <tr>
                            <td class="cell-no">{{ $updates->firstItem() + $loop->index }}</td>
                            <td class="font-semibold text-gray-800">v{{ $update->version }}</td>
                            <td>
                                <div class="font-semibold text-gray-800">{{ $update->judul }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($update->changelog, 80) }}</div>
                                <div class="text-[11px] mt-1 font-semibold {{ $update->hasSource() ? 'text-emerald-600' : 'text-gray-400' }}">
                                    <i class="fa-solid {{ $update->github_url ? 'fa-github' : ($update->package_path ? 'fa-file-zipper' : 'fa-file-circle-xmark') }} mr-1"></i>
                                    {{ $update->github_url ? 'GitHub: '.$update->github_url : ($update->package_path ? 'Paket: '.basename($update->package_path) : 'Tanpa sumber') }}
                                </div>
                            </td>
                            <td>
                                @if($update->is_applied)
                                    <span class="status status-green">Terpasang</span>
                                @else
                                    <span class="status status-amber">Belum dipasang</span>
                                @endif
                            </td>
                            <td class="text-gray-600">{{ $update->created_at->format('d/m/Y') }}</td>
                            <td class="cell-actions">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" data-modal-open="modal-edit-update-{{ $update->id }}" class="icon-btn is-warn"
                                            title="Ubah" aria-label="Ubah update {{ $update->version }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.updates.destroy', $update) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data update ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn is-danger" title="Hapus" aria-label="Hapus update {{ $update->version }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="cell-empty">Belum ada data pembaruan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-table-pagination :paginator="$updates" label="pembaruan" />

    <x-app-modal name="modal-create-update" title="Siapkan Pembaruan" description="Unggah paket atau isi tautan GitHub." width="max-w-3xl">
        <form action="{{ route('admin.updates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-create-update">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Versi</label>
                    <input type="text" name="version" value="{{ old('version') }}" placeholder="1.1.0" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('version') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Pembaruan</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('judul') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Rilis (Changelog)</label>
                <textarea name="changelog" rows="5" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">{{ old('changelog') }}</textarea>
                @error('changelog') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tautan GitHub <span class="font-normal text-gray-400">(opsional)</span></label>
                <input type="url" name="github_url" value="{{ old('github_url') }}" placeholder="https://github.com/pemilik/proyek"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">
                @error('github_url') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                    Tautan repositori publik atau branch (<code>.../tree/main</code>). Sistem mengunduh ZIP saat pemasangan.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Paket Pembaruan (.zip, opsional)</label>
                <input type="file" name="paket" accept=".zip,application/zip"
                       class="w-full border rounded-xl p-3 text-sm file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-gray-900 file:text-white file:text-xs file:font-bold">
                @error('paket') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                    Isi tautan GitHub <b>atau</b> unggah paket ZIP (minimal salah satu).
                    Berkas <code>.env</code>, <code>storage/</code>, <code>vendor/</code>, dan <code>node_modules/</code> tidak ditimpa.
                </p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Pembaruan</button>
            </div>
        </form>
    </x-app-modal>

    @foreach($updates as $item)
        <x-app-modal name="modal-edit-update-{{ $item->id }}" title="Ubah Pembaruan" description="Versi {{ $item->version }}" width="max-w-3xl">
            <form action="{{ route('admin.updates.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modal-edit-update-{{ $item->id }}">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Versi</label>
                        <input type="text" name="version" value="{{ old('version', $item->version) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                        @error('version') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Pembaruan</label>
                        <input type="text" name="judul" value="{{ old('judul', $item->judul) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                        @error('judul') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Rilis (Changelog)</label>
                    <textarea name="changelog" rows="5" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">{{ old('changelog', $item->changelog) }}</textarea>
                    @error('changelog') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tautan GitHub <span class="font-normal text-gray-400">(opsional)</span></label>
                    <input type="url" name="github_url" value="{{ old('github_url', $item->github_url) }}" placeholder="https://github.com/pemilik/proyek"
                           class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">
                    @error('github_url') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Paket Pembaruan (.zip, opsional)</label>
                    <input type="file" name="paket" accept=".zip,application/zip"
                           class="w-full border rounded-xl p-3 text-sm file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-gray-900 file:text-white file:text-xs file:font-bold">
                    @error('paket') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    <p class="text-xs text-gray-500 mt-2">
                        @if($item->package_path)
                            Paket terpasang: <b>{{ basename($item->package_path) }}</b>. Unggah berkas baru untuk menggantinya.
                        @elseif($item->github_url)
                            Sumber saat ini: tautan GitHub <b>{{ $item->github_url }}</b>.
                        @else
                            Belum ada sumber. Isi tautan GitHub atau unggah ZIP (minimal salah satu).
                        @endif
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                    <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </x-app-modal>
    @endforeach
@endsection
