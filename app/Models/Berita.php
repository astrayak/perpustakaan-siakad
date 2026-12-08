<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    protected $table = 'beritas';

    protected $fillable = [
        'user_id', 'judul', 'jenis', 'url', 'ringkasan', 'isi',
        'gambar_url', 'gambar_path', 'is_published', 'published_at',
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

    public function isLink(): bool
    {
        return $this->jenis === 'link';
    }

    /**
     * Gambar berita: URL dari tautan, atau gambar yang diunggah dari laptop.
     */
    public function gambarUrl(): ?string
    {
        if (filled($this->gambar_url)) {
            return $this->gambar_url;
        }

        if ($this->gambar_path && Storage::disk('public')->exists($this->gambar_path)) {
            return asset('storage/'.$this->gambar_path);
        }

        return null;
    }
}
