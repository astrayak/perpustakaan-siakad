<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppUpdate extends Model
{
    protected $table = 'app_updates';

    protected $fillable = [
        'version', 'judul', 'changelog', 'package_path', 'github_url',
        'is_applied', 'applied_at', 'applied_by',
    ];

    protected $casts = [
        'is_applied' => 'boolean',
        'applied_at' => 'datetime',
    ];

    public function appliedBy()
    {
        return $this->belongsTo(User::class, 'applied_by');
    }

    /**
     * Sumber pembaruan yang bisa dipasang: paket ZIP atau tautan GitHub.
     */
    public function hasSource(): bool
    {
        return filled($this->package_path) || filled($this->github_url);
    }

    public function sumberLabel(): string
    {
        if (filled($this->github_url)) {
            return 'GitHub';
        }

        return filled($this->package_path) ? 'Paket ZIP' : 'Tanpa sumber';
    }
}
