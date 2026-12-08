<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SiswaPeminjamanSeeder extends Seeder
{
    /**
     * Password default untuk semua akun siswa dummy.
     */
    public const PASSWORD = 'password';

    public function run(): void
    {
        $petugas = User::whereIn('role', [User::ROLE_SUPER_ADMIN, User::ROLE_STAFF])->first();
        $bukus = $this->seedBuku();

        $siswas = [
            ['name' => 'Ahmad Fauzan', 'nis' => '2024001', 'kelas' => 'X IPA 1', 'tahun_lulus' => 2027],
            ['name' => 'Siti Nurhaliza', 'nis' => '2024002', 'kelas' => 'X IPA 2', 'tahun_lulus' => 2027],
            ['name' => 'Budi Santoso', 'nis' => '2024003', 'kelas' => 'X IPS 1', 'tahun_lulus' => 2027],
            ['name' => 'Dewi Lestari', 'nis' => '2024004', 'kelas' => 'XI IPA 1', 'tahun_lulus' => 2026],
            ['name' => 'Rizky Pratama', 'nis' => '2024005', 'kelas' => 'XI IPA 1', 'tahun_lulus' => 2026],
            ['name' => 'Putri Ayu Wulandari', 'nis' => '2024006', 'kelas' => 'XI IPA 2', 'tahun_lulus' => 2026],
            ['name' => 'Fajar Nugroho', 'nis' => '2024007', 'kelas' => 'XI IPS 1', 'tahun_lulus' => 2026],
            ['name' => 'Ayu Lestari', 'nis' => '2024008', 'kelas' => 'XI IPS 2', 'tahun_lulus' => 2026],
            ['name' => 'Hendra Wijaya', 'nis' => '2024009', 'kelas' => 'XII IPA 1', 'tahun_lulus' => 2025],
            ['name' => 'Maya Sari', 'nis' => '2024010', 'kelas' => 'XII IPA 1', 'tahun_lulus' => 2025],
            ['name' => 'Dimas Saputra', 'nis' => '2024011', 'kelas' => 'XII IPA 2', 'tahun_lulus' => 2025],
            ['name' => 'Nabila Rahma', 'nis' => '2024012', 'kelas' => 'XII IPA 2', 'tahun_lulus' => 2025],
            ['name' => 'Yoga Pratama', 'nis' => '2024013', 'kelas' => 'XII IPS 1', 'tahun_lulus' => 2025],
            ['name' => 'Intan Permata', 'nis' => '2024014', 'kelas' => 'XII IPS 1', 'tahun_lulus' => 2025],
            ['name' => 'Bayu Kurniawan', 'nis' => '2024015', 'kelas' => 'XII IPS 2', 'tahun_lulus' => 2025],
        ];

        $urutan = Peminjaman::whereDate('created_at', today())->count();
        $skenario = ['dikembalikan', 'dipinjam', 'terlambat', 'menunggu_diambil', 'dibatalkan'];

        foreach ($siswas as $index => $data) {
            $siswa = User::updateOrCreate(
                ['nis' => $data['nis']],
                [
                    'name' => $data['name'],
                    'email' => 'siswa'.($index + 1).'@perpus.test',
                    'password' => self::PASSWORD,
                    'role' => User::ROLE_SISWA,
                    'kelas' => $data['kelas'],
                    'tahun_lulus' => $data['tahun_lulus'],
                    'no_hp' => '08'.fake()->numerify('##########'),
                    'alamat' => 'Jl. Pendidikan No. '.fake()->numberBetween(1, 120).', Bandung',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );

            $status = $skenario[$index % count($skenario)];
            $buku = $bukus[$index % $bukus->count()];

            $tanggalPinjam = match ($status) {
                'dikembalikan' => now()->subDays(fake()->numberBetween(20, 40)),
                'terlambat' => now()->subDays(fake()->numberBetween(10, 15)),
                default => now()->subDays(fake()->numberBetween(0, 3)),
            };

            $jatuhTempo = (clone $tanggalPinjam)->addDays(7);
            $urutan++;

            $peminjaman = [
                'kode_peminjaman' => 'PJM-'.$tanggalPinjam->format('Ymd').'-'.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT),
                'user_id' => $siswa->id,
                'buku_id' => $buku->id,
                'qr_token' => (string) Str::uuid(),
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_jatuh_tempo' => $jatuhTempo,
                'status' => $status,
                'petugas_id' => $petugas?->id,
            ];

            if ($status === 'dipinjam') {
                $peminjaman['diambil_at'] = (clone $tanggalPinjam)->addDay();
            }

            if ($status === 'terlambat') {
                $peminjaman['diambil_at'] = (clone $tanggalPinjam)->addDay();
                $peminjaman['denda'] = $jatuhTempo->diffInDays(today()) * 7000;
            }

            if ($status === 'dikembalikan') {
                $tanggalKembali = (clone $jatuhTempo)->subDays(fake()->numberBetween(0, 3));
                $peminjaman['tanggal_kembali'] = $tanggalKembali;
                $peminjaman['diambil_at'] = (clone $tanggalPinjam)->addDay();
                $peminjaman['dikembalikan_at'] = $tanggalKembali;
            }

            if ($status === 'dibatalkan') {
                $peminjaman['catatan'] = 'Dibatalkan oleh siswa.';
            }

            Peminjaman::updateOrCreate(
                ['kode_peminjaman' => $peminjaman['kode_peminjaman']],
                $peminjaman
            );

            if (in_array($status, ['dipinjam', 'terlambat', 'menunggu_diambil'], true)) {
                Buku::whereKey($buku->id)
                    ->where('stok_tersedia', '>', 0)
                    ->decrement('stok_tersedia');
            }
        }

        $this->command?->info('15 siswa dummy + peminjaman berhasil dibuat.');
        $this->command?->info('Email: siswa1@perpus.test s.d. siswa15@perpus.test');
        $this->command?->info('Password semua akun: '.self::PASSWORD);
    }

    /**
     * Pastikan ada data kategori & buku sebagai bahan peminjaman.
     *
     * @return Collection<int, Buku>
     */
    private function seedBuku()
    {
        $kategoris = [
            ['nama_kategori' => 'Fiksi', 'slug' => 'fiksi', 'deskripsi' => 'Novel dan cerita fiksi.'],
            ['nama_kategori' => 'Sains', 'slug' => 'sains', 'deskripsi' => 'Buku ilmu pengetahuan alam.'],
            ['nama_kategori' => 'Sejarah', 'slug' => 'sejarah', 'deskripsi' => 'Buku sejarah dan biografi.'],
            ['nama_kategori' => 'Teknologi', 'slug' => 'teknologi', 'deskripsi' => 'Buku komputer dan teknologi.'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::firstOrCreate(['slug' => $kategori['slug']], $kategori);
        }

        $kategoriIds = Kategori::pluck('id', 'slug');

        $daftarBuku = [
            ['slug' => 'fiksi', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun' => 2005],
            ['slug' => 'fiksi', 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun' => 1980],
            ['slug' => 'fiksi', 'judul' => 'Perahu Kertas', 'penulis' => 'Dee Lestari', 'penerbit' => 'Bentang Pustaka', 'tahun' => 2009],
            ['slug' => 'sains', 'judul' => 'Fisika Dasar', 'penulis' => 'Halliday & Resnick', 'penerbit' => 'Erlangga', 'tahun' => 2014],
            ['slug' => 'sains', 'judul' => 'Kimia Organik', 'penulis' => 'Sukardjo', 'penerbit' => 'UGM Press', 'tahun' => 2012],
            ['slug' => 'sains', 'judul' => 'Biologi Molekuler', 'penulis' => 'Alberts', 'penerbit' => 'Garland Science', 'tahun' => 2015],
            ['slug' => 'sejarah', 'judul' => 'Sejarah Indonesia Modern', 'penulis' => 'M.C. Ricklefs', 'penerbit' => 'Serambi', 'tahun' => 2008],
            ['slug' => 'sejarah', 'judul' => 'Soekarno Biografi', 'penulis' => 'Cindy Adams', 'penerbit' => 'Gunung Agung', 'tahun' => 1966],
            ['slug' => 'teknologi', 'judul' => 'Belajar Pemrograman PHP', 'penulis' => 'Abdul Kadir', 'penerbit' => 'Andi Publisher', 'tahun' => 2019],
            ['slug' => 'teknologi', 'judul' => 'Dasar-Dasar Algoritma', 'penulis' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun' => 2016],
        ];

        foreach ($daftarBuku as $index => $buku) {
            Buku::firstOrCreate(
                ['kode_buku' => 'BK-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'kategori_id' => $kategoriIds[$buku['slug']],
                    'judul' => $buku['judul'],
                    'penulis' => $buku['penulis'],
                    'penerbit' => $buku['penerbit'],
                    'tahun_terbit' => $buku['tahun'],
                    'stok_total' => 5,
                    'stok_tersedia' => 5,
                    'lokasi_rak' => 'Rak '.chr(65 + $index % 5),
                ]
            );
        }

        return Buku::orderBy('id')->get();
    }
}
