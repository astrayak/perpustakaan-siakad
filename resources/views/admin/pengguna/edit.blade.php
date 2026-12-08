@extends('layouts.admin')

@section('title', 'Ubah Akun Pengguna')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('admin.pengguna.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke daftar
            </a>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">Ubah Akun Pengguna</h2>
        </div>

        <form action="{{ route('admin.pengguna.update', $pengguna) }}" method="POST" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $pengguna->name) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Peran</label>
                <select name="role" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" @disabled($pengguna->id === auth()->id())>
                    <option value="staff" @selected(old('role', $pengguna->role) === 'staff')>Staff Perpustakaan</option>
                    <option value="super_admin" @selected(old('role', $pengguna->role) === 'super_admin')>Super Admin</option>
                </select>
                @if($pengguna->id === auth()->id())
                    <p class="text-xs text-gray-500 mt-1">Anda tidak dapat mengubah peran akun sendiri.</p>
                    <input type="hidden" name="role" value="super_admin">
                @endif
                @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <label class="flex items-center gap-3 text-sm font-semibold text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-[#111827] focus:ring-[#111827]"
                       @checked(old('is_active', $pengguna->is_active)) @disabled($pengguna->id === auth()->id())>
                Akun aktif
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('admin.pengguna.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</a>
                <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
