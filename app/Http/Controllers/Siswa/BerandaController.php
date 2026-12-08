<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengumuman;

class BerandaController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $beritas = Berita::published()
            ->with('author:id,name')
            ->latest('published_at')
            ->latest()
            ->take(4)
            ->get();

        $pengumumans = Pengumuman::published()
            ->whereIn('target', ['siswa', 'semua'])
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $pinjamanAktif = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['menunggu_diambil', 'dipinjam', 'terlambat'])
            ->count();

        $totalRiwayat = Peminjaman::where('user_id', $user->id)->count();
        $totalBuku = Buku::count();

        $pinjamanBerjalan = Peminjaman::with('buku')
            ->where('user_id', $user->id)
            ->whereIn('status', ['menunggu_diambil', 'dipinjam', 'terlambat'])
            ->latest()
            ->first();

        // Tunggakan mencakup denda yang belum dibayar dan denda berjalan dari
        // pinjaman yang belum dikembalikan.
        $totalDenda = (int) Peminjaman::select('id', 'user_id', 'status', 'denda', 'denda_dibayar', 'tanggal_jatuh_tempo')
            ->where('user_id', $user->id)
            ->where(function ($query) {
                $query->where('status', '!=', 'dikembalikan')
                    ->orWhere('denda_dibayar', false);
            })
            ->get()
            ->sum(function ($peminjaman) {
                if ($peminjaman->status === 'dikembalikan') {
                    return $peminjaman->denda_dibayar ? 0 : (int) $peminjaman->denda;
                }

                return $peminjaman->dendaBerjalan();
            });

        $bukuTerbaru = Buku::with('kategori:id,nama_kategori')
            ->latest()
            ->take(4)
            ->get(['id', 'judul', 'penulis', 'cover', 'kategori_id', 'created_at']);
        $totalKategori = Kategori::count();

        return view('siswa.beranda', compact(
            'beritas', 'pengumumans', 'pinjamanAktif', 'totalRiwayat', 'totalBuku',
            'pinjamanBerjalan', 'totalDenda', 'bukuTerbaru', 'totalKategori'
        ));
    }

    public function showBerita(Berita $berita)
    {
        abort_unless($berita->is_published, 404);

        $berita->load('author');
        $lainnya = Berita::published()
            ->whereKeyNot($berita->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('siswa.berita.show', compact('berita', 'lainnya'));
    }
}
