@extends('layouts.admin')

@section('title', 'Perbarui Sistem')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Perbarui Sistem</h2>
        <p class="text-sm text-gray-500 mt-1">Pasang pembaruan aplikasi yang sudah disiapkan Super Admin, baik lewat tautan GitHub maupun paket ZIP. Cukup tekan Pasang.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-[#111827] rounded-2xl p-6 text-white">
            <div class="bg-white/20 w-12 h-12 rounded-xl flex items-center justify-center mb-4">
                <i class="fa-solid fa-code-branch text-xl"></i>
            </div>
            <p class="text-white/80 text-sm">Versi terpasang saat ini</p>
            <h3 class="text-3xl font-bold mt-1">v{{ $currentVersion }}</h3>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-1">Cara Memperbarui Sistem</h3>
            @if(auth()->user()->isSuperAdmin())
                <p class="text-xs text-gray-500 mb-3">Langkah Super Admin saat menyiapkan pembaruan untuk staff.</p>
                <ol class="space-y-2.5 text-sm text-gray-600">
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">1</span>
                        <span>Buka menu <b>Manajemen Pembaruan</b>, lalu klik <b>Siapkan Pembaruan</b>.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">2</span>
                        <span>Isi versi (harus lebih baru dari <b>v{{ $currentVersion }}</b>), judul, dan catatan rilis.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">3</span>
                        <span>Isi <b>tautan GitHub</b> repositori aplikasi <u>atau</u> unggah <b>paket update (.zip)</b>, lalu simpan.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">4</span>
                        <span>Minta staff membuka <b>Perbarui Sistem</b> dan menekan <b>Pasang</b> saat pembaruan berstatus Tersedia.</span>
                    </li>
                </ol>
                <a href="{{ route('admin.updates.index') }}" class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-[#111827] hover:underline">
                    <i class="fa-solid fa-plus"></i> Kelola data update
                </a>
            @else
                <p class="text-xs text-gray-500 mb-3">Langkah staff memasang pembaruan yang sudah disiapkan Super Admin.</p>
                <ol class="space-y-2.5 text-sm text-gray-600">
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">1</span>
                        <span>Tunggu Super Admin menyiapkan pembaruan. Versi baru muncul di <b>Daftar Pembaruan</b> dengan status <b>Tersedia</b>.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">2</span>
                        <span>Pada baris pembaruan tersebut, tekan tombol <b>Pasang</b>, lalu konfirmasi.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">3</span>
                        <span>Tunggu proses selesai. Sistem mencadangkan berkas lama, menyalin paket, menjalankan migrasi, dan membersihkan cache secara otomatis.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-gray-100 text-[#111827] text-xs font-bold grid place-items-center shrink-0">4</span>
                        <span>Periksa kartu <b>Versi terpasang saat ini</b>, lalu buka halaman utama. Jika ada kendala, hubungi Super Admin.</span>
                    </li>
                </ol>
            @endif
        </div>
    </div>

    <div class="table-shell mt-6">
        <div class="p-5 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-800">Daftar Pembaruan</h3>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>Versi</th>
                        <th>Judul &amp; Catatan Rilis</th>
                        <th>Status</th>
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
                                <div class="text-xs text-gray-500 mt-1 whitespace-pre-line">{{ $update->changelog }}</div>
                                <div class="text-[11px] mt-1 font-semibold {{ $update->hasSource() ? 'text-emerald-600' : 'text-gray-400' }}">
                                    <i class="fa-solid {{ $update->github_url ? 'fa-github' : ($update->package_path ? 'fa-file-zipper' : 'fa-file-circle-xmark') }} mr-1"></i>
                                    {{ $update->github_url ? 'Sumber GitHub siap dipasang' : ($update->package_path ? 'Paket ZIP siap dipasang' : 'Tanpa sumber, hanya catatan versi') }}
                                </div>
                            </td>
                            <td>
                                @if($update->is_applied)
                                    <span class="status status-green">Terpasang</span>
                                    <div class="text-xs text-gray-400 mt-1">{{ $update->applied_at?->format('d/m/Y H:i') }}</div>
                                @elseif(version_compare($update->version, $currentVersion, '>'))
                                    <span class="status status-amber">Tersedia</span>
                                @else
                                    <span class="status status-gray">Lebih lama</span>
                                @endif
                            </td>
                            <td class="cell-actions">
                                @if(!$update->is_applied && $update->hasSource() && version_compare($update->version, $currentVersion, '>'))
                                    <form action="{{ route('admin.update.install', $update) }}" method="POST" class="inline" onsubmit="return confirm('Pasang pembaruan v{{ $update->version }} sekarang?');">
                                        @csrf
                                        <button type="submit" class="border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                                            <i class="fa-solid fa-download mr-1"></i> Pasang
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="cell-empty">Belum ada pembaruan yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
