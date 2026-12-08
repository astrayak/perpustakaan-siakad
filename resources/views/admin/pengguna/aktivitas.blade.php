@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
        <div>
            <a href="{{ route('admin.pengguna.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Manajemen Pengguna
            </a>
            <h2 class="text-lg font-bold text-gray-800 mt-1">Riwayat Aktivitas</h2>
            <p class="text-[11px] text-gray-500">
                Sesi login dan pelayanan peminjaman yang dilakukan oleh akun ini.
            </p>
        </div>
        <span class="inline-flex items-center gap-2 text-[11px] font-bold px-3 py-1.5 rounded-full bg-gray-100 text-gray-700">
            <i class="fa-solid fa-user-shield text-[10px]"></i>
            {{ $pengguna->name }} · {{ $pengguna->role_label }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <section class="lg:col-span-2">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Riwayat Login</h3>
                    <p class="text-[11px] text-gray-400">10 sesi teratas per halaman.</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">
                    {{ $logs->count() }} sesi
                </span>
            </div>

            @if($logs->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center text-gray-500">
                    <i class="fa-solid fa-ghost text-3xl text-gray-300 mb-2 block"></i>
                    <p class="text-xs">Belum ada riwayat login untuk akun ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                    @foreach($logs as $log)
                        <x-login-log-card :log="$log" />
                    @endforeach
                </div>

                <div class="mt-4">{{ $logs->links() }}</div>
            @endif
        </section>

        <section>
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Aktivitas Layanan</h3>
                    <p class="text-[11px] text-gray-400">Pemrosesan ambil dan kembali buku.</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">
                    {{ $aktivitas->count() }} aktivitas
                </span>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                @forelse($aktivitas as $item)
                    @php
                        $ambil = $item->aksi === 'ambil_buku';
                        $peminjaman = $item->peminjaman;
                    @endphp
                    <div class="flex gap-3 pb-3 mb-3 border-b border-gray-50 last:border-0 last:pb-0 last:mb-0">
                        <span class="w-8 h-8 rounded-lg grid place-items-center text-[11px] shrink-0 {{ $ambil ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600' }}">
                            <i class="fa-solid {{ $ambil ? 'fa-hand-holding-hand' : 'fa-rotate-left' }}"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-gray-800">
                                {{ $ambil ? __('ui.pickup_book') : __('ui.return_book') }}
                            </p>
                            <p class="text-[11px] text-gray-500 truncate" title="{{ $peminjaman?->buku?->judul }}">
                                {{ $peminjaman?->buku?->judul ?? 'Buku tidak tersedia' }}
                            </p>
                            <p class="text-[10px] text-gray-400 mt-0.5">
                                {{ $peminjaman?->user?->name ?? 'Siswa' }}
                                · {{ ($item->scanned_at ?? $item->created_at)?->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-6">
                        Belum ada aktivitas layanan.
                    </p>
                @endforelse
            </div>

            <div class="mt-4">{{ $aktivitas->links() }}</div>
        </section>
    </div>
@endsection
