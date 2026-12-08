@extends('layouts.admin')

@section('title', 'Riwayat Login')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Riwayat Login</h2>
            <p class="text-sm text-gray-500 mt-1">Aktivitas login Staff Perpustakaan dan Siswa, terbaru lebih dulu.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1.5 rounded-full bg-gray-100 text-gray-700">
            <i class="fa-solid fa-users text-[10px]"></i> {{ $logs->total() }} sesi
        </span>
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
@endsection
