@extends('layouts.admin')

@section('title', 'Ubah Pembaruan')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('admin.updates.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke daftar
            </a>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">Ubah Data Pembaruan</h2>
        </div>

        <form action="{{ route('admin.updates.update', $update) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Versi</label>
                    <input type="text" name="version" value="{{ old('version', $update->version) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('version') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Update</label>
                    <input type="text" name="judul" value="{{ old('judul', $update->judul) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('judul') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Rilis (Changelog)</label>
                <textarea name="changelog" rows="6" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">{{ old('changelog', $update->changelog) }}</textarea>
                @error('changelog') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tautan GitHub <span class="font-normal text-gray-400">(opsional)</span></label>
                <input type="url" name="github_url" value="{{ old('github_url', $update->github_url) }}" placeholder="https://github.com/pemilik/proyek"
                       class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">
                @error('github_url') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                    Tautan repositori GitHub atau branch (<code>.../tree/main</code>). Sistem mengunduh ZIP saat pemasangan.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Paket Update (.zip, opsional)</label>
                <input type="file" name="paket" accept=".zip,application/zip"
                       class="w-full border rounded-xl p-3 text-sm file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-gray-900 file:text-white file:text-xs file:font-bold">
                @error('paket') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-500 mt-2">
                    @if($update->package_path)
                        Paket terpasang: <b>{{ basename($update->package_path) }}</b>. Unggah berkas baru untuk menggantinya.
                    @elseif($update->github_url)
                        Sumber saat ini: tautan GitHub <b>{{ $update->github_url }}</b>.
                    @else
                        Belum ada sumber. Isi tautan GitHub atau unggah ZIP (minimal salah satu).
                    @endif
                </p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('admin.updates.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</a>
                <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
