<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginLog extends Model
{
    protected $fillable = [
        'user_id', 'name', 'role', 'ip_address', 'user_agent', 'session_id', 'login_at', 'logout_at',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Sesi masih aktif jika belum logout dan umur sesi belum melewati batas sesi.
     */
    public function isActive(): bool
    {
        if ($this->logout_at !== null) {
            return false;
        }

        $batas = now()->subMinutes((int) config('session.lifetime', 120));

        return $this->login_at->greaterThanOrEqualTo($batas);
    }
}
