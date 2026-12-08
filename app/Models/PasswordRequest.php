<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordRequest extends Model
{
    protected $fillable = ['nis', 'alasan', 'status', 'token', 'diproses_at'];

    protected $casts = [
        'diproses_at' => 'datetime',
    ];

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isDisetujui(): bool
    {
        return $this->status === 'disetujui';
    }

    public function isDitolak(): bool
    {
        return $this->status === 'ditolak';
    }

    /**
     * Permintaan yang masih perlu ditindaklanjuti (belum selesai).
     */
    public function isBerjalan(): bool
    {
        return in_array($this->status, ['pending', 'disetujui', 'ditolak'], true);
    }
}
