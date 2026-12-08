<?php

namespace App\Services;

use App\Models\AppUpdate;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Throwable;
use ZipArchive;

/**
 * Memasang paket update (.zip) yang diunggah lewat menu Manajemen Update.
 *
 * Paket harus berisi root aplikasi Laravel (file artisan + folder app/).
 * Berkas .env, storage/, vendor/, node_modules/ dan .git tidak pernah
 * ditimpa. Sebelum menyalin, folder aplikasi dicadangkan ke ZIP.
 */
class UpdateService
{
    /**
     * Folder/berkas yang tidak boleh ditimpa oleh paket.
     *
     * @var array<int, string>
     */
    private const DILEWATI = ['storage', 'vendor', 'node_modules', '.git'];

    /**
     * @return array{ok: bool, pesan: string, backup: string|null}
     */
    public function pasang(AppUpdate $update): array
    {
        $berkas = filled($update->package_path)
            ? Storage::disk('local')->path($update->package_path)
            : null;

        $backup = null;
        $sementara = null;

        if ($berkas !== null && ! is_file($berkas)) {
            return [
                'ok' => false,
                'pesan' => 'Berkas paket update tidak ditemukan. Silakan unggah ulang paketnya.',
                'backup' => null,
            ];
        }

        if ($berkas === null && ! filled($update->github_url)) {
            return [
                'ok' => false,
                'pesan' => 'Belum ada sumber pembaruan. Unggah paket ZIP atau isi tautan GitHub terlebih dahulu.',
                'backup' => null,
            ];
        }

        try {
            if ($berkas === null) {
                if (! class_exists(ZipArchive::class)) {
                    throw new RuntimeException('Ekstensi ZIP pada PHP tidak tersedia.');
                }

                $sementara = $this->unduhDariGithub($update->github_url);
                $berkas = $sementara;
            }

            $backup = $this->cadangkan($update->version);
            $this->terapkanPaket($berkas);

            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('optimize:clear');
        } catch (Throwable $exception) {
            Log::error('Pemasangan update gagal.', [
                'update_id' => $update->id,
                'version' => $update->version,
                'error' => $exception->getMessage(),
            ]);

            return [
                'ok' => false,
                'pesan' => 'Gagal memasang update: '.$exception->getMessage(),
                'backup' => $backup,
            ];
        } finally {
            if ($sementara !== null && is_file($sementara)) {
                @unlink($sementara);
            }
        }

        $update->update([
            'is_applied' => true,
            'applied_at' => now(),
            'applied_by' => auth()->id(),
        ]);

        return [
            'ok' => true,
            'pesan' => 'Sistem berhasil diperbarui ke versi '.$update->version.'.',
            'backup' => $backup,
        ];
    }

    /**
     * Unduh paket aplikasi dari sebuah tautan repositori GitHub dan simpan
     * sementara ke berkas ZIP lokal. Mengembalikan path berkas sementara.
     */
    private function unduhDariGithub(string $url): string
    {
        $zipUrl = $this->zipDariGithub($url);

        $respons = Http::withOptions([
            'timeout' => 120,
            'connect_timeout' => 15,
            'allow_redirects' => true,
        ])->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (compatible; PerpustakaanUpdater/1.0)',
            'Accept' => 'application/zip, application/octet-stream, */*',
        ])->get($zipUrl);

        if (! $respons->successful()) {
            throw new RuntimeException('Gagal mengunduh paket dari GitHub (HTTP '.$respons->status().'). Pastikan tautan benar dan repositori bersifat publik.');
        }

        $isi = $respons->body();

        if (trim($isi) === '') {
            throw new RuntimeException('Paket dari GitHub kosong.');
        }

        $tujuan = Storage::disk('local')->path('updates/github-'.Str::random(10).'.zip');
        File::ensureDirectoryExists(dirname($tujuan));

        if (File::put($tujuan, $isi) === false) {
            throw new RuntimeException('Gagal menyimpan paket sementara dari GitHub.');
        }

        return $tujuan;
    }

    /**
     * Ubah tautan repositori GitHub menjadi tautan unduhan ZIP-nya.
     */
    private function zipDariGithub(string $url): string
    {
        $url = rtrim(trim($url), '/');

        // Tautan arsip/zip GitHub dipakai apa adanya.
        if (preg_match('#^https://github\.com/[^/]+/[^/]+/archive/.*\.zip$#i', $url) === 1) {
            return $url;
        }

        if (preg_match('#^https://github\.com/([^/]+)/([^/]+?)(?:\.git)?$#i', $url, $m) === 1) {
            $owner = $m[1];
            $repo = preg_replace('/\.git$/', '', $m[2]);
            $branch = $this->branchRepo($owner, $repo);

            return 'https://github.com/'.$owner.'/'.$repo.'/archive/refs/heads/'.$branch.'.zip';
        }

        if (preg_match('#^https://github\.com/([^/]+)/([^/]+)/tree/([^/]+)#i', $url, $m) === 1) {
            return 'https://github.com/'.$m[1].'/'.$m[2].'/archive/refs/heads/'.$m[3].'.zip';
        }

        throw new RuntimeException('Tautan GitHub tidak dikenali. Gunakan tautan repositori, misalnya https://github.com/pemilik/proyek.');
    }

    /**
     * Ambil nama branch default sebuah repositori lewat API GitHub.
     */
    private function branchRepo(string $owner, string $repo): string
    {
        try {
            $respons = Http::withOptions(['timeout' => 10, 'connect_timeout' => 6])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; PerpustakaanUpdater/1.0)',
                    'Accept' => 'application/vnd.github+json',
                ])->get('https://api.github.com/repos/'.$owner.'/'.$repo);

            if ($respons->successful()) {
                $branch = $respons->json('default_branch');

                if (is_string($branch) && $branch !== '') {
                    return $branch;
                }
            }
        } catch (Throwable $e) {
            // Abaikan, gunakan branch utama sebagai cadangan.
        }

        return 'main';
    }

    private function terapkanPaket(string $berkas): void
    {
        $kerja = Storage::disk('local')->path('updates/kerja-'.Str::random(10));
        File::ensureDirectoryExists($kerja);

        $zip = new ZipArchive;

        if ($zip->open($berkas) !== true) {
            throw new RuntimeException('Berkas ZIP tidak bisa dibuka.');
        }

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $nama = (string) $zip->getNameIndex($i);

                if (str_contains($nama, '..') || str_starts_with($nama, '/') || preg_match('#^[A-Za-z]:#', $nama) === 1) {
                    throw new RuntimeException('Paket berisi path yang tidak aman: '.$nama);
                }
            }

            if (! $zip->extractTo($kerja)) {
                throw new RuntimeException('Isi ZIP gagal diekstrak.');
            }
        } finally {
            $zip->close();
        }

        try {
            $this->salinKeAplikasi($this->akarAplikasi($kerja));
        } finally {
            File::deleteDirectory($kerja);
        }
    }

    private function akarAplikasi(string $kerja): string
    {
        if (is_file($kerja.'/artisan') && is_dir($kerja.'/app')) {
            return $kerja;
        }

        $isi = array_values(array_diff(scandir($kerja) ?: [], ['.', '..']));

        if (count($isi) === 1) {
            $kandidat = $kerja.'/'.$isi[0];

            if (is_dir($kandidat) && is_file($kandidat.'/artisan') && is_dir($kandidat.'/app')) {
                return $kandidat;
            }
        }

        throw new RuntimeException('Paket tidak dikenali. ZIP harus berisi root aplikasi Laravel (file artisan dan folder app/).');
    }

    private function salinKeAplikasi(string $akar): void
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($akar, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        $jumlah = 0;

        foreach ($iterator as $berkas) {
            if (! $berkas->isFile()) {
                continue;
            }

            $relatif = str_replace('\\', '/', substr($berkas->getPathname(), strlen($akar) + 1));

            if ($this->dilewati($relatif)) {
                continue;
            }

            $tujuan = base_path($relatif);
            File::ensureDirectoryExists(dirname($tujuan));

            if (! File::copy($berkas->getPathname(), $tujuan)) {
                throw new RuntimeException('Gagal menyalin berkas: '.$relatif);
            }

            $jumlah++;
        }

        if ($jumlah === 0) {
            throw new RuntimeException('Tidak ada berkas aplikasi yang bisa dipasang dari paket.');
        }
    }

    private function dilewati(string $relatif): bool
    {
        $segmen = explode('/', $relatif);
        $pertama = $segmen[0];

        if (in_array($pertama, self::DILEWATI, true)) {
            return true;
        }

        if ($pertama === '.env' || ($pertama !== '.env.example' && str_starts_with($pertama, '.env.'))) {
            return true;
        }

        if (str_starts_with($relatif, 'bootstrap/cache/')) {
            return true;
        }

        return $relatif === 'public/storage' || str_starts_with($relatif, 'public/storage/')
            || $relatif === 'database/database.sqlite';
    }

    private function cadangkan(string $versi): ?string
    {
        $nama = 'updates/backup-v'.$versi.'-'.now()->format('Ymd-His').'.zip';
        $tujuan = Storage::disk('local')->path($nama);
        File::ensureDirectoryExists(dirname($tujuan));

        $zip = new ZipArchive;

        if ($zip->open($tujuan, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return null;
        }

        foreach (['app', 'config', 'database', 'public', 'resources', 'routes'] as $folder) {
            $akar = base_path($folder);

            if (! is_dir($akar)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($akar, RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($iterator as $berkas) {
                if (! $berkas->isFile()) {
                    continue;
                }

                $relatif = str_replace('\\', '/', substr($berkas->getPathname(), strlen(base_path()) + 1));

                if ($relatif === 'database/database.sqlite') {
                    continue;
                }

                $zip->addFile($berkas->getPathname(), $relatif);
            }
        }

        $zip->close();

        return $nama;
    }
}
