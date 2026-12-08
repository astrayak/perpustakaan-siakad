<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pengaturan;
use App\Services\BookScraper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori:id,nama_kategori')->latest();

        if ($request->filled('search')) {
            $cari = $request->string('search');
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('penerbit', 'like', "%{$cari}%")
                    ->orWhere('kode_buku', 'like', "%{$cari}%");
            });
        }
        $bukus = $query->paginate(10);
        $kategoris = Kategori::select('id', 'nama_kategori')->orderBy('nama_kategori')->get();
        $dendaPerHari = Pengaturan::dendaPerHari();

        return view('admin.buku.index', compact('bukus', 'kategoris', 'dendaPerHari'));
    }

    /**
     * Ambil judul, penulis, penerbit, tahun, dan sampul buku dari sebuah tautan.
     */
    public function ambil(Request $request, BookScraper $scraper): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:500'],
        ]);

        try {
            return response()->json($scraper->ambil($validated['url']));
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Atur tarif denda keterlambatan untuk semua buku.
     */
    public function aturDenda(Request $request)
    {
        $data = $request->validate([
            'denda_per_hari' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [
            'denda_per_hari.required' => 'Isi tarif denda per hari terlebih dahulu.',
            'denda_per_hari.integer' => 'Tarif denda harus berupa angka bulat.',
            'denda_per_hari.min' => 'Tarif denda tidak boleh negatif.',
            'denda_per_hari.max' => 'Tarif denda terlalu besar.',
        ]);

        Pengaturan::set('denda_per_hari', $data['denda_per_hari']);

        return back()->with('success', 'Tarif denda diatur menjadi Rp '.number_format($data['denda_per_hari'], 0, ',', '.').' per hari untuk semua buku.');
    }

    /**
     * Form tambah/edit tampil langsung di halaman daftar (tanpa halaman terpisah).
     */
    public function create()
    {
        return redirect()->route('admin.buku.index', ['form' => 'create']);
    }

    public function edit(Buku $buku)
    {
        return redirect()->route('admin.buku.index', ['edit' => $buku->id]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id', 'kode_buku' => 'required|unique:bukus,kode_buku',
            'judul' => 'required', 'penulis' => 'required', 'stok_total' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cover_url' => 'nullable|url|max:500',
            'file_digital' => 'nullable|mimes:pdf|max:10240',
        ]);
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } elseif ($request->filled('cover_url')) {
            $data['cover'] = $this->unduhCover($data['cover_url']);
        }
        unset($data['cover_url']);
        if ($request->hasFile('file_digital')) {
            $data['file_digital'] = $request->file('file_digital')->store('books', 'public');
            $data['is_digital'] = true;
        }
        $data['stok_tersedia'] = $data['stok_total'];
        Buku::create($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku ditambahkan');
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id', 'kode_buku' => 'required|unique:bukus,kode_buku,'.$buku->id,
            'judul' => 'required', 'penulis' => 'required', 'stok_total' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cover_url' => 'nullable|url|max:500',
            'file_digital' => 'nullable|mimes:pdf|max:10240',
        ]);
        if ($request->hasFile('cover')) {
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } elseif ($request->filled('cover_url')) {
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover'] = $this->unduhCover($data['cover_url']);
        }
        unset($data['cover_url']);
        if ($request->hasFile('file_digital')) {
            if ($buku->file_digital && Storage::disk('public')->exists($buku->file_digital)) {
                Storage::disk('public')->delete($buku->file_digital);
            }
            $data['file_digital'] = $request->file('file_digital')->store('books', 'public');
            $data['is_digital'] = true;
        }
        $data['stok_tersedia'] = $data['stok_total'];
        $buku->update($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku diperbarui');
    }

    /**
     * Unduh sampul buku dari sebuah URL dan simpan ke penyimpanan publik.
     */
    private function unduhCover(string $url): ?string
    {
        try {
            $respons = Http::withOptions(['timeout' => 15, 'connect_timeout' => 8])
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; PerpustakaanBot/1.0)'])
                ->get($url);
        } catch (\Throwable $e) {
            return null;
        }

        if (! $respons->successful()) {
            return null;
        }

        $konten = $respons->body();
        $mime = $respons->header('Content-Type', 'image/jpeg');

        if (trim($konten) === '' || ! str_contains($mime, 'image')) {
            return null;
        }

        $ekstensi = match (true) {
            str_contains($mime, 'png') => 'png',
            str_contains($mime, 'webp') => 'webp',
            default => 'jpg',
        };

        return $respons->storeAs('covers', 'cover-'.uniqid().'.'.$ekstensi, 'public');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete(); // Soft delete

        return back()->with('success', 'Buku dihapus');
    }
}
