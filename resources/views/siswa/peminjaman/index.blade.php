@extends('layouts.siswa')

@section('title', __('ui.loan_history'))

@section('content')
    @php
        $statusList = [
            'semua' => __('ui.all'),
            'menunggu_diambil' => __('ui.status_waiting_pickup'),
            'dipinjam' => __('ui.status_borrowed'),
            'dikembalikan' => __('ui.status_returned'),
            'terlambat' => __('ui.status_late'),
            'dibatalkan' => __('ui.status_cancelled'),
            'denda' => __('ui.tb_fine'),
        ];
    @endphp

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900">{{ __('ui.loan_history') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('ui.loan_history_sub') }}</p>
        </div>
        <a href="{{ route('siswa.buku.index') }}"
           class="inline-flex items-center gap-2 text-sm font-bold text-white px-4 py-2.5 rounded-xl shadow-sm transition-opacity hover:opacity-90"
           style="background: #111827;">
            <i class="fa-solid fa-plus"></i> {{ __('ui.borrow_book') }}
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-3 md:p-4 mb-4">
        <div class="flex flex-wrap gap-1.5">
            @foreach($statusList as $key => $label)
                <a href="{{ route('siswa.peminjaman.index', array_filter(['status' => $key === 'semua' ? null : $key, 'search' => request('search')])) }}"
                   class="text-[11px] font-bold px-3 py-1.5 rounded-full transition-colors
                          {{ $status === $key ? 'text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                   @if($status === $key) style="background: #111827;" @endif>
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('siswa.peminjaman.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-2 mt-3">
            <input type="hidden" name="status" value="{{ $status !== 'semua' ? $status : '' }}">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('ui.search_book_placeholder') }}"
                       class="w-full text-sm border border-gray-200 rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 sm:flex-none text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-opacity hover:opacity-90" style="background: #111827;">
                    {{ __('ui.search') }}
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('siswa.peminjaman.index', array_filter(['status' => $status !== 'semua' ? $status : null])) }}"
                       class="inline-flex items-center justify-center text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 px-4 py-2.5 rounded-xl">
                        {{ __('ui.reset') }}
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Mobile & tablet --}}
    <div class="block lg:hidden space-y-3">
        @forelse($peminjamans as $p)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="min-w-0">
                        <h3 class="font-bold text-gray-800 text-base break-words">{{ $p->buku->judul }}</h3>
                        <p class="text-xs text-gray-400 mt-1 break-all">{{ $p->kode_peminjaman }}</p>
                    </div>
                    <div class="flex-shrink-0">
                        @if($p->status == 'menunggu_diambil')
                            <span class="inline-block bg-orange-100 text-orange-700 px-3 py-1.5 rounded-full text-xs font-bold">{{ __('ui.status_waiting_pickup') }}</span>
                        @elseif($p->status == 'dipinjam')
                            <span class="inline-block bg-blue-100 text-blue-700 px-3 py-1.5 rounded-full text-xs font-bold">{{ __('ui.status_borrowed') }}</span>
                        @elseif($p->status == 'dikembalikan')
                            <span class="inline-block bg-green-100 text-green-700 px-3 py-1.5 rounded-full text-xs font-bold">{{ __('ui.status_returned') }}</span>
                        @elseif($p->status == 'terlambat')
                            <span class="inline-block bg-red-100 text-red-700 px-3 py-1.5 rounded-full text-xs font-bold">{{ __('ui.status_late') }}</span>
                        @elseif($p->status == 'dibatalkan')
                            <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1.5 rounded-full text-xs font-bold">{{ __('ui.status_cancelled') }}</span>
                        @else
                            <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1.5 rounded-full text-xs font-bold">{{ $p->status }}</span>
                        @endif
                    </div>
                </div>

                <div class="border-t border-gray-100 my-3"></div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-500 mb-1"><i class="fa-regular fa-calendar mr-1"></i> {{ __('ui.tb_borrow_date') }}</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $p->tanggal_pinjam->format('d/m/Y') }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-500 mb-1"><i class="fa-regular fa-clock mr-1"></i> {{ __('ui.tb_due_date') }}</p>
                        <p class="text-sm font-semibold {{ \Carbon\Carbon::now()->greaterThan($p->tanggal_jatuh_tempo) && $p->status != 'dikembalikan' ? 'text-red-500' : 'text-gray-800' }}">
                            {{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}
                        </p>
                    </div>
                </div>

                @if($p->status == 'terlambat' && $p->dikembalikan_at)
                    <p class="text-xs font-semibold text-red-600 mb-2">
                        <i class="fa-solid fa-circle-info mr-1"></i> {{ __('ui.waiting_payment') }}: Rp {{ number_format($p->dendaSaatIni(), 0, ',', '.') }}
                    </p>
                @elseif($p->status == 'menunggu_diambil')
                    <div class="flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('siswa.peminjaman.qr', $p->id) }}"
                           class="flex-1 inline-flex items-center justify-center gap-2 text-white px-4 py-3 rounded-xl text-sm font-semibold transition-opacity hover:opacity-90" style="background: #111827;">
                            <i class="fa-solid fa-qrcode"></i> {{ __('ui.action_view_qr') }}
                        </a>
                        <form action="{{ route('siswa.peminjaman.batalkan', $p->id) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('{{ __('ui.confirm_cancel_loan') }}');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-red-500 text-white px-4 py-3 rounded-xl text-sm font-semibold hover:bg-red-600 transition-all">
                                <i class="fa-solid fa-xmark"></i> {{ __('ui.action_cancel') }}
                            </button>
                        </form>
                    </div>
                @elseif(($p->status == 'dipinjam' || $p->status == 'terlambat') && ! $p->dikembalikan_at)
                    <a href="{{ route('siswa.peminjaman.qr_kembali', $p->id) }}"
                       class="w-full inline-flex items-center justify-center gap-2 bg-orange-500 text-white px-4 py-3 rounded-xl text-sm font-semibold hover:bg-orange-600 transition-all">
                        <i class="fa-solid fa-rotate-left"></i> {{ __('ui.action_return_book') }}
                    </a>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                <i class="fa-solid fa-clock-rotate-left text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 text-sm">{{ __('ui.no_loan_history') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Desktop --}}
    <div class="hidden lg:block table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>{{ __('ui.tb_book') }}</th>
                        <th>{{ __('ui.tb_borrow_date') }}</th>
                        <th>{{ __('ui.tb_due_date') }}</th>
                        <th>{{ __('ui.tb_status') }}</th>
                        <th class="cell-actions">{{ __('ui.tb_action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                        <tr>
                            <td class="cell-no">{{ $peminjamans->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="font-bold text-gray-800">{{ $p->buku->judul }}</div>
                                <div class="text-xs text-gray-500">{{ $p->kode_peminjaman }}</div>
                            </td>
                            <td class="p-4 text-sm text-gray-600">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td class="p-4 text-sm font-medium {{ \Carbon\Carbon::now()->greaterThan($p->tanggal_jatuh_tempo) && $p->status != 'dikembalikan' ? 'text-red-500' : 'text-gray-600' }}">
                                {{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}
                            </td>
                            <td class="p-4">
                                @if($p->status == 'menunggu_diambil')
                                    <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold">{{ __('ui.status_waiting_pickup') }}</span>
                                @elseif($p->status == 'dipinjam')
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">{{ __('ui.status_borrowed') }}</span>
                                @elseif($p->status == 'dikembalikan')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">{{ __('ui.status_returned') }}</span>
                                @elseif($p->status == 'terlambat')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">{{ __('ui.status_late') }}</span>
                                    @if($p->dikembalikan_at)
                                        <span class="block text-[11px] text-red-500 mt-1">{{ __('ui.waiting_payment') }}</span>
                                    @endif
                                @elseif($p->status == 'dibatalkan')
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">{{ __('ui.status_cancelled') }}</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td class="cell-actions">
                                @if($p->status == 'menunggu_diambil')
                                    <a href="{{ route('siswa.peminjaman.qr', $p->id) }}"
                                       class="inline-block text-white px-3 py-1.5 rounded-lg text-sm font-semibold shadow-sm transition-opacity hover:opacity-90 mr-1" style="background: #111827;">
                                        <i class="fa-solid fa-qrcode mr-1"></i> {{ __('ui.action_qr') }}
                                    </a>
                                    <form action="{{ route('siswa.peminjaman.batalkan', $p->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('{{ __('ui.confirm_cancel_loan') }}');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:bg-red-600 shadow-sm transition-all">{{ __('ui.action_cancel') }}</button>
                                    </form>
                                @elseif(($p->status == 'dipinjam' || $p->status == 'terlambat') && ! $p->dikembalikan_at)
                                    <a href="{{ route('siswa.peminjaman.qr_kembali', $p->id) }}"
                                       class="inline-block bg-orange-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-orange-600 shadow-sm transition-all">
                                        <i class="fa-solid fa-rotate-left mr-1"></i> {{ __('ui.action_return') }}
                                    </a>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="cell-empty">{{ __('ui.no_loan_history') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $peminjamans->links() }}</div>
@endsection
