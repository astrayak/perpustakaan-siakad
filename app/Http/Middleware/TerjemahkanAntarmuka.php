<?php

namespace App\Http\Middleware;

use App\Support\Terjemahan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TerjemahkanAntarmuka
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (app()->getLocale() !== 'en' || ! $response instanceof Response) {
            return $response;
        }

        $tipe = (string) $response->headers->get('Content-Type');

        if ($tipe !== '' && ! str_contains($tipe, 'text/html')) {
            return $response;
        }

        $html = $response->getContent();

        if (! is_string($html) || $html === '') {
            return $response;
        }

        $response->setContent($this->terjemahkan($html));
        $response->headers->remove('Content-Length');

        return $response;
    }

    private function terjemahkan(string $html): string
    {
        if (trans('halaman') === []) {
            return $html;
        }

        $html = $this->terjemahkanAtribut($html);

        $bagian = preg_split(
            '/(<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>|<textarea\b[^>]*>.*?<\/textarea>)/is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        foreach ($bagian as $index => $potongan) {
            if ($index % 2 === 1) {
                continue;
            }

            $bagian[$index] = preg_replace_callback('/>([^<>]+)</u', function (array $cocok): string {
                return '>'.$this->terjemahkanTeks($cocok[1]).'<';
            }, $potongan);
        }

        return implode('', $bagian);
    }

    private function terjemahkanTeks(string $teks): string
    {
        if (trim($teks) === '') {
            return $teks;
        }

        preg_match('/^(\s*)(.*?)(\s*)$/su', $teks, $cocok);
        $inti = preg_replace('/\s+/u', ' ', $cocok[2]);
        $terjemah = Terjemahan::teks($inti);

        if ($terjemah === null) {
            return $teks;
        }

        return $cocok[1].htmlspecialchars($terjemah, ENT_NOQUOTES | ENT_HTML5, 'UTF-8').$cocok[3];
    }

    private function terjemahkanAtribut(string $html): string
    {
        return preg_replace_callback(
            '/\b(placeholder|title|aria-label)="([^"]*)"/u',
            function (array $cocok): string {
                $terjemah = Terjemahan::teks($cocok[2]);

                if ($terjemah === null) {
                    return $cocok[0];
                }

                return $cocok[1].'="'.htmlspecialchars($terjemah, ENT_QUOTES | ENT_HTML5, 'UTF-8').'"';
            },
            $html
        );
    }
}
