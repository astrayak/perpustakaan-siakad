<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use App\Models\User;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BantuanController extends Controller
{
    public function index(Request $request, ChatbotService $chatbot)
    {
        $user = auth()->user();
        $status = $request->get('status', 'semua');

        $query = SupportConversation::with(['user', 'handler', 'latestMessage'])
            ->withCount('messages')
            ->latest('last_message_at')
            ->latest();

        if ($user->isSuperAdmin()) {
            if ($status !== 'semua') {
                $query->where('status', $status);
            }

            if (in_array($request->get('tipe'), ['siswa', 'staff'], true)) {
                $query->where('role', $request->get('tipe'));
            }
        } else {
            // Staff: tiket siswa yang dieskalasi + percakapan pribadi ke Super Admin.
            $query->where(function ($q) use ($user) {
                $q->where(function ($siswa) use ($user) {
                    $siswa->where('role', 'siswa')
                        ->whereIn('status', [SupportConversation::STATUS_MENUNGGU, SupportConversation::STATUS_DIBALAS, SupportConversation::STATUS_DIBACA])
                        ->where(function ($tujuan) use ($user) {
                            $tujuan->whereNull('handled_by')->orWhere('handled_by', $user->id);
                        });
                })->orWhere(function ($sendiri) use ($user) {
                    $sendiri->where('role', 'staff')->where('user_id', $user->id);
                });
            });
        }

        $conversations = $query->paginate(15)->withQueryString();

        // Percakapan aktif ditampilkan langsung di halaman yang sama (tanpa halaman detail).
        $active = null;

        if ($request->filled('conversation')) {
            $active = SupportConversation::with(['user', 'handler', 'messages.user'])
                ->find($request->integer('conversation'));

            abort_if(! $active, 404);

            $this->authorizeAccess($active);
        } elseif ($conversations->isNotEmpty()) {
            $active = SupportConversation::with(['user', 'handler', 'messages.user'])
                ->find($conversations->first()->id);
        }

        $statistik = [
            'menunggu' => SupportConversation::where('status', SupportConversation::STATUS_MENUNGGU)->count(),
            'dibalas' => SupportConversation::where('status', SupportConversation::STATUS_DIBALAS)->count(),
            'selesai' => SupportConversation::where('status', SupportConversation::STATUS_SELESAI)->count(),
        ];

        // Super Admin dapat memulai percakapan ke staff atau siswa,
        // Staff dapat memulai percakapan ke siswa atau Super Admin.
        $staffList = $user->isSuperAdmin()
            ? User::where('role', User::ROLE_STAFF)->orderBy('name')->get()
            : collect();

        $superadminList = $user->isSuperAdmin()
            ? collect()
            : User::where('role', User::ROLE_SUPER_ADMIN)->orderBy('name')->get();

        $siswaList = User::where('role', User::ROLE_SISWA)->orderBy('name')->get();

        return view('admin.bantuan.index', [
            'conversations' => $conversations,
            'status' => $status,
            'statistik' => $statistik,
            'active' => $active,
            'chatbotAktif' => $chatbot->aiAktif(),
            'chatbotModel' => $chatbot->namaModel(),
            'staffList' => $staffList,
            'superadminList' => $superadminList,
            'siswaList' => $siswaList,
        ]);
    }

    public function show(SupportConversation $conversation)
    {
        $this->authorizeAccess($conversation);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'target_type' => ['required', 'in:siswa,staff'],
            'target_id' => ['required', 'integer', 'exists:users,id'],
            'subjek' => ['nullable', 'string', 'max:200'],
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $target = User::findOrFail($data['target_id']);
        $subjek = $data['subjek'] ?: Str::limit($data['pesan'], 60);

        // Percakapan baru dengan siswa: terlihat di halaman Bantuan siswa.
        if ($data['target_type'] === 'siswa') {
            return $this->mulaiUntukSiswa($user, $target, $subjek, $data['pesan']);
        }

        // Super Admin memulai percakapan yang ditujukan ke seorang staff.
        if ($user->isSuperAdmin()) {
            abort_unless($target->isStaff(), 422, 'Percakapan hanya dapat ditujukan ke staff perpustakaan.');

            $conversation = SupportConversation::create([
                'user_id' => $target->id,
                'role' => 'staff',
                'subject' => $subjek,
                'status' => SupportConversation::STATUS_MENUNGGU,
                'handled_by' => $user->id,
                'escalated_at' => now(),
                'last_message_at' => now(),
            ]);

            SupportMessage::create([
                'conversation_id' => $conversation->id,
                'sender_type' => 'admin',
                'user_id' => $user->id,
                'body' => $data['pesan'],
            ]);

            return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
                ->with('success', 'Pesan Anda sudah dikirim ke staff terkait.');
        }

        abort_unless($target->isSuperAdmin(), 422, 'Percakapan hanya dapat ditujukan ke Super Admin.');

        $conversation = SupportConversation::create([
            'user_id' => $user->id,
            'role' => 'staff',
            'subject' => $subjek,
            'status' => SupportConversation::STATUS_MENUNGGU,
            'handled_by' => $target->id,
            'escalated_at' => now(),
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'user_id' => $user->id,
            'body' => $data['pesan'],
        ]);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
            ->with('success', 'Pesan Anda sudah dikirim ke Super Admin.');
    }

    /**
     * Super Admin atau Staff memulai percakapan langsung dengan seorang siswa.
     */
    private function mulaiUntukSiswa(User $pengirim, User $target, string $subjek, string $pesan)
    {
        abort_unless($target->isSiswa(), 422, 'Pilih siswa yang valid sebagai tujuan percakapan.');

        $conversation = SupportConversation::create([
            'user_id' => $target->id,
            'role' => 'siswa',
            'subject' => $subjek,
            'status' => SupportConversation::STATUS_MENUNGGU,
            'handled_by' => $pengirim->id,
            'escalated_at' => now(),
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'admin',
            'user_id' => $pengirim->id,
            'body' => $pesan,
        ]);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
            ->with('success', 'Pesan Anda sudah dikirim ke '.$target->name.'.');
    }

    public function balas(Request $request, SupportConversation $conversation)
    {
        $this->authorizeAccess($conversation);

        $data = $request->validate([
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $user = auth()->user();

        // Balasan pada percakapan staff -> Super Admin dari sisi staff adalah pesan lanjutan.
        $dariStaff = $conversation->role === 'staff' && ! $user->isSuperAdmin();

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => $dariStaff ? 'user' : 'admin',
            'user_id' => $user->id,
            'body' => $data['pesan'],
        ]);

        $conversation->update([
            'status' => $dariStaff ? SupportConversation::STATUS_MENUNGGU : SupportConversation::STATUS_DIBALAS,
            'handled_by' => $dariStaff ? $conversation->handled_by : $user->id,
            'last_message_at' => now(),
        ]);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
            ->with('success', $dariStaff ? 'Pesan lanjutan terkirim.' : 'Balasan terkirim.');
    }

    /**
     * Super Admin mengarahkan tiket siswa ke staff tertentu.
     */
    public function rute(Request $request, SupportConversation $conversation)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);
        abort_unless($conversation->role === 'siswa', 422, 'Hanya tiket siswa yang dapat diteruskan ke staff.');

        $data = $request->validate([
            'staff_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $staff = User::where('role', User::ROLE_STAFF)->findOrFail($data['staff_id']);

        $conversation->update([
            'handled_by' => $staff->id,
            'status' => SupportConversation::STATUS_MENUNGGU,
            'last_message_at' => now(),
        ]);

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'bot',
            'body' => 'Percakapan ini diteruskan ke staff '.$staff->name.'. Mohon tunggu balasan dari staff perpustakaan.',
        ]);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
            ->with('success', 'Percakapan diteruskan ke '.$staff->name.'.');
    }

    public function selesai(SupportConversation $conversation)
    {
        $this->authorizeAccess($conversation);

        $conversation->update([
            'status' => SupportConversation::STATUS_SELESAI,
            'handled_by' => auth()->id(),
        ]);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
            ->with('success', 'Percakapan ditandai selesai.');
    }

    public function tandaiBaca(SupportConversation $conversation)
    {
        $this->authorizeAccess($conversation);

        $conversation->update([
            'status' => SupportConversation::STATUS_DIBACA,
            'handled_by' => auth()->id(),
        ]);

        return redirect()->route('admin.bantuan.index', ['conversation' => $conversation->id])
            ->with('success', 'Percakapan ditandai sudah dibaca.');
    }

    public function destroy(SupportConversation $conversation)
    {
        $this->authorizeAccess($conversation);

        $conversation->messages()->delete();
        $conversation->delete();

        return redirect()->route('admin.bantuan.index')
            ->with('success', 'Percakapan berhasil dihapus.');
    }

    private function authorizeAccess(SupportConversation $conversation): void
    {
        $user = auth()->user();

        $boleh = $user->isSuperAdmin()
            || ($conversation->role === 'siswa'
                && (is_null($conversation->handled_by) || $conversation->handled_by === $user->id))
            || $conversation->user_id === $user->id;

        abort_unless($boleh, 403);
    }
}
