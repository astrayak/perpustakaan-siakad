<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class BeritaScraper
{
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';

    /**
     * Ambil judul, gambar, ringkasan dan isi berita dari sebuah URL.
     *
     * @return array{judul: ?string, gambar_url: ?string, ringkasan: ?string, isi: ?string}
     */
    public function ambil(string $url): array
    {
        try {
            $response = Http::withOptions([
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

        if (! $response->successful()) {
            throw new RuntimeException('Halaman tidak bisa dibuka (HTTP '.$response->status().'). Pastikan URL berita benar dan bisa diakses publik.');
        }

        $html = $response->body();

        if (trim($html) === '') {
            throw new RuntimeException('Halaman tersebut tidak mengembalikan isi berita.');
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
            ?? $this->meta($xp, 'twitter:image')
            ?? $this->meta($xp, 'twitter:image:src');

        $ringkasan = $this->meta($xp, 'og:description')
            ?? $this->meta($xp, 'description')
            ?? $this->meta($xp, 'twitter:description');

        $isi = $this->isiArtikel($xp);

        if ($judul === null && $isi === null) {
            throw new RuntimeException('Isi berita tidak ditemukan di halaman itu. Isi judul dan isi berita secara manual.');
        }

        return [
            'judul' => $judul ? Str::limit($judul, 200, '') : null,
            'gambar_url' => $gambar ? $this->urlAbsolut($url, $gambar) : null,
            'ringkasan' => $ringkasan ? Str::limit($ringkasan, 500, '') : null,
            'isi' => $isi,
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

    private function isiArtikel(DOMXPath $xp): ?string
    {
        foreach (['script', 'style', 'noscript', 'nav', 'header', 'footer', 'aside', 'form', 'iframe', 'svg'] as $tag) {
            foreach (iterator_to_array($xp->query('//'.$tag) ?: []) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }

        $paragraf = $this->kumpulkanParagraf($xp, '//article//p');

        if (mb_strlen(implode("\n\n", $paragraf)) < 300) {
            foreach ($this->kumpulkanParagraf($xp, '//p') as $teks) {
                if (! in_array($teks, $paragraf, true)) {
                    $paragraf[] = $teks;
                }
            }
        }

        if ($paragraf === []) {
            $artikel = $xp->query('//article')->item(0);
            $teks = $this->teks($artikel?->textContent);

            if ($teks !== null && mb_strlen($teks) >= 80) {
                return Str::limit($teks, 12000, '');
            }

            return null;
        }

        return Str::limit(implode("\n\n", $paragraf), 12000, '');
    }

    /**
     * @return list<string>
     */
    private function kumpulkanParagraf(DOMXPath $xp, string $query): array
    {
        $hasil = [];

        foreach ($xp->query($query) ?: [] as $node) {
            $teks = $this->teks($node->textContent);

            if ($teks === null || mb_strlen($teks) < 50 || in_array($teks, $hasil, true)) {
                continue;
            }

            $hasil[] = $teks;
        }

        return $hasil;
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
