<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = ['kunci', 'nilai'];

    /**
     * Tarif denda keterlambatan per hari untuk semua buku.
     */
    public static function dendaPerHari(): int
    {
        $nilai = static::query()->where('kunci', 'denda_per_hari')->value('nilai');

        return $nilai === null ? 7000 : (int) $nilai;
    }

    public static function set(string $kunci, string|int $nilai): void
    {
        static::query()->updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => (string) $nilai],
        );
    }
}
