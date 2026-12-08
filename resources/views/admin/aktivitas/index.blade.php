@extends('layouts.admin')

@section('title', __('ui.activity_log'))

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">{{ __('ui.activity_log') }}</h2>
            <p class="text-sm text-gray-500 mt-1">Riwayat login dan pelayanan peminjaman seluruh pengguna dalam satu halaman.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1.5 rounded-full bg-gray-100 text-gray-700">
            <i class="fa-solid fa-users text-[10px]"></i> {{ $totalPengguna }} pengguna
        </span>
    </div>

    <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4 flex flex-col sm:flex-row gap-3 sm:items-end">
        <div class="flex-1">
            <label class="block text-xs font-bold text-gray-600 mb-1">Cari</label>
            <input type="search" name="search" value="{{ $cari }}" placeholder="Nama, IP, atau judul buku..."
                   class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
        </div>
        <div class="sm:w-56">
            <label class="block text-xs font-bold text-gray-600 mb-1">Peran</label>
            <select name="role" class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                <option value="">Semua peran</option>
                @foreach([\App\Models\User::ROLE_SUPER_ADMIN => __('ui.role_super_admin'), \App\Models\User::ROLE_STAFF => __('ui.role_staff'), \App\Models\User::ROLE_SISWA => __('ui.role_siswa')] as $val => $label)
                    <option value="{{ $val }}" @selected($role === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-md transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Terapkan
            </button>
            @if($cari !== '' || $role !== '')
                <a href="{{ route('admin.aktivitas.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-semibold px-4 py-2.5 rounded-xl">Reset</a>
            @endif
        </div>
    </form>

    {{-- Riwayat login --}}
    <section class="mb-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div>
                <h3 class="text-sm font-bold text-gray-800">Riwayat Login</h3>
                <p class="text-[11px] text-gray-400">Sesi login seluruh pengguna, terbaru lebih dulu.</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ $logs->total() }} sesi</span>
        </div>

        <div class="table-shell">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="cell-no">No</th>
                            <th>Pengguna</th>
                            <th>Peran</th>
                            <th>Waktu Login</th>
                            <th>Waktu Logout</th>
                            <th>IP</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="cell-no">{{ $logs->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-7 h-7 rounded-full bg-gray-100 text-gray-600 grid place-items-center text-[11px] font-semibold shrink-0">
                                            {{ strtoupper(substr($log->name ?? '?', 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-800 truncate">{{ $log->name ?? '-' }}</p>
                                            <p class="text-[11px] text-gray-400 truncate">{{ $log->user?->email ?? 'Email tidak tersedia' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-gray-600">{{ \App\Models\User::roleLabel($log->role) }}</td>
                                <td class="text-gray-600 whitespace-nowrap">{{ $log->login_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="text-gray-600 whitespace-nowrap">{{ $log->logout_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="text-xs font-mono text-gray-500">{{ $log->ip_address ?? '-' }}</td>
                                <td>
                                    @if($log->isActive())
                                        <span class="status status-green">Aktif</span>
                                    @else
                                        <span class="status status-gray">Tidak aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="cell-empty">Belum ada riwayat login.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-table-pagination :paginator="$logs" label="sesi login" />
    </section>

    {{-- Aktivitas layanan --}}
    <section>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div>
                <h3 class="text-sm font-bold text-gray-800">Aktivitas Layanan</h3>
                <p class="text-[11px] text-gray-400">Pemrosesan ambil dan kembali buku oleh staff.</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ $aktivitas->total() }} aktivitas</span>
        </div>

        <div class="table-shell">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="cell-no">No</th>
                            <th>Waktu</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                            <th>Buku</th>
                            <th>Siswa</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aktivitas as $item)
                            @php
                                $ambil = $item->aksi === 'ambil_buku';
                                $peminjaman = $item->peminjaman;
                            @endphp
                            <tr>
                                <td class="cell-no">{{ $aktivitas->firstItem() + $loop->index }}</td>
                                <td class="text-gray-600 whitespace-nowrap">
                                    {{ ($item->scanned_at ?? $item->created_at)?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="text-gray-600">{{ $item->admin?->name ?? 'Staff' }}</td>
                                <td>
                                    <span class="status {{ $ambil ? 'status-green' : 'status-blue' }}">
                                        {{ $ambil ? __('ui.pickup_book') : __('ui.return_book') }}
                                    </span>
                                </td>
                                <td class="text-gray-600">{{ $peminjaman?->buku?->judul ?? 'Buku tidak tersedia' }}</td>
                                <td class="text-gray-600">{{ $peminjaman?->user?->name ?? 'Siswa' }}</td>
                                <td class="text-xs font-mono text-gray-500">{{ $item->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="cell-empty">Belum ada aktivitas layanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-table-pagination :paginator="$aktivitas" label="aktivitas" />
    </section>
@endsection
