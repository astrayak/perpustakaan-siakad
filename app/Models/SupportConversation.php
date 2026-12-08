<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportConversation extends Model
{
    public const STATUS_BOT = 'bot';

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIBALAS = 'dibalas';

    public const STATUS_DIBACA = 'dibaca';

    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'user_id', 'role', 'subject', 'status', 'handled_by',
        'escalated_at', 'last_message_at',
    ];

    protected $casts = [
        'escalated_at' => 'datetime',
        'last_message_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function messages()
    {
        return $this->hasMany(SupportMessage::class, 'conversation_id')->orderBy('created_at');
    }

    public function latestMessage()
    {
        return $this->hasOne(SupportMessage::class, 'conversation_id')->latestOfMany();
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function isOpen(): bool
    {
        return $this->status !== self::STATUS_SELESAI;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_BOT => 'Dijawab Chatbot',
            self::STATUS_MENUNGGU => 'Menunggu Jawaban',
            self::STATUS_DIBALAS => 'Sudah Dibalas',
            self::STATUS_DIBACA => 'Dibaca',
            self::STATUS_SELESAI => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_BOT => 'bg-sky-50 text-sky-600',
            self::STATUS_MENUNGGU => 'bg-amber-50 text-amber-600',
            self::STATUS_DIBALAS => 'bg-emerald-50 text-emerald-600',
            self::STATUS_DIBACA => 'bg-sky-50 text-sky-600',
            self::STATUS_SELESAI => 'bg-gray-100 text-gray-500',
            default => 'bg-gray-100 text-gray-500',
        };
    }
}
