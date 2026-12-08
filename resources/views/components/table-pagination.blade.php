{{-- Footer tabel: informasi jumlah data dan tombol halaman. --}}
@props(['paginator', 'label' => 'data'])

@php
    $total = $paginator->total();
    $dari = $paginator->firstItem() ?? 0;
    $sampai = $paginator->lastItem() ?? 0;
    $halaman = $paginator->currentPage();
    $akhir = max(1, $paginator->lastPage());
    $mulai = max(1, min($halaman - 2, $akhir - 4));
    $selesai = min($akhir, $mulai + 4);
@endphp

<div class="table-foot">
    <p>Menampilkan <b>{{ $dari }}</b> sampai <b>{{ $sampai }}</b> dari <b>{{ number_format($total, 0, ',', '.') }}</b> {{ $label }}</p>

    @if($akhir > 1)
        <nav class="table-pager" aria-label="Navigasi halaman">
            @if($halaman > 1)
                <a href="{{ $paginator->url($halaman - 1) }}" aria-label="Halaman sebelumnya">&lsaquo;</a>
            @else
                <span class="is-disabled">&lsaquo;</span>
            @endif

            @for($i = $mulai; $i <= $selesai; $i++)
                @if($i === $halaman)
                    <span class="is-current" aria-current="page">{{ $i }}</span>
                @else
                    <a href="{{ $paginator->url($i) }}">{{ $i }}</a>
                @endif
            @endfor

            @if($halaman < $akhir)
                <a href="{{ $paginator->url($halaman + 1) }}" aria-label="Halaman berikutnya">&rsaquo;</a>
            @else
                <span class="is-disabled">&rsaquo;</span>
            @endif
        </nav>
    @endif
</div>
