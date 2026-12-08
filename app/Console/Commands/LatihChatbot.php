<?php

namespace App\Console\Commands;

use App\Services\ChatbotService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class LatihChatbot extends Command
{
    protected $signature = 'chatbot:train {--cek-ai : Uji koneksi ke model AI setelah pelatihan}';

    protected $description = 'Melatih chatbot: memvalidasi basis pengetahuan dan membangun indeks pencarian';

    public function handle(ChatbotService $chatbot): int
    {
        $sumber = database_path('data/chatbot-pengetahuan.json');

        if (! File::isFile($sumber)) {
            $this->error('Basis pengetahuan tidak ditemukan: '.$sumber);

            return self::FAILURE;
        }

        $mentah = json_decode((string) File::get($sumber), true);
        $daftar = is_array($mentah) ? ($mentah['entri'] ?? null) : null;

        if (! is_array($daftar) || $daftar === []) {
            $this->error('Format tidak valid: berkas harus berisi array "entri" yang tidak kosong.');

            return self::FAILURE;
        }

        $masalah = $this->validasi($daftar);

        if ($masalah !== []) {
            $this->error('Basis pengetahuan belum siap dilatih:');
            foreach ($masalah as $pesan) {
                $this->line(' - '.$pesan);
            }

            return self::FAILURE;
        }

        $entri = $chatbot->kompilasi($daftar);

        $berkas = storage_path('app/chatbot/pengetahuan-terlatih.json');
        File::ensureDirectoryExists(dirname($berkas));
        File::put($berkas, json_encode([
            'sumber_hash' => hash_file('sha256', $sumber),
            'dibuat_pada' => now()->toIso8601String(),
            'jumlah' => count($entri),
            'entri' => $entri,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->table(
            ['Topik', 'Kata kunci', 'Token'],
            array_map(
                fn (array $item): array => [$item['topik'], count($item['kata_kunci']), count($item['token'])],
                $entri
            )
        );

        $this->newLine();
        $this->info('Pelatihan selesai: '.count($entri).' topik terindeks.');
        $this->line('Indeks tersimpan di: '.$berkas);

        if ($chatbot->aiAktif()) {
            $this->line('Otak AI: aktif (model '.$chatbot->namaModel().').');
        } else {
            $this->warn('Otak AI: belum aktif. Isi CHATBOT_AI_KEY di .env agar chatbot bisa berpikir dengan model bahasa.');
        }

        if ($this->option('cek-ai')) {
            $this->newLine();
            $hasil = $chatbot->ujiKoneksi();

            if ($hasil['ok']) {
                $this->info('Cek AI: '.$hasil['pesan']);

                return self::SUCCESS;
            }

            $this->error('Cek AI gagal: '.$hasil['pesan']);

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * @param  array<int, mixed>  $daftar
     * @return array<int, string>
     */
    private function validasi(array $daftar): array
    {
        $masalah = [];

        foreach ($daftar as $indeks => $entri) {
            $nomor = $indeks + 1;

            if (! is_array($entri)) {
                $masalah[] = "Entri #{$nomor}: bukan objek.";

                continue;
            }

            if (trim((string) ($entri['topik'] ?? '')) === '') {
                $masalah[] = "Entri #{$nomor}: topik kosong.";
            }

            $kunci = $entri['kata_kunci'] ?? null;

            if (! is_array($kunci) || $kunci === []) {
                $masalah[] = "Entri #{$nomor}: kata_kunci harus berupa array dan tidak kosong.";
            } else {
                foreach ($kunci as $satu) {
                    if (! is_string($satu) || trim($satu) === '') {
                        $masalah[] = "Entri #{$nomor}: ada kata kunci kosong.";
                        break;
                    }
                }
            }

            if (mb_strlen(trim((string) ($entri['jawaban'] ?? ''))) < 20) {
                $masalah[] = "Entri #{$nomor}: jawaban terlalu pendek (minimal 20 karakter).";
            }
        }

        return $masalah;
    }
}
