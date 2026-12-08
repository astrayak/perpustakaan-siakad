@extends('layouts.siswa')

@section('title', 'Bantuan')

@section('content')
    <style>
        /* Gelembung chat: pill membulat dengan ekor kecil di sudut bawah. */
        .chat-bubble {
            position: relative;
            width: fit-content;
            max-width: 100%;
            border-radius: 18px;
            padding: 9px 14px 8px;
            box-shadow: 0 1px 3px rgba(17, 24, 39, 0.08);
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
            margin-left: auto;
        }

        .chat-bubble.is-right::after {
            right: 1px;
            clip-path: polygon(100% 0, 0 0, 100% 100%);
        }
    </style>

    <div class="mb-4">
        <h2 class="text-2xl font-extrabold text-gray-900">Bantuan</h2>
        <p class="text-sm text-gray-500 mt-0.5">Tanya chatbot perpustakaan. Jika belum terjawab, pertanyaan diteruskan ke staff.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-4 items-start">
        {{-- Riwayat percakapan + pertanyaan baru --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <h3 class="text-sm font-bold text-gray-800 mb-2"><i class="fa-solid fa-plus text-gray-900 mr-1"></i>Percakapan Baru</h3>
                <form action="{{ route('siswa.bantuan.store') }}" method="POST" class="space-y-2">
                    @csrf
                    <textarea name="pesan" rows="3" required maxlength="2000"
                              class="w-full text-sm border border-gray-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-gray-900"
                              placeholder="Tulis pertanyaan Anda...">{{ old('pesan') }}</textarea>
                    @error('pesan') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold py-2.5 rounded-xl transition-colors">
                        <i class="fa-solid fa-paper-plane mr-1"></i> Kirim
                    </button>
                </form>

                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach(['Cara pinjam buku', 'Jam buka perpustakaan', 'Denda keterlambatan'] as $saran)
                        <button type="button" onclick="document.querySelector('textarea[name=pesan]').value = '{{ $saran }}';"
                                class="text-[10px] font-semibold text-gray-600 bg-gray-100 hover:bg-gray-100 hover:text-gray-900 px-2.5 py-1.5 rounded-lg transition-colors">
                            {{ $saran }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <h3 class="text-sm font-bold text-gray-800 mb-2"><i class="fa-solid fa-clock-rotate-left text-gray-400 mr-1"></i>Riwayat Percakapan</h3>

                <div class="space-y-1.5 max-h-72 overflow-y-auto">
                    @forelse($conversations as $item)
                        <a href="{{ route('siswa.bantuan.index', ['conversation' => $item->id]) }}"
                           class="block rounded-xl px-3 py-2.5 border transition-colors {{ $active && $active->id === $item->id ? 'bg-gray-100 border-gray-300' : 'border-transparent hover:bg-gray-50' }}">
                            <p class="text-xs font-bold text-gray-800 line-clamp-1">{{ $item->subject }}</p>
                            <div class="flex items-center justify-between mt-1">
                                <span class="text-[10px] text-gray-400">{{ ($item->last_message_at ?? $item->created_at)->diffForHumans() }}</span>
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md {{ $item->statusColor() }}">{{ $item->statusLabel() }}</span>
                            </div>
                        </a>
                    @empty
                        <p class="text-xs text-gray-400 text-center py-4">Belum ada percakapan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Panel chat --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col overflow-hidden"
             style="height: clamp(420px, calc(100dvh - 260px), 620px); min-height: 420px;">
            @if($active)
                <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-2 shrink-0">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate">{{ $active->subject }}</p>
                        <p class="text-[11px] text-gray-400">Dimulai {{ $active->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full shrink-0 {{ $active->statusColor() }}">{{ $active->statusLabel() }}</span>
                </div>

                @if($active->status === 'menunggu')
                    <div class="px-4 py-2 bg-amber-50 border-b border-amber-100 text-[11px] text-amber-700 shrink-0">
                        <i class="fa-solid fa-hourglass-half mr-1"></i>
                        Pertanyaan Anda sudah diteruskan ke staff perpustakaan. Jawaban akan muncul di sini.
                    </div>
                @endif

                <div id="chat-thread" class="flex-1 overflow-y-auto px-4 py-4 space-y-3 bg-gray-50/50">
                    @foreach($active->messages as $message)
                        @php
                            $dariSaya = $message->sender_type === 'user';
                        @endphp
                        <div class="flex {{ $dariSaya ? 'justify-end' : 'justify-start' }}">
                            <div style="max-width: min(85%, 30rem);">
                                <div class="flex items-center gap-1.5 mb-1 {{ $dariSaya ? 'justify-end' : '' }}">
                                    @if(! $dariSaya)
                                        <span class="w-5 h-5 rounded-full grid place-items-center text-[9px] text-white {{ $message->isFromBot() ? 'bg-gray-600' : 'bg-gray-900' }}">
                                            <i class="fa-solid {{ $message->isFromBot() ? 'fa-robot' : 'fa-user-shield' }}"></i>
                                        </span>
                                    @endif
                                    <span class="text-[10px] font-semibold text-gray-400">
                                        {{ $dariSaya ? 'Anda' : ($message->isFromBot() ? 'Chatbot' : ($message->user->name ?? 'Staff')) }}
                                    </span>
                                    <span class="text-[10px] text-gray-300">{{ $message->created_at->format('H:i') }}</span>
                                </div>
                                <div class="chat-bubble text-sm whitespace-pre-line leading-relaxed
                                    {{ $dariSaya ? 'is-right bg-gray-900 text-white' : 'is-left bg-white border border-gray-100 text-gray-700' }}">
                                    {{ $message->body }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form action="{{ route('siswa.bantuan.pesan', $active) }}" method="POST" class="p-3 border-t border-gray-100 shrink-0 flex items-end gap-2">
                    @csrf
                    <textarea name="pesan" rows="1" required maxlength="2000" placeholder="Tulis pesan..."
                              class="flex-1 text-sm border border-gray-200 rounded-xl px-3 py-2.5 resize-none focus:outline-none focus:ring-2 focus:ring-gray-900"></textarea>
                    <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white w-10 h-10 rounded-xl grid place-items-center shrink-0 transition-colors">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            @else
                <div class="flex-1 grid place-items-center text-center p-8">
                    <div>
                        <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-900 grid place-items-center mx-auto mb-3">
                            <i class="fa-solid fa-headset text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-gray-800">Ada yang bisa dibantu?</h3>
                        <p class="text-sm text-gray-500 mt-1 max-w-sm">Tulis pertanyaan pada kolom di samping. Chatbot akan menjawab pertanyaan umum, dan meneruskannya ke staff bila perlu.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const thread = document.getElementById('chat-thread');
        if (thread) {
            thread.scrollTop = thread.scrollHeight;
        }
    })();
</script>
@endpush
