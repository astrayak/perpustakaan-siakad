<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Services\BeritaScraper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('author')->latest('published_at')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->search.'%')
                    ->orWhere('ringkasan', 'like', '%'.$request->search.'%');
            });
        }

        $beritas = $query->paginate(10)->withQueryString();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return redirect()->route('admin.berita.index', ['form' => 'create']);
    }

    /**
     * Ambil judul, gambar, ringkasan dan isi berita dari sebuah tautan.
     */
    public function ambil(Request $request, BeritaScraper $scraper): JsonResponse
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

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $data['published_at'] = $data['is_published'] ? now() : null;

        if ($data['jenis'] === 'internal' && $request->hasFile('gambar')) {
            $data['gambar_path'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return redirect()->route('admin.berita.index', ['edit' => $berita->id]);
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $this->validated($request);

        if ($data['is_published'] && ! $berita->published_at) {
            $data['published_at'] = now();
        }

        if ($data['jenis'] === 'link') {
            // Berita tautan memakai gambar hasil ambil dari URL.
            $this->hapusGambar($berita);
            $data['gambar_path'] = null;
        } elseif ($request->hasFile('gambar')) {
            $this->hapusGambar($berita);
            $data['gambar_path'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $this->hapusGambar($berita);
        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['nullable', 'string', 'max:200', 'required_unless:jenis,link'],
            'jenis' => ['required', 'in:internal,link'],
            'url' => ['nullable', 'url', 'max:500', 'required_if:jenis,link'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['nullable', 'string', 'required_if:jenis,internal'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_url' => ['nullable', 'url', 'max:500'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        unset($data['gambar']);

        $data['is_published'] = $request->boolean('is_published');

        if ($data['jenis'] === 'link') {
            $data['judul'] = filled($data['judul'] ?? null)
                ? $data['judul']
                : $this->judulDariUrl($data['url']);
        } else {
            $data['url'] = null;
            $data['gambar_url'] = null;
        }

        return $data;
    }

    private function hapusGambar(Berita $berita): void
    {
        if ($berita->gambar_path) {
            Storage::disk('public')->delete($berita->gambar_path);
        }
    }

    /**
     * Ambil judul halaman dari tautan berita (best effort).
     */
    private function judulDariUrl(string $url): string
    {
        try {
            $response = Http::withOptions(['timeout' => 6])
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; PerpustakaanBot/1.0)'])
                ->get($url);

            if ($response->successful()) {
                $html = $response->body();

                if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $match)) {
                    return Str::limit(html_entity_decode($match[1]), 200, '');
                }

                if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $match)) {
                    return Str::limit(trim(html_entity_decode(strip_tags($match[1]))), 200, '');
                }
            }
        } catch (\Throwable $e) {
            // Abaikan kegagalan jaringan, gunakan nama domain sebagai judul.
        }

        return parse_url($url, PHP_URL_HOST) ?: 'Berita dari tautan';
    }
}
