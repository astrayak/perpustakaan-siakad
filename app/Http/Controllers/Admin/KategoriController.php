<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::latest()->paginate(10);

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required',
            'deskripsi' => 'nullable',
        ]);
        $data['slug'] = $this->slugUnik($data['nama_kategori']);
        Kategori::create($data);

        return back()->with('success', 'Kategori ditambahkan');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => 'required',
            'deskripsi' => 'nullable',
        ]);
        $data['slug'] = $this->slugUnik($data['nama_kategori'], $kategori->getKey());
        $kategori->update($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return back()->with('success', 'Kategori dihapus');
    }

    /**
     * Buat slug unik agar nama kategori yang mirip tidak memicu error database.
     */
    private function slugUnik(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama) ?: 'kategori';
        $slug = $dasar;
        $nomor = 1;

        // Data terhapus (soft delete) tetap memakai indeks unik slug, jadi ikut diperiksa.
        while (Kategori::withTrashed()->where('slug', $slug)->when($abaikanId, fn ($q) => $q->whereKeyNot($abaikanId))->exists()) {
            $slug = $dasar.'-'.$nomor++;
        }

        return $slug;
    }
}
