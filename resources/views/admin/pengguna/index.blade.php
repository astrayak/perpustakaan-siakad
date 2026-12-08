@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola akun Super Admin dan Staff Perpustakaan.</p>
        </div>
        <button type="button" data-modal-open="modal-create-pengguna"
                class="bg-[#111827] hover:bg-[#1f2937] text-white px-4 py-2.5 rounded-xl font-semibold shadow-md transition-all">
            <i class="fa-solid fa-user-plus mr-1"></i> Tambah Akun
        </button>
    </div>

    <form action="{{ route('admin.pengguna.index') }}" method="GET" class="flex flex-wrap gap-2 mb-4">
        <div class="relative w-full md:w-72">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                   class="w-full border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900/10 bg-white">
        </div>
        <select name="role" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-900/10 bg-white">
            <option value="">Semua Peran</option>
            <option value="super_admin" @selected(request('role') === 'super_admin')>Super Admin</option>
            <option value="staff" @selected(request('role') === 'staff')>Staff Perpustakaan</option>
        </select>
        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2.5 rounded-xl font-semibold">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>

    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th class="cell-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penggunas as $pengguna)
                        <tr>
                            <td class="cell-no">{{ $penggunas->firstItem() + $loop->index }}</td>
                            <td class="font-medium text-gray-800">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-full bg-gray-100 text-gray-600 grid place-items-center text-[11px] font-semibold shrink-0">
                                        {{ substr($pengguna->name, 0, 1) }}
                                    </span>
                                    <span>{{ $pengguna->name }}</span>
                                </div>
                            </td>
                            <td class="text-gray-600">{{ $pengguna->email }}</td>
                            <td class="text-gray-600">{{ $pengguna->role_label }}</td>
                            <td>
                                @if($pengguna->is_active)
                                    <span class="status status-green">Aktif</span>
                                @else
                                    <span class="status status-gray">Nonaktif</span>
                                @endif
                            </td>
                            <td class="cell-actions">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.pengguna.aktivitas', $pengguna) }}" class="icon-btn"
                                       title="Riwayat aktivitas" aria-label="Riwayat aktivitas {{ $pengguna->name }}">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </a>
                                    <button type="button" data-modal-open="modal-edit-pengguna-{{ $pengguna->id }}" class="icon-btn is-warn"
                                            title="Ubah akun" aria-label="Ubah akun {{ $pengguna->name }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.pengguna.reset', $pengguna) }}" method="POST" class="inline" onsubmit="return promptPassword(this);">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="new_password" class="new-password-input">
                                        <button type="submit" class="icon-btn is-danger" title="Reset password" aria-label="Reset password {{ $pengguna->name }}">
                                            <i class="fa-solid fa-key"></i>
                                        </button>
                                    </form>
                                    @if($pengguna->id !== auth()->id())
                                        <form action="{{ route('admin.pengguna.toggle', $pengguna) }}" method="POST" class="inline" onsubmit="return confirm('Ubah status akun ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="icon-btn {{ $pengguna->is_active ? 'is-danger' : '' }}"
                                                    title="{{ $pengguna->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}"
                                                    aria-label="{{ $pengguna->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $pengguna->name }}">
                                                <i class="fa-solid fa-power-off"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="cell-empty">Belum ada akun pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-table-pagination :paginator="$penggunas" label="akun" />

    <x-app-modal name="modal-create-pengguna" title="Tambah Akun Pengguna"
                 description="Akun baru langsung dapat dipakai setelah disimpan." width="max-w-2xl">
        <form action="{{ route('admin.pengguna.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-create-pengguna">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Peran</label>
                <select name="role" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">
                    <option value="staff" @selected(old('role', 'staff') === 'staff')>Staff Perpustakaan</option>
                    <option value="super_admin" @selected(old('role') === 'super_admin')>Super Admin</option>
                </select>
                @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                </div>
            </div>

            <label class="flex items-center gap-3 text-sm font-semibold text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-[#111827] focus:ring-[#111827]" @checked(old('is_active', true))>
                Akun aktif
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Akun</button>
            </div>
        </form>
    </x-app-modal>

    @foreach($penggunas as $akun)
        <x-app-modal name="modal-edit-pengguna-{{ $akun->id }}" title="Ubah Akun Pengguna" description="{{ $akun->email }}" width="max-w-2xl">
            <form action="{{ route('admin.pengguna.update', $akun) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modal-edit-pengguna-{{ $akun->id }}">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $akun->name) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $akun->email) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Peran</label>
                    <select name="role" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" @disabled($akun->id === auth()->id())>
                        <option value="staff" @selected(old('role', $akun->role) === 'staff')>Staff Perpustakaan</option>
                        <option value="super_admin" @selected(old('role', $akun->role) === 'super_admin')>Super Admin</option>
                    </select>
                    @if($akun->id === auth()->id())
                        <p class="text-xs text-gray-500 mt-1">Anda tidak dapat mengubah peran akun sendiri.</p>
                        <input type="hidden" name="role" value="super_admin">
                    @endif
                    @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <label class="flex items-center gap-3 text-sm font-semibold text-gray-700">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-[#111827] focus:ring-[#111827]"
                           @checked(old('is_active', $akun->is_active)) @disabled($akun->id === auth()->id())>
                    Akun aktif
                </label>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                    <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </x-app-modal>
    @endforeach
@endsection

@push('scripts')
<script>
    function promptPassword(form) {
        Swal.fire({
            title: 'Masukkan Password Baru',
            input: 'text',
            inputLabel: 'Password baru untuk akun ini',
            inputPlaceholder: 'Minimal 8 karakter, ada huruf, angka, dan simbol',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#111827',
            inputValidator: (value) => {
                if (!value || value.length < 8) {
                    return 'Password minimal 8 karakter!';
                }
                if (!/[A-Za-z]/.test(value) || !/[0-9]/.test(value)) {
                    return 'Password harus mengandung huruf dan angka!';
                }
                if (!/[^A-Za-z0-9]/.test(value)) {
                    return 'Password harus mengandung minimal satu simbol, contoh: ! @ # $ %';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.querySelector('.new-password-input').value = result.value;
                form.submit();
            }
        });
        return false;
    }
</script>
@endpush
