<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BantuanController extends Controller
{
    public function __construct(private ChatbotService $chatbot) {}

    public function index(Request $request)
    {
        $user = auth()->user();

        $conversations = SupportConversation::where('user_id', $user->id)
            ->where('role', 'siswa')
            ->withCount('messages')
            ->latest('last_message_at')
            ->latest()
            ->limit(30)
            ->get();

        $active = null;

        if ($request->filled('conversation')) {
            $active = SupportConversation::where('user_id', $user->id)
                ->where('role', 'siswa')
                ->with('messages.user')
                ->findOrFail($request->integer('conversation'));
        } elseif ($conversations->isNotEmpty()) {
            $active = SupportConversation::where('user_id', $user->id)
                ->with('messages.user')
                ->find($conversations->first()->id);
        }

        return view('siswa.bantuan.index', compact('conversations', 'active'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $user = auth()->user();

        $conversation = SupportConversation::create([
            'user_id' => $user->id,
            'role' => 'siswa',
            'subject' => Str::limit($data['pesan'], 60),
            'status' => SupportConversation::STATUS_BOT,
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'user_id' => $user->id,
            'body' => $data['pesan'],
        ]);

        $this->jawabDenganBot($conversation, $data['pesan']);

        return redirect()->route('siswa.bantuan.index', ['conversation' => $conversation->id]);
    }

    public function pesan(Request $request, SupportConversation $conversation)
    {
        $data = $request->validate([
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        abort_unless($conversation->user_id === auth()->id() && $conversation->role === 'siswa', 403);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'user_id' => auth()->id(),
            'body' => $data['pesan'],
        ]);

        // Chatbot selalu menanggapi, termasuk pada percakapan yang sudah
        // pernah dibalas staff. Bot tetap memutuskan sendiri kapan harus
        // meneruskan pertanyaan ke staff (eskalasi).
        $conversation->update(['last_message_at' => now()]);
        $this->jawabDenganBot($conversation, $data['pesan']);

        return redirect()->route('siswa.bantuan.index', ['conversation' => $conversation->id]);
    }

    private function jawabDenganBot(SupportConversation $conversation, string $pesan): void
    {
        $hasil = $this->chatbot->jawab($conversation, $pesan);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'bot',
            'body' => $hasil['jawaban'],
        ]);

        if (! $hasil['terjawab']) {
            $conversation->update([
                'status' => SupportConversation::STATUS_MENUNGGU,
                'escalated_at' => now(),
            ]);

            return;
        }

        // Bila staff sudah pernah ikut menjawab, status tetap menandai
        // bahwa percakapan sedang ditangani staff.
        $pernahDibalasStaff = $conversation->messages()
            ->where('sender_type', 'admin')
            ->exists();

        $conversation->update([
            'status' => $pernahDibalasStaff
                ? SupportConversation::STATUS_DIBALAS
                : ($conversation->handled_by
                    ? SupportConversation::STATUS_MENUNGGU
                    : SupportConversation::STATUS_BOT),
            'escalated_at' => null,
        ]);
    }
}
