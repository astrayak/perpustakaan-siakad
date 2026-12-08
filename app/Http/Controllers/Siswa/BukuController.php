<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::select('id', 'nama_kategori')->orderBy('nama_kategori')->get();
        $query = Buku::with('kategori:id,nama_kategori')->where('stok_tersedia', '>', 0);

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('search')) {
            $cari = $request->search;
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('penerbit', 'like', "%{$cari}%");
            });
        }

        if ($request->boolean('digital')) {
            $query->where('is_digital', true);
        }

        $bukus = $query->latest()->paginate(12)->withQueryString();

        return view('siswa.buku.index', compact('bukus', 'kategoris'));
    }

    public function show(Buku $buku)
    {
        return view('siswa.buku.show', compact('buku'));
    }
}
