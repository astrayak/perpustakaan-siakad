@extends('layouts.admin')

@section('title', __('ui.loan_data'))

@section('content')
    <!-- TAB FILTER STATUS -->
    <div class="mb-4 flex space-x-2 border-b border-gray-200 overflow-x-auto pb-2">
        @php
            $tabs = [
                'semua' => __('ui.tab_all'),
                'menunggu_diambil' => __('ui.tab_waiting'),
                'dipinjam' => __('ui.tab_borrowed'),
                'dikembalikan' => __('ui.tab_returned'),
                'terlambat' => __('ui.tab_late'),
                'dibatalkan' => __('ui.tab_cancelled'),
                'denda' => __('ui.tab_fine'),
            ];
        @endphp

        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.peminjaman.index', ['status' => $key]) }}"
               class="px-5 py-2.5 rounded-t-xl font-semibold text-sm transition-all whitespace-nowrap
               {{ $status == $key
                    ? 'bg-[#111827] text-white shadow-md'
                    : 'bg-white text-gray-600 hover:bg-gray-100 border border-transparent' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- FORM FILTER TANGGAL & URUTAN -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6">
        <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
            <!-- Simpan status tab saat ini agar tidak hilang -->
            <input type="hidden" name="status" value="{{ $status }}">

            <div class="w-full md:w-1/4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.sort_date') }}</label>
                <select name="sort" class="w-full border rounded-xl p-2.5 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50">
                    <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>{{ __('ui.sort_newest') }}</option>
                    <option value="terlama" {{ $sort == 'terlama' ? 'selected' : '' }}>{{ __('ui.sort_oldest') }}</option>
                </select>
            </div>

            <div class="w-full md:w-1/4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.from_date') }}</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full border rounded-xl p-2.5 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50">
            </div>

            <div class="w-full md:w-1/4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.to_date') }}</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full border rounded-xl p-2.5 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50">
            </div>

            <div class="w-full md:w-1/4 flex gap-2">
                <button type="submit" class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-semibold px-4 py-2.5 rounded-xl shadow-md transition-all">
                    <i class="fa-solid fa-filter mr-1"></i> {{ __('ui.filter') }}
                </button>
                <a href="{{ route('admin.peminjaman.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-4 py-2.5 rounded-xl transition-all" title="{{ __('ui.reset_filter') }}">
                    <i class="fa-solid fa-rotate-right"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="table-shell">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no">No</th>
                        <th>{{ __('ui.tb_loan_code') }}</th>
                        <th>{{ __('ui.borrower') }}</th>
                        <th>{{ __('ui.tb_book') }}</th>
                        <th>{{ __('ui.tb_borrow_date') }}</th>
                        <th>{{ __('ui.tb_due_date') }}</th>
                        <th>{{ __('ui.tb_status') }}</th>
                        <th>{{ __('ui.tb_fine') }}</th>
                        <th class="cell-actions">{{ __('ui.tb_action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                    @php
                        $denda = $p->dendaSaatIni();
                    @endphp
                    <tr>
                        <td class="cell-no">{{ $peminjamans->firstItem() + $loop->index }}</td>
                        <td class="text-xs font-mono text-gray-500">{{ $p->kode_peminjaman }}</td>
                        <td class="font-medium text-gray-800">{{ $p->user->name }}</td>
                        <td class="text-gray-600">{{ $p->buku->judul }}</td>
                        <td class="text-gray-600">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td class="font-medium {{ $p->hariTerlambat() > 0 && $p->status != 'dikembalikan' ? 'text-red-600' : 'text-gray-600' }}">
                            {{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}
                        </td>
                        <td>
                            @php
                                $statusClass = match ($p->status) {
                                    'menunggu_diambil' => 'status-amber',
                                    'dipinjam' => 'status-blue',
                                    'dikembalikan' => 'status-green',
                                    'terlambat' => 'status-red',
                                    default => 'status-gray',
                                };
                                $statusLabel = match ($p->status) {
                                    'menunggu_diambil' => __('ui.status_waiting_pickup'),
                                    'dipinjam' => __('ui.status_borrowed'),
                                    'dikembalikan' => __('ui.status_returned'),
                                    'terlambat' => __('ui.status_late'),
                                    'dibatalkan' => __('ui.status_cancelled'),
                                    default => ucfirst(str_replace('_', ' ', $p->status)),
                                };
                            @endphp
                            <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
                            @if($p->status === 'terlambat' && $p->dikembalikan_at && ! $p->denda_dibayar)
                                <span class="block text-[11px] text-red-500 mt-1">{{ __('ui.waiting_payment') }}</span>
                            @endif
                        </td>
                        <td class="font-semibold {{ $denda > 0 ? 'text-red-600' : 'text-gray-400' }}">
                            {{ $denda > 0 ? 'Rp '.number_format($denda, 0, ',', '.') : '-' }}
                        </td>
                        <td class="cell-actions">
                            @if($denda > 0)
                                @if($p->denda_dibayar)
                                    <span class="status status-green">{{ __('ui.fine_paid') }}</span>
                                @else
                                    <form action="{{ route('admin.peminjaman.bayar', $p->id) }}" method="POST" onsubmit="return confirm('{{ __('ui.confirm_pay_fine') }}');">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1.5 border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors" title="{{ __('ui.mark_paid_fine') }}">
                                            <i class="fa-solid fa-check"></i> {{ __('ui.mark_paid_fine') }}
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="cell-empty">{{ __('ui.no_loans_filter') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination dengan mempertahankan filter -->
    <x-table-pagination :paginator="$peminjamans" label="peminjaman" />
@endsection
