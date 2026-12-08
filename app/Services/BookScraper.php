<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Mengambil data buku dari sebuah tautan (OpenLibrary, Google Books, atau
 * halaman apa pun yang menyediakan meta og:title / og:image / deskripsi).
 */
class BookScraper
{
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';

    /**
     * @return array{judul: ?string, penulis: ?string, penerbit: ?string, tahun_terbit: ?string, isbn: ?string, deskripsi: ?string, cover_url: ?string}
     */
    public function ambil(string $url): array
    {
        $isbn = $this->isbnDariUrl($url);

        if ($isbn !== null) {
            $data = $this->dariOpenLibrary($isbn);

            if ($data !== null) {
                return $data;
            }
        }

        return $this->dariHalaman($url);
    }

    /**
     * Ambil data buku dari ISBN lewat OpenLibrary.
     *
     * @return array{judul: ?string, penulis: ?string, penerbit: ?string, tahun_terbit: ?string, isbn: ?string, deskripsi: ?string, cover_url: ?string}|null
     */
    private function dariOpenLibrary(string $isbn): ?array
    {
        try {
            $respons = Http::withOptions(['timeout' => 12, 'connect_timeout' => 8])
                ->withHeaders(['User-Agent' => self::USER_AGENT])
                ->get('https://openlibrary.org/isbn/'.$isbn.'.json');
        } catch (Throwable $e) {
            return null;
        }

        if (! $respons->successful()) {
            return null;
        }

        $data = $respons->json();

        if (! is_array($data) || blank($data['title'] ?? null)) {
            return null;
        }

        $penulis = null;

        if (! blank($data['authors'][0]['key'] ?? null)) {
            $penulis = $this->namaPenulis((string) $data['authors'][0]['key']);
        }

        $penerbit = $data['publishers'][0] ?? null;
        $tahun = $this->tahunDariTeks($data['publish_date'] ?? null);

        return [
            'judul' => Str::limit($this->teks($data['title']), 200, ''),
            'penulis' => $penulis ? Str::limit($penulis, 150, '') : null,
            'penerbit' => $penerbit ? Str::limit($this->teks($penerbit), 150, '') : null,
            'tahun_terbit' => $tahun,
            'isbn' => $isbn,
            'deskripsi' => null,
            'cover_url' => 'https://covers.openlibrary.org/b/isbn/'.$isbn.'-L.jpg',
        ];
    }

    private function namaPenulis(string $key): ?string
    {
        try {
            $respons = Http::withOptions(['timeout' => 10, 'connect_timeout' => 6])
                ->withHeaders(['User-Agent' => self::USER_AGENT])
                ->get('https://openlibrary.org'.$key.'.json');

            if ($respons->successful()) {
                $nama = $respons->json('name');

                if (is_string($nama) && $nama !== '') {
                    return $nama;
                }
            }
        } catch (Throwable $e) {
            // Abaikan.
        }

        return null;
    }

    /**
     * Ambil judul, gambar, dan deskripsi dari halaman biasa.
     *
     * @return array{judul: ?string, penulis: ?string, penerbit: ?string, tahun_terbit: ?string, isbn: ?string, deskripsi: ?string, cover_url: ?string}
     */
    private function dariHalaman(string $url): array
    {
        try {
            $respons = Http::withOptions([
                'timeout' => 15,
                'connect_timeout' => 8,
                'allow_redirects' => true,
            ])->withHeaders([
                'User-Agent' => self::USER_AGENT,
                'Accept' => 'text/html,application/xhtml+xml',
                'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
            ])->get($url);
        } catch (Throwable $e) {
            throw new RuntimeException('Gagal menghubungi alamat tersebut. Periksa koneksi internet lalu coba lagi.', 0, $e);
        }

        if (! $respons->successful()) {
            throw new RuntimeException('Halaman tidak bisa dibuka (HTTP '.$respons->status().'). Pastikan URL benar dan dapat diakses publik.');
        }

        $html = $respons->body();

        if (trim($html) === '') {
            throw new RuntimeException('Halaman tersebut tidak mengembalikan data buku.');
        }

        $dom = new DOMDocument;
        $sebelumnya = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($sebelumnya);

        $xp = new DOMXPath($dom);

        $judul = $this->teks(
            $this->meta($xp, 'og:title')
            ?? $this->meta($xp, 'twitter:title')
            ?? $this->nodeTeks($xp, '//title')
            ?? $this->nodeTeks($xp, '//h1')
        );

        $gambar = $this->meta($xp, 'og:image')
            ?? $this->meta($xp, 'og:image:url')
            ?? $this->meta($xp, 'twitter:image');

        $deskripsi = $this->meta($xp, 'og:description')
            ?? $this->meta($xp, 'description');

        if ($judul === null && $deskripsi === null) {
            throw new RuntimeException('Data buku tidak ditemukan di halaman itu. Isi judul dan data buku secara manual.');
        }

        return [
            'judul' => $judul ? Str::limit($judul, 200, '') : null,
            'penulis' => null,
            'penerbit' => null,
            'tahun_terbit' => null,
            'isbn' => null,
            'deskripsi' => $deskripsi ? Str::limit($deskripsi, 1000, '') : null,
            'cover_url' => $gambar ? $this->urlAbsolut($url, $gambar) : null,
        ];
    }

    private function meta(DOMXPath $xp, string $nama): ?string
    {
        $query = sprintf('//meta[@property="%1$s" or @name="%1$s" or @itemprop="%1$s"]/@content', $nama);
        $node = $xp->query($query)?->item(0);

        return $node ? $this->teks($node->nodeValue) : null;
    }

    private function nodeTeks(DOMXPath $xp, string $query): ?string
    {
        return $this->teks($xp->query($query)?->item(0)?->textContent);
    }

    private function isbnDariUrl(string $url): ?string
    {
        if (preg_match('/\b(?:97[89])?\d{9}[\dXx]\b/', $url, $m) === 1) {
            return strtoupper($m[0]);
        }

        return null;
    }

    private function tahunDariTeks(?string $teks): ?string
    {
        if (is_string($teks) && preg_match('/\b(1[5-9]\d{2}|20\d{2})\b/', $teks, $m) === 1) {
            return $m[1];
        }

        return null;
    }

    private function teks(?string $teks): ?string
    {
        if ($teks === null) {
            return null;
        }

        $teks = html_entity_decode($teks, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $teks = preg_replace('/\s+/u', ' ', $teks) ?? $teks;
        $teks = trim($teks);

        return $teks === '' ? null : $teks;
    }

    private function urlAbsolut(string $dasar, string $url): string
    {
        $url = trim(html_entity_decode($url));

        if ($url === '' || Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }

        $bagian = parse_url($dasar);
        $skema = $bagian['scheme'] ?? 'https';
        $host = $bagian['host'] ?? '';
        $asal = $skema.'://'.$host;

        if (Str::startsWith($url, '//')) {
            return $skema.':'.$url;
        }

        if (Str::startsWith($url, '/')) {
            return $asal.$url;
        }

        $folder = rtrim(dirname($bagian['path'] ?? '/'), '/');

        return $asal.$folder.'/'.$url;
    }
}
