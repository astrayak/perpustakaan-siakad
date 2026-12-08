<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_STAFF = 'staff';

    public const ROLE_SISWA = 'siswa';

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'nis', 'kelas', 'tahun_lulus', 'no_hp', 'alamat', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi: 1 user (siswa) bisa punya banyak peminjaman
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    // Helper untuk cek role
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    /**
     * Memiliki akses ke panel admin (super admin atau staff perpustakaan).
     */
    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->isStaff();
    }

    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    public static function roleLabel(?string $role): string
    {
        return match ($role) {
            self::ROLE_SUPER_ADMIN, 'admin' => __('ui.role_super_admin'),
            self::ROLE_STAFF => __('ui.role_staff'),
            self::ROLE_SISWA => __('ui.role_siswa'),
            default => ucfirst((string) $role),
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return self::roleLabel($this->role);
    }
}
