@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Data Siswa</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar siswa terdaftar dan status permintaan lupa password.</p>
        </div>

        <div class="flex w-full sm:w-auto items-center gap-2">
            <!-- Pencarian khusus halaman ini -->
            <form action="{{ route('admin.siswa.index') }}" method="GET" class="relative flex-1 sm:w-72">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIS, atau kelas..."
                       class="w-full border border-gray-200 bg-white rounded-xl pl-9 pr-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
            </form>
            <button type="button" data-modal-open="modal-create-siswa"
                    class="shrink-0 bg-[#111827] hover:bg-[#1f2937] text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-md transition-all">
                <i class="fa-solid fa-user-plus mr-1"></i> Tambah Siswa
            </button>
        </div>
    </div>

    <!-- DAFTAR REQUEST PASSWORD -->
    @php
        $reqs = \App\Models\PasswordRequest::where('status', 'pending')->latest()->take(10)->get();
        $reqsDisetujui = \App\Models\PasswordRequest::where('status', 'disetujui')->latest('diproses_at')->take(20)->get();
    @endphp
    @if($reqs->count() > 0)
        <div class="table-shell mb-4 p-4">
            <div class="flex flex-wrap items-baseline justify-between gap-2 mb-3">
                <h4 class="text-sm font-semibold text-gray-800">Permintaan Lupa Password</h4>
                <p class="text-xs text-gray-500">Setujui agar siswa bisa membuat password baru dari halaman login.</p>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($reqs as $req)
                    <div class="py-2.5 flex flex-wrap items-center gap-3 first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-800">NIS / Email: {{ $req->nis }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $req->alasan ?? 'Tanpa alasan' }} · {{ $req->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex gap-2">
                            <form action="{{ route('admin.password.request.approve', $req->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Setujui</button>
                            </form>
                            <form action="{{ route('admin.password.request.reject', $req->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 text-xs px-3 py-1.5 rounded-lg font-semibold">Tolak</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($reqsDisetujui->count() > 0)
        <div class="table-shell mb-4 px-4 py-3">
            <div class="flex flex-wrap items-center gap-2">
                <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500">Sudah disetujui</h4>
                <span class="text-xs text-gray-400">·</span>
                <div class="flex flex-wrap gap-x-3 gap-y-1">
                    @foreach($reqsDisetujui as $req)
                        <span class="text-xs text-gray-600">{{ $req->nis }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>No. HP</th>
                        <th class="cell-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $s)
                    <tr>
                        <td class="cell-no">{{ $siswas->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-full bg-gray-100 text-gray-600 grid place-items-center text-[11px] font-semibold shrink-0">
                                    {{ substr($s->name, 0, 1) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-gray-800 truncate">{{ $s->name }}</p>
                                    @php $permintaan = $permintaanSiswa[$s->nis] ?? $permintaanSiswa[$s->email] ?? null; @endphp
                                    @if($permintaan && $permintaan->status === 'pending')
                                        <span class="status status-amber mt-0.5">Lupa password · menunggu</span>
                                    @elseif($permintaan && $permintaan->status === 'disetujui')
                                        <span class="status status-green mt-0.5">Lupa password · disetujui</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-gray-600">{{ $s->nis ?? '-' }}</td>
                        <td class="text-gray-600">{{ $s->kelas ?? '-' }}</td>
                        <td class="text-gray-600">{{ $s->no_hp ?? '-' }}</td>
                        <td class="cell-actions">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.siswa.show', $s->id) }}" class="icon-btn"
                                   title="Aktivitas" aria-label="Lihat aktivitas {{ $s->name }}">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </a>
                                <button type="button" data-modal-open="modal-edit-siswa-{{ $s->id }}" class="icon-btn is-warn"
                                        title="Ubah data" aria-label="Ubah data {{ $s->name }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.siswa.reset', $s->id) }}" method="POST" class="inline" onsubmit="return promptPassword(this);">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="new_password" class="new-password-input">
                                    <button type="submit" class="icon-btn is-danger"
                                            title="Reset password" aria-label="Reset password {{ $s->name }}">
                                        <i class="fa-solid fa-key"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="cell-empty">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-table-pagination :paginator="$siswas" label="siswa" />

    <x-app-modal name="modal-create-siswa" title="Tambah Data Siswa"
                 description="Akun siswa baru langsung dapat dipakai untuk login." width="max-w-4xl">
        <form action="{{ route('admin.siswa.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-create-siswa">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('nis') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('kelas') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">
                    @error('no_hp') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Lulus (Opsional)</label>
                    <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus') }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" placeholder="Contoh: 2027">
                    @error('tahun_lulus') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">{{ old('alamat') }}</textarea>
                @error('alamat') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password Awal</label>
                    <input type="password" name="password" autocomplete="new-password" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-gray-500">Minimal 8 karakter, mengandung huruf, angka, dan simbol. Sampaikan password awal kepada siswa secara langsung.</p>
                <select name="is_active" class="border border-gray-200 rounded-xl p-2.5 bg-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                    <option value="1" @selected(old('is_active', 1) == 1)>Aktif</option>
                    <option value="0" @selected(old('is_active') === '0')>Nonaktif</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold">Batal</button>
                <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-6 py-2.5 rounded-xl font-semibold shadow-md">Simpan Siswa</button>
            </div>
        </form>
    </x-app-modal>

    @foreach($siswas as $siswa)
        <x-app-modal name="modal-edit-siswa-{{ $siswa->id }}" title="Ubah Data Siswa"
                     description="{{ $siswa->name }} · NIS {{ $siswa->nis ?? '-' }}" width="max-w-4xl">
            <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modal-edit-siswa-{{ $siswa->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $siswa->name) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $siswa->email) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                        @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">NIS</label>
                        <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                        @error('nis') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                        <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" required>
                        @error('kelas') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">
                    @error('no_hp') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]">{{ old('alamat', $siswa->alamat) }}</textarea>
                    @error('alamat') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Lulus (Auto Nonaktif)</label>
                        <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $siswa->tahun_lulus) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827]" placeholder="Contoh: 2027">
                        <p class="text-xs text-gray-500 mt-1">Akun dinonaktifkan otomatis pada Juli di tahun ini.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Status Akun</label>
                        <select name="is_active" class="w-full border rounded-xl p-3 bg-white focus:outline-none focus:ring-2 focus:ring-[#111827]">
                            <option value="1" @selected(old('is_active', $siswa->is_active))>Aktif</option>
                            <option value="0" @selected(! old('is_active', $siswa->is_active))>Nonaktif</option>
                        </select>
                    </div>
                </div>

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
            inputLabel: 'Password baru untuk siswa ini',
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
                // Masukkan password yang diketik ke dalam form tersembunyi
                form.querySelector('.new-password-input').value = result.value;
                form.submit(); // Kirim form ke controller
            }
        });
        return false; // Mencegah form submit bawaan
    }
</script>
@endpush