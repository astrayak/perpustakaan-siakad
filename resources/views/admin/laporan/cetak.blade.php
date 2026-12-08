<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('ui.report_cetak_title') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> @media print { .no-print { display: none; } body { background: white; } } </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto bg-white p-8 shadow-md">
        <div class="text-center mb-8 border-b pb-4">
            <h1 class="text-2xl font-bold">{{ __('ui.report_title') }}</h1>
            <p class="text-gray-600">
                {{ __('ui.report_type') }}:
                {{ match ($jenis) {
                    'buku' => __('ui.report_books'),
                    'siswa' => __('ui.report_students'),
                    'peminjaman' => __('ui.report_loans'),
                    'pendapatan' => __('ui.report_income'),
                    default => strtoupper((string) $jenis),
                } }}
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('d F Y H:i') }}</p>
        </div>

        <table class="w-full border-collapse text-sm">
            @if($jenis == 'buku')
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2 text-left">No</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_book') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.category') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_author') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_stock') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        <tr>
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2">{{ $d->judul }}</td>
                            <td class="border p-2">{{ $d->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="border p-2">{{ $d->penulis ?? '-' }}</td>
                            <td class="border p-2">{{ $d->stok_total }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="border p-4 text-center text-gray-500">{{ __('ui.report_empty') }}</td></tr>
                    @endforelse
                </tbody>
            @elseif($jenis == 'siswa')
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2 text-left">No</th>
                        <th class="border p-2 text-left">{{ __('ui.nis_label') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.full_name') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.class_label') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_graduation') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.phone_label') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.address_label') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_active') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        <tr>
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2">{{ $d->nis ?? '-' }}</td>
                            <td class="border p-2">{{ $d->name }}</td>
                            <td class="border p-2">{{ $d->kelas ?? '-' }}</td>
                            <td class="border p-2">{{ $d->tahun_lulus ?? '-' }}</td>
                            <td class="border p-2">{{ $d->no_hp ?? '-' }}</td>
                            <td class="border p-2">{{ $d->alamat ?? '-' }}</td>
                            <td class="border p-2">{{ $d->is_active ? __('ui.tb_yes') : __('ui.tb_no') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="border p-4 text-center text-gray-500">{{ __('ui.report_empty') }}</td></tr>
                    @endforelse
                </tbody>
            @elseif($jenis == 'peminjaman')
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2 text-left">No</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_loan_code') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.borrower') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_book') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_borrow_date') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_due_date') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_return_date') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_status') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_fine') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        @php
                            $statusLabel = match ($d->status) {
                                'menunggu_diambil' => __('ui.status_waiting_pickup'),
                                'dipinjam' => __('ui.status_borrowed'),
                                'dikembalikan' => __('ui.status_returned'),
                                'terlambat' => __('ui.status_late'),
                                'dibatalkan' => __('ui.status_cancelled'),
                                default => ucfirst((string) $d->status),
                            };
                            $denda = $d->dendaSaatIni();
                        @endphp
                        <tr>
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2 font-mono text-xs">{{ $d->kode_peminjaman }}</td>
                            <td class="border p-2">{{ $d->user?->name ?? '-' }}</td>
                            <td class="border p-2">{{ $d->buku?->judul ?? '-' }}</td>
                            <td class="border p-2">{{ $d->tanggal_pinjam?->format('d/m/Y') ?? '-' }}</td>
                            <td class="border p-2">{{ $d->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td class="border p-2">{{ $d->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                            <td class="border p-2">{{ $statusLabel }}</td>
                            <td class="border p-2">
                                @if($denda > 0)
                                    Rp {{ number_format($denda, 0, ',', '.') }}
                                    <span class="block text-[11px] text-gray-500">
                                        {{ $d->denda_dibayar ? __('ui.fine_paid') : __('ui.fine_unpaid') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="border p-4 text-center text-gray-500">{{ __('ui.report_empty') }}</td></tr>
                    @endforelse
                </tbody>
            @elseif($jenis == 'pendapatan')
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border p-2 text-left">No</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_return_date') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.borrower') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_book') }}</th>
                        <th class="border p-2 text-left">{{ __('ui.tb_fine') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        <tr>
                            <td class="border p-2">{{ $loop->iteration }}</td>
                            <td class="border p-2">{{ $d->tanggal_kembali?->format('d/m/Y') ?? $d->dikembalikan_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="border p-2">{{ $d->user?->name ?? '-' }}</td>
                            <td class="border p-2">{{ $d->buku?->judul ?? '-' }}</td>
                            <td class="border p-2">Rp {{ number_format((int) $d->denda, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="border p-4 text-center text-gray-500">{{ __('ui.report_empty') }}</td></tr>
                    @endforelse
                </tbody>
            @else
                <tbody>
                    <tr><td class="border p-4 text-center text-gray-500">{{ __('ui.report_type_invalid') }}</td></tr>
                </tbody>
            @endif
        </table>

        <div class="mt-8 text-right no-print">
            <button onclick="window.print()" class="bg-[#111827] text-white px-6 py-2 rounded shadow">{{ __('ui.print_now') }}</button>
        </div>
    </div>
</body>
</html>
