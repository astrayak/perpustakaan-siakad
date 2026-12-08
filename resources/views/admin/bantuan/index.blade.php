@extends('layouts.admin')

@section('title', auth()->user()->isSuperAdmin() ? 'Pusat Bantuan' : 'Bantuan')

@section('content')
    @php
        $isSuper = auth()->user()->isSuperAdmin();
        $chatTerbuka = request()->filled('conversation');
        $listQuery = array_filter([
            'conversation' => null,
            'status' => $status !== 'semua' ? $status : null,
            'tipe' => request('tipe'),
            'page' => request('page'),
        ]);
    @endphp

    <style>
        .chat-canvas {
            background-color: #f9fafb;
            background-image: radial-gradient(rgba(17, 24, 39, 0.05) 1px, transparent 1px);
            background-size: 16px 16px;
        }

        .conv-item {
            border-left: 3px solid transparent;
        }

        .conv-item:hover {
            background: #f9fafb;
        }

        .conv-item.is-active {
            border-left-color: #111827;
            background: #f3f4f6;
        }

        .chat-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .chat-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.16);
            border-radius: 999px;
        }

        .target-chip {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 8px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #ffffff;
            color: #4b5563;
            font-size: 11px;
            font-weight: 700;
            transition: background 160ms ease, border-color 160ms ease, color 160ms ease;
        }

        .target-chip.is-active {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }

        /* Ukuran panel chat mengikuti tinggi layar, tidak memenuhi halaman. */
        .chat-panel {
            height: clamp(340px, calc(100dvh - 300px), 500px);
        }

        /* Gelembung chat: pill membulat dengan ekor kecil di sudut bawah. */
        .chat-bubble {
            position: relative;
            width: fit-content;
            max-width: min(78%, 21rem);
            border-radius: 18px;
            padding: 6px 12px;
            box-shadow: 0 1px 3px rgba(17, 24, 39, 0.08);
        }

        /* Jam kecil menempel di pojok kanan bawah gelembung. */
        .chat-time {
            float: right;
            margin: 5px 0 0 8px;
            font-size: 8px;
            line-height: 1;
            letter-spacing: 0.02em;
        }

        .chat-bubble::after {
            content: "";
            position: absolute;
            bottom: 0;
            width: 11px;
            height: 11px;
            background: inherit;
            transform: translateY(6px);
        }

        .chat-bubble.is-left {
            border-bottom-left-radius: 5px;
        }

        .chat-bubble.is-left::after {
            left: 1px;
            clip-path: polygon(0 0, 100% 0, 0 100%);
        }

        .chat-bubble.is-right {
            border-bottom-right-radius: 5px;
        }

        .chat-bubble.is-right::after {
            right: 1px;
            clip-path: polygon(100% 0, 0 0, 100% 100%);
        }

        @media (max-width: 1023px) {
            .chat-panel {
                height: calc(100dvh - 240px);
                min-height: 340px;
            }
        }
    </style>

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-5 md:p-6 mb-4 {{ $chatTerbuka ? 'hidden lg:block' : '' }}">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-xl md:text-2xl font-extrabold text-gray-900">{{ $isSuper ? 'Pusat Bantuan' : 'Bantuan' }}</h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-2xl">
                    {{ $isSuper
                        ? 'Balas pertanyaan siswa dan staff yang masuk lewat halaman Bantuan.'
                        : 'Balas tiket siswa yang diteruskan chatbot, dan kirim pertanyaan Anda ke Super Admin.' }}
                </p>

                <p class="mt-2 inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-1 rounded-full {{ $chatbotAktif ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $chatbotAktif ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $chatbotAktif
                        ? 'Chatbot AI aktif ('.$chatbotModel.')'
                        : 'Chatbot AI belum aktif — menjawab dari basis pengetahuan' }}
                </p>
            </div>

            @if($isSuper)
                <div class="flex flex-wrap gap-1.5">
                    @foreach([
                        'semua' => 'Semua',
                        'menunggu' => 'Menunggu ('.$statistik['menunggu'].')',
                        'dibalas' => 'Dibalas',
                        'selesai' => 'Selesai',
                    ] as $key => $label)
                        <a href="{{ route('admin.bantuan.index', array_filter(['status' => $key === 'semua' ? null : $key])) }}"
                           class="text-[11px] font-bold px-3 py-1.5 rounded-full border transition-colors
                                  {{ $status === $key ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-4 items-start">

        {{-- Kolom kiri: daftar percakapan --}}
        <aside class="{{ $chatTerbuka ? 'hidden lg:block' : '' }} bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-4 pt-4 pb-3 border-b border-gray-100">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-extrabold text-gray-900">Percakapan</h3>
                    <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">
                        {{ $conversations->total() }}
                    </span>
                </div>
                <p class="text-[10px] text-gray-400 mt-1">Percakapan dengan balasan tertunda tampil paling atas.</p>

                <div class="relative mt-2.5">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
                    <input id="conv-search" type="search" placeholder="Cari nama atau subjek..."
                           class="w-full text-xs border border-gray-200 rounded-xl pl-8 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400">
                </div>

                <button type="button" id="new-conv-toggle"
                        class="mt-2 w-full flex items-center justify-center gap-1.5 text-[11px] font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-xl py-2 transition-colors">
                    <i class="fa-solid fa-plus"></i> Percakapan baru
                </button>

                <div id="new-conv-form" class="hidden mt-2 rounded-xl border border-gray-200 bg-gray-50 p-2.5">
                    <form action="{{ route('admin.bantuan.store') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="hidden" name="target_type" id="target-type" value="{{ old('target_type', 'siswa') }}">

                        <p class="text-[10px] font-bold text-gray-500">Kirim kepada</p>
                        <div class="grid grid-cols-2 gap-1.5">
                            <button type="button" data-target="siswa" class="target-chip {{ old('target_type') === 'staff' ? '' : 'is-active' }}">
                                <i class="fa-solid fa-user-graduate"></i> Siswa
                            </button>
                            <button type="button" data-target="staff" class="target-chip {{ old('target_type') === 'staff' ? 'is-active' : '' }}">
                                <i class="fa-solid {{ $isSuper ? 'fa-user-tie' : 'fa-user-shield' }}"></i>
                                {{ $isSuper ? 'Staff' : 'Super Admin' }}
                            </button>
                        </div>

                        <select name="target_id" id="target-siswa" required
                                class="w-full text-xs border border-gray-200 rounded-lg px-2.5 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswaList as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->name }}{{ $siswa->kelas ? ' · '.$siswa->kelas : '' }}</option>
                            @endforeach
                        </select>

                        <select name="target_id" id="target-staff" required disabled
                                class="hidden w-full text-xs border border-gray-200 rounded-lg px-2.5 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                            <option value="">-- Pilih {{ $isSuper ? 'Staff' : 'Super Admin' }} --</option>
                            @foreach(($isSuper ? $staffList : $superadminList) as $tujuan)
                                <option value="{{ $tujuan->id }}">{{ $tujuan->name }}</option>
                            @endforeach
                        </select>

                        <input type="text" name="subjek" maxlength="200" placeholder="Subjek (opsional)"
                               value="{{ old('subjek') }}"
                               class="w-full text-xs border border-gray-200 rounded-lg px-2.5 py-2 focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                        <textarea name="pesan" rows="3" required maxlength="2000"
                                  placeholder="Tulis pesan untuk {{ $isSuper ? 'staff atau siswa' : 'siswa atau Super Admin' }}..."
                                  class="w-full text-xs border border-gray-200 rounded-lg px-2.5 py-2 resize-none focus:outline-none focus:ring-2 focus:ring-gray-900/10">{{ old('pesan') }}</textarea>
                        @error('target_id') <p class="text-[10px] text-red-500">{{ $message }}</p> @enderror
                        @error('pesan') <p class="text-[10px] text-red-500">{{ $message }}</p> @enderror
                        <button type="submit" class="w-full text-[11px] font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-lg py-2 transition-colors">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Kirim pesan
                        </button>
                    </form>
                </div>
            </div>

            <div id="conv-list" class="divide-y divide-gray-100 overflow-y-auto chat-scroll" style="max-height: calc(100vh - 330px); min-height: 240px;">
                @forelse($conversations as $c)
                    @php
                        $isActive = $active && $active->id === $c->id;
                        $waktu = $c->last_message_at ?? $c->created_at;
                        $preview = $c->latestMessage->body ?? $c->subject;
                    @endphp
                    <a href="{{ route('admin.bantuan.index', array_filter(array_merge($listQuery, ['conversation' => $c->id]))) }}"
                       class="conv-item block px-3.5 py-3 transition-colors {{ $isActive ? 'is-active' : '' }}"
                       data-search="{{ strtolower(($c->user->name ?? '').' '.$c->subject) }}">
                        <div class="flex items-start gap-2.5">
                            <span class="w-9 h-9 rounded-full grid place-items-center text-[11px] font-bold text-white bg-gray-800 shrink-0">
                                {{ strtoupper(substr($c->user->name ?? '?', 0, 1)) }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-extrabold text-gray-900 truncate">{{ $c->user->name ?? '-' }}</p>
                                    <span class="text-[9.5px] text-gray-400 shrink-0">
                                        {{ $waktu->isToday() ? $waktu->format('H:i') : $waktu->format('d M') }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-1 mt-1">
                                    <span class="text-[8.5px] font-bold px-1.5 py-0.5 rounded bg-gray-100 text-gray-600">
                                        {{ $c->role === 'staff' ? 'Staff' : 'Siswa' }}
                                    </span>
                                    @if($c->status === 'menunggu')
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    @endif
                                </div>

                                <p class="text-[10.5px] text-gray-500 truncate mt-1">{{ $preview }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        <i class="fa-solid fa-comments text-2xl text-gray-300 mb-2"></i>
                        <p class="text-xs">Belum ada percakapan.</p>
                    </div>
                @endforelse
            </div>

            @if($conversations->hasPages())
                <div class="px-3 py-2 border-t border-gray-100 text-[10px]">
                    {{ $conversations->links() }}
                </div>
            @endif
        </aside>

        {{-- Kolom kanan: panel percakapan --}}
        <section class="chat-panel {{ $chatTerbuka ? 'flex' : 'hidden lg:flex' }} bg-white rounded-2xl border border-gray-200 overflow-hidden flex-col">
            @if($active)
                <header class="flex items-center gap-3 px-4 py-3 border-b border-gray-200 shrink-0">
                    @if($chatTerbuka)
                        <a href="{{ route('admin.bantuan.index') }}" title="Kembali ke daftar"
                           class="lg:hidden w-9 h-9 rounded-full grid place-items-center text-gray-600 bg-gray-100 hover:bg-gray-200 shrink-0">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    @endif
                    <span class="w-10 h-10 rounded-full grid place-items-center text-xs font-bold text-white bg-gray-800 shrink-0">
                        {{ strtoupper(substr($active->user->name ?? '?', 0, 1)) }}
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-extrabold text-gray-900 truncate">{{ $active->user->name ?? '-' }}</p>
                        <p class="text-[11px] text-gray-500 truncate">
                            {{ $active->role === 'staff' ? 'Staff ke Super Admin' : 'Siswa' }}
                            @if($active->user?->email)
                                <span class="text-gray-300">·</span> {{ $active->user->email }}
                            @endif
                            @if(! $isSuper && $active->role === 'siswa' && $active->handler)
                                <span class="text-gray-300">·</span>
                                <span class="font-semibold text-gray-600">Diteruskan ke {{ $active->handler->name }}</span>
                            @endif
                        </p>
                        <p class="text-[10px] text-gray-400 truncate">{{ $active->subject }}</p>
                    </div>

                    <span class="hidden sm:inline-block text-[9.5px] font-bold px-2.5 py-1 rounded-full shrink-0 bg-gray-100 text-gray-600">
                        {{ $active->statusLabel() }}
                    </span>

                    @if($active->status !== 'selesai')
                        <form class="hidden sm:block" action="{{ route('admin.bantuan.selesai', $active) }}" method="POST" onsubmit="return confirm('Tandai percakapan ini selesai?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="Tandai selesai"
                                    class="w-9 h-9 rounded-full grid place-items-center text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>
                    @endif

                    @if($active->status === 'menunggu')
                        <form action="{{ route('admin.bantuan.baca', $active) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="Tandai dibaca" aria-label="Tandai dibaca"
                                    class="w-9 h-9 rounded-full grid place-items-center text-sky-600 bg-sky-50 hover:bg-sky-100 transition-colors">
                                <i class="fa-solid fa-envelope-open"></i>
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.bantuan.destroy', $active) }}" method="POST" onsubmit="return confirm('Hapus percakapan ini beserta seluruh pesannya?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Hapus percakapan" aria-label="Hapus percakapan"
                                class="w-9 h-9 rounded-full grid place-items-center text-red-600 bg-red-50 hover:bg-red-100 transition-colors">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </header>

                @if($isSuper && $active->role === 'siswa' && $active->status !== 'selesai')
                    <div class="px-4 py-2 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center gap-2 shrink-0">
                        <p class="text-[11px] text-gray-600">
                            Diteruskan ke:
                            <b>{{ $active->handler->name ?? 'belum ditentukan' }}</b>
                        </p>
                        <form action="{{ route('admin.bantuan.rute', $active) }}" method="POST" class="ml-auto flex items-center gap-1.5">
                            @csrf
                            @method('PATCH')
                            <select name="staff_id" required aria-label="Pilih staff tujuan"
                                    class="text-[11px] border border-gray-200 rounded-lg px-2 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-gray-900/10">
                                <option value="">Pilih staff...</option>
                                @foreach($staffList as $staf)
                                    <option value="{{ $staf->id }}" @selected($active->handled_by === $staf->id)>{{ $staf->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="text-[11px] font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-lg px-3 py-1.5 transition-colors">
                                Teruskan
                            </button>
                        </form>
                    </div>
                @endif

                @if($active->status === 'menunggu')
                    <div class="px-4 py-2 bg-amber-50 border-b border-amber-100 text-[11px] text-amber-700 shrink-0">
                        <i class="fa-solid fa-hourglass-half mr-1"></i>
                        Menunggu jawaban. Balasan Anda akan tampil di halaman Bantuan pengguna.
                    </div>
                @elseif($active->status === 'selesai')
                    <div class="px-4 py-2 bg-emerald-50 border-b border-emerald-100 text-[11px] text-emerald-700 shrink-0">
                        <i class="fa-solid fa-circle-check mr-1"></i>
                        Percakapan sudah selesai.
                    </div>
                @endif

                <div id="chat-thread" class="chat-canvas chat-scroll flex-1 overflow-y-auto px-4 py-4 space-y-3">
                    @foreach($active->messages as $message)
                        @php
                            // Orientasi tetap: pesan Admin/Super Admin di kiri, staff di kanan.
                            $dariAdmin = $message->sender_type === 'admin';
                        @endphp
                        <div class="flex {{ $dariAdmin ? 'justify-start' : 'justify-end' }}">
                            <div class="chat-bubble text-[12px] leading-snug whitespace-pre-line
                                        {{ $dariAdmin
                                            ? 'is-left bg-white border border-gray-200 text-gray-800'
                                            : 'is-right bg-gray-900 text-white' }}">
                                <p>{{ $message->body }}<span class="chat-time {{ $dariAdmin ? 'text-gray-400' : 'text-white/70' }}">{{ $message->created_at->format('H:i') }}</span></p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($active->status !== 'selesai')
                    <form action="{{ route('admin.bantuan.balas', $active) }}" method="POST" class="p-3 border-t border-gray-200 shrink-0 bg-white">
                        @csrf
                        <textarea name="pesan" rows="2" required maxlength="2000"
                                  placeholder="{{ $active->role === 'staff' && ! $isSuper ? 'Tulis pesan lanjutan untuk Super Admin...' : 'Tulis balasan yang akan dilihat pengguna...' }}"
                                  class="w-full text-sm border border-gray-200 rounded-xl p-3 resize-none focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400"></textarea>
                        @error('pesan') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror

                        <div class="flex flex-wrap items-center justify-between gap-2 mt-2">
                            <p class="text-[10px] text-gray-400">
                                Balasan tampil di halaman Bantuan pengguna dan tercatat sebagai riwayat percakapan.
                            </p>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 text-white text-sm font-bold px-5 py-2.5 rounded-xl bg-gray-900 hover:bg-gray-800 transition-colors">
                                <i class="fa-solid fa-paper-plane"></i>
                                {{ $active->role === 'staff' && ! $isSuper ? 'Kirim pesan' : 'Kirim balasan' }}
                            </button>
                        </div>
                    </form>
                @endif
            @else
                <div class="flex-1 grid place-items-center text-center p-8">
                    <div>
                        <div class="w-16 h-16 rounded-full grid place-items-center mx-auto mb-3 text-gray-600 bg-gray-100">
                            <i class="fa-solid fa-comments text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-gray-800">Belum ada percakapan dipilih</h3>
                        <p class="text-sm text-gray-500 mt-1 max-w-xs">
                            Pilih percakapan di kolom kiri untuk melihat dan membalas pesan.
                        </p>
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const thread = document.getElementById('chat-thread');
        if (thread) {
            thread.scrollTop = thread.scrollHeight;
        }

        const search = document.getElementById('conv-search');
        const list = document.getElementById('conv-list');
        if (search && list) {
            search.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();
                list.querySelectorAll('.conv-item').forEach(function (item) {
                    item.style.display = (item.dataset.search || '').includes(q) ? '' : 'none';
                });
            });
        }

        const toggle = document.getElementById('new-conv-toggle');
        const form = document.getElementById('new-conv-form');
        if (toggle && form) {
            toggle.addEventListener('click', function () {
                form.classList.toggle('hidden');
            });
        }

        // Pilih tujuan percakapan: siswa atau staff / Super Admin.
        const tipe = document.getElementById('target-type');
        const pilihSiswa = document.getElementById('target-siswa');
        const pilihStaff = document.getElementById('target-staff');
        const chips = document.querySelectorAll('.target-chip');

        function pilihTujuan(nilai) {
            if (tipe) tipe.value = nilai;
            chips.forEach(function (chip) {
                chip.classList.toggle('is-active', chip.dataset.target === nilai);
            });

            if (! pilihSiswa || ! pilihStaff) return;

            const keStaff = nilai === 'staff';
            pilihSiswa.classList.toggle('hidden', keStaff);
            pilihSiswa.disabled = keStaff;
            pilihStaff.classList.toggle('hidden', ! keStaff);
            pilihStaff.disabled = ! keStaff;
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                pilihTujuan(chip.dataset.target);
            });
        });

        if (tipe && tipe.value === 'staff') {
            pilihTujuan('staff');
        }
    })();
</script>
@endpush
