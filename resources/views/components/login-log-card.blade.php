{{-- Kartu satu riwayat login. Dipakai di dasbor dan halaman Riwayat Login. --}}
@props(['log'])

@php
    $admin = in_array($log->role, ['super_admin', 'staff', 'admin'], true);
    $aktif = $log->isActive();
@endphp

<article data-log-card
         class="log-card bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex flex-col gap-2.5">
    <div class="flex items-center gap-2.5 min-w-0">
        <span class="w-8 h-8 rounded-full grid place-items-center text-[11px] font-bold text-white shrink-0 {{ $admin ? 'bg-[#111827]' : 'bg-[#f59e0b]' }}">
            {{ strtoupper(substr($log->name, 0, 1)) }}
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-xs font-bold text-gray-800 truncate" title="{{ $log->name }}">{{ $log->name }}</p>
            <p class="text-[11px] text-gray-400 truncate" title="{{ $log->user?->email }}">
                {{ $log->user?->email ?? 'Email tidak tersedia' }}
            </p>
        </div>
        <span class="text-[9.5px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap {{ $admin ? 'bg-gray-100 text-gray-900' : 'bg-amber-50 text-amber-600' }}">
            {{ strtoupper(\App\Models\User::roleLabel($log->role)) }}
        </span>
    </div>

    <div class="grid grid-cols-2 gap-2 text-[11px]">
        <div>
            <p class="text-gray-400 font-semibold uppercase tracking-wide text-[9px]">Login</p>
            <p class="text-gray-700 font-semibold">{{ $log->login_at->format('d M Y, H:i') }}</p>
        </div>
        <div>
            <p class="text-gray-400 font-semibold uppercase tracking-wide text-[9px]">Logout</p>
            <p class="text-gray-700 font-semibold">{{ $log->logout_at?->format('d M Y, H:i') ?? '—' }}</p>
        </div>
    </div>

    <div class="flex items-center justify-between border-t border-gray-50 pt-2">
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold {{ $aktif ? 'text-emerald-600' : 'text-gray-400' }}">
            <span class="pulse-dot w-1.5 h-1.5 rounded-full {{ $aktif ? 'bg-emerald-500' : 'bg-gray-300' }}"></span>
            {{ $aktif ? 'Aktif' : 'Tidak aktif' }}
        </span>
        <span class="text-[10px] text-gray-400 font-mono truncate" title="{{ $log->ip_address }}">{{ $log->ip_address ?? '-' }}</span>
    </div>
</article>
