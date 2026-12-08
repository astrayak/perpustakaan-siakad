@extends('layouts.admin')

@section('title', 'Aktivitas Siswa')

@section('content')
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('admin.siswa.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Data Siswa
            </a>
            <h2 class="text-xl font-bold text-gray-900 mt-1">Aktivitas Siswa</h2>
            <p class="text-sm text-gray-500 mt-1">Riwayat peminjaman dan tunggakan denda siswa.</p>
        </div>
        <a href="{{ route('admin.siswa.index', ['edit' => $siswa->id]) }}"
           class="inline-flex items-center gap-2 border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2.5 rounded-xl">
            <i class="fa-solid fa-pen"></i> Ubah Data
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <aside class="lg:col-span-1">
            <div class="table-shell p-5">
                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <span class="w-11 h-11 rounded-full bg-gray-100 text-gray-600 grid place-items-center text-base font-semibold shrink-0">
                        {{ substr($siswa->name, 0, 1) }}
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-900 truncate">{{ $siswa->name }}</h3>
                        <p class="text-xs text-gray-500 truncate">{{ $siswa->email }}</p>
                    </div>
                </div>

                <dl class="text-sm divide-y divide-gray-50">
                    <div class="flex justify-between gap-3 py-2.5">
                        <dt class="text-gray-500">NIS</dt>
                        <dd class="font-medium text-gray-800 text-right">{{ $siswa->nis ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2.5">
                        <dt class="text-gray-500">Kelas</dt>
                        <dd class="font-medium text-gray-800 text-right">{{ $siswa->kelas ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2.5">
                        <dt class="text-gray-500">No. HP</dt>
                        <dd class="font-medium text-gray-800 text-right">{{ $siswa->no_hp ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3 py-2.5">
                        <dt class="text-gray-500">Alamat</dt>
                        <dd class="font-medium text-gray-800 text-right">{{ $siswa->alamat ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-4 pt-4 border-t border-gray-100 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">Tunggakan denda</p>
                        <p class="text-xl font-bold mt-1 {{ $totalDenda > 0 ? 'text-red-600' : 'text-gray-800' }}">
                            Rp {{ number_format($totalDenda, 0, ',', '.') }}
                        </p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Termasuk denda berjalan</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">Pinjaman berjalan</p>
                        <p class="text-xl font-bold text-gray-800 mt-1">{{ $pinjamanBerjalan }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <section class="lg:col-span-2">
            <div class="table-shell">
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="cell-no">No</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamans as $p)
                                @php
                                    $lewatTempo = $p->hariTerlambat() > 0 && ! in_array($p->status, ['dikembalikan', 'dibatalkan'], true);
                                    $status = match (true) {
                                        $p->status === 'menunggu_diambil' => ['Menunggu diambil', 'status-amber'],
                                        $p->status === 'dikembalikan' => ['Dikembalikan', 'status-green'],
                                        $p->status === 'terlambat', $lewatTempo && $p->status === 'dipinjam' => ['Terlambat', 'status-red'],
                                        $p->status === 'dipinjam' => ['Dipinjam', 'status-blue'],
                                        default => ['Dibatalkan', 'status-gray'],
                                    };
                                    $denda = $p->dendaSaatIni();
                                @endphp
                                <tr>
                                    <td class="cell-no">{{ $loop->iteration }}</td>
                                    <td>
                                        <p class="font-medium text-gray-800">{{ $p->buku?->judul ?? 'Buku tidak tersedia' }}</p>
                                        <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $p->kode_peminjaman }}</p>
                                    </td>
                                    <td class="text-gray-600">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td class="{{ $lewatTempo ? 'text-red-600 font-medium' : 'text-gray-600' }}">
                                        {{ $p->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td><span class="status {{ $status[1] }}">{{ $status[0] }}</span></td>
                                    <td>
                                        @if($denda > 0)
                                            <span class="font-semibold text-red-600">Rp {{ number_format($denda, 0, ',', '.') }}</span>
                                            <span class="block text-[11px] text-gray-400 mt-0.5">
                                                {{ $p->denda_dibayar ? 'Lunas' : ($p->dikembalikan_at ? 'Belum dibayar' : 'Berjalan') }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="cell-empty">Siswa ini belum pernah meminjam buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
