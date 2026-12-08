<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        $items = [
            [
                'judul' => 'Perpustakaan Sekolah Kini Bisa Diakses Online',
                'jenis' => 'internal',
                'ringkasan' => 'Cek katalog, ajukan peminjaman, dan pantau riwayat buku langsung dari halaman siswa.',
                'isi' => "Mulai hari ini seluruh siswa dapat mencari koleksi buku perpustakaan tanpa harus datang ke ruang baca. Pilih buku pada halaman Katalog, lalu tekan tombol Pinjam Buku.\n\nSetelah peminjaman diajukan, tunjukkan QR peminjaman kepada petugas perpustakaan untuk mengambil buku. Jangan lupa mengembalikan tepat waktu agar tidak dikenakan denda.",
            ],
            [
                'judul' => 'Tips Merawat Buku Pinjaman',
                'jenis' => 'internal',
                'ringkasan' => 'Simpan buku di tempat kering dan hindari melipat halaman agar koleksi tetap awet.',
                'isi' => "Buku perpustakaan adalah milik bersama. Simpan buku di tas atau rak yang kering, jangan menulis di halaman, dan jangan melipat sudut halaman sebagai penanda.\n\nJika buku rusak atau hilang saat dipinjam, segera laporkan ke staff perpustakaan melalui menu Bantuan.",
            ],
        ];

        foreach ($items as $item) {
            Berita::firstOrCreate(
                ['judul' => $item['judul']],
                $item + [
                    'user_id' => $author?->id,
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }
    }
}
