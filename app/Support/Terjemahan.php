<?php

namespace App\Support;

class Terjemahan
{
    /**
     * @var array<string, string>|null
     */
    private static ?array $kamus = null;

    /**
     * Terjemahkan satu potong teks antarmuka. Null bila tidak ada padanannya.
     */
    public static function teks(string $teks): ?string
    {
        if (app()->getLocale() !== 'en') {
            return null;
        }

        $polos = html_entity_decode($teks, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $kamus = self::$kamus ??= (array) trans('halaman');

        if (isset($kamus[$polos])) {
            return $kamus[$polos];
        }

        foreach (self::pola() as $pola => $ganti) {
            if (preg_match($pola, $polos) === 1) {
                return preg_replace($pola, $ganti, $polos);
            }
        }

        return null;
    }

    /**
     * Kalimat yang memuat nama, angka, atau tanggal.
     *
     * @return array<string, string>
     */
    public static function pola(): array
    {
        return [
            '/^Halo, (.+)$/u' => 'Hello, $1',
            '/^Selamat pagi, (.+)$/u' => 'Good morning, $1',
            '/^Selamat siang, (.+)$/u' => 'Good afternoon, $1',
            '/^Selamat sore, (.+)$/u' => 'Good evening, $1',
            '/^Selamat malam, (.+)$/u' => 'Good evening, $1',
            '/^(\d+) hari lagi$/u' => '$1 days left',
            '/^Lewat (\d+) hari$/u' => '$1 days overdue',
            '/^(\d+) hari terlewat × Rp ([\d.]+) per hari$/u' => '$1 days overdue × Rp $2 per day',
            '/^Rp ([\d.]+) per hari bila melewati jatuh tempo$/u' => 'Rp $1 per day if past due',
            '/^(\d+) pengumuman$/u' => '$1 announcements',
            '/^(\d+) terbaru$/u' => '$1 latest',
            '/^(\d+) login hari ini$/u' => '$1 logins today',
            '/^(\d+) buku ditemukan$/u' => '$1 books found',
            '/^(\d+) pengguna$/u' => '$1 users',
            '/^(\d+) sesi$/u' => '$1 sessions',
            '/^(\d+) aktivitas$/u' => '$1 activities',
            '/^untuk “(.+)”$/u' => 'for “$1”',
            '/^Menunggu \((\d+)\)$/u' => 'Waiting ($1)',
            '/^Dimulai (.+)$/u' => 'Started $1',
            '/^Hapus (.+)$/u' => 'Delete $1',
            '/^Ubah akun (.+)$/u' => 'Edit account $1',
            '/^Ubah data (.+)$/u' => 'Edit student $1',
            '/^Ubah (.+)$/u' => 'Edit $1',
            '/^Pasang pembaruan (.+) sekarang\?$/u' => 'Install update $1 now?',
        ];
    }
}
