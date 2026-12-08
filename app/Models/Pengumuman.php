<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = [
        'user_id', 'judul', 'isi', 'target', 'is_published', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUntuk($query, string $target)
    {
        return $query->whereIn('target', [$target, 'semua']);
    }

    public function targetLabel(): string
    {
        return match ($this->target) {
            'staff' => 'Staff',
            'semua' => 'Siswa & Staff',
            default => 'Siswa',
        };
    }
}
