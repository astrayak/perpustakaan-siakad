<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('siswa.beranda');
});

Route::middleware('auth')->group(function () {
    // URL panel mengikuti peran: /superadmin untuk Super Admin, /staff untuk Staff.
    Route::middleware('admin')->prefix('{panel}')->where(['panel' => 'superadmin|staff'])->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Atur tarif denda untuk semua buku (harus di atas resource agar tidak
        // tertangkap sebagai /buku/{buku}).
        Route::patch('/buku/denda', [Admin\BukuController::class, 'aturDenda'])->name('buku.denda');

        // Ambil data buku dari tautan (mirip mekanisme berita).
        Route::post('/buku/ambil', [Admin\BukuController::class, 'ambil'])->name('buku.ambil');

        // Data perpustakaan: dapat dikelola Super Admin dan Staff Perpustakaan.
        Route::resource('buku', Admin\BukuController::class);
        Route::resource('kategori', Admin\KategoriController::class)->except(['create', 'edit', 'show']);
        Route::get('/peminjaman', [Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::patch('/peminjaman/{peminjaman}/bayar', [Admin\PeminjamanController::class, 'bayarDenda'])->name('peminjaman.bayar');
        Route::get('/scan', [Admin\ScanController::class, 'index'])->name('scan.index');
        Route::post('/scan/proses', [Admin\ScanController::class, 'proses'])->name('scan.proses');

        Route::get('/siswa', [Admin\SiswaController::class, 'index'])->name('siswa.index');
        Route::post('/siswa', [Admin\SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{siswa}', [Admin\SiswaController::class, 'show'])->name('siswa.show');
        Route::get('/siswa/{siswa}/edit', [Admin\SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{siswa}', [Admin\SiswaController::class, 'update'])->name('siswa.update');
        Route::patch('/siswa/{siswa}/reset-password', [Admin\SiswaController::class, 'resetPassword'])->name('siswa.reset'); // RESET PASS

        // Permintaan lupa password: disetujui/ditolak oleh Staff maupun Super Admin.
        Route::patch('/password-request/{id}/setujui', [Admin\SiswaController::class, 'setujuiRequest'])->name('password.request.approve');
        Route::patch('/password-request/{id}/tolak', [Admin\SiswaController::class, 'tolakRequest'])->name('password.request.reject');

        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [Admin\LaporanController::class, 'cetak'])->name('laporan.cetak');

        // Berita: dikelola Super Admin dan Staff, bisa tulis sendiri atau dari tautan.
        Route::post('/berita/ambil', [Admin\BeritaController::class, 'ambil'])->name('berita.ambil');
        // Parameter route disamakan dengan nama variabel controller ({berita}).
        Route::resource('berita', Admin\BeritaController::class)->except(['show'])->parameters(['berita' => 'berita']);

        // Pengumuman: Super Admin mengelola, Staff dapat melihat yang ditujukan untuk staff.
        Route::get('/pengumuman', [Admin\PengumumanController::class, 'index'])->name('pengumuman.index');

        // Bantuan: Staff kirim pesan ke Super Admin, keduanya menangani tiket siswa.
        Route::get('/bantuan', [Admin\BantuanController::class, 'index'])->name('bantuan.index');
        Route::post('/bantuan', [Admin\BantuanController::class, 'store'])
            ->middleware('throttle:20,1')
            ->name('bantuan.store');
        Route::get('/bantuan/{conversation}', [Admin\BantuanController::class, 'show'])->name('bantuan.show');
        Route::post('/bantuan/{conversation}/balas', [Admin\BantuanController::class, 'balas'])
            ->middleware('throttle:40,1')
            ->name('bantuan.balas');
        Route::patch('/bantuan/{conversation}/rute', [Admin\BantuanController::class, 'rute'])
            ->middleware('super_admin')
            ->name('bantuan.rute');
        Route::patch('/bantuan/{conversation}/selesai', [Admin\BantuanController::class, 'selesai'])->name('bantuan.selesai');
        Route::patch('/bantuan/{conversation}/baca', [Admin\BantuanController::class, 'tandaiBaca'])->name('bantuan.baca');
        Route::delete('/bantuan/{conversation}', [Admin\BantuanController::class, 'destroy'])->name('bantuan.destroy');

        // Perbarui sistem: dipakai Staff Perpustakaan (dan Super Admin).
        Route::get('/update', [Admin\UpdateController::class, 'index'])->name('update.index');
        Route::post('/update/{update}/install', [Admin\UpdateController::class, 'install'])->name('update.install');

        // Log History login: Super Admin melihat semua, Staff hanya Staff & Siswa.
        Route::get('/log', [Admin\LogController::class, 'index'])->name('log.index');

        // Menu khusus Super Admin.
        Route::middleware('super_admin')->group(function () {
            Route::resource('pengumuman', Admin\PengumumanController::class)->except(['show', 'index']);
            Route::get('/pengguna/{pengguna}/aktivitas', [Admin\PenggunaController::class, 'aktivitas'])->name('pengguna.aktivitas');
            Route::resource('pengguna', Admin\PenggunaController::class)->except(['show', 'destroy']);
            Route::patch('/pengguna/{pengguna}/toggle-active', [Admin\PenggunaController::class, 'toggleActive'])->name('pengguna.toggle');
            Route::patch('/pengguna/{pengguna}/reset-password', [Admin\PenggunaController::class, 'resetPassword'])->name('pengguna.reset');

            // Riwayat aktivitas semua pengguna (khusus Super Admin).
            Route::get('/aktivitas', [Admin\AktivitasController::class, 'index'])->name('aktivitas.index');

            // Tambah / kelola data update yang nanti dipasang lewat menu Perbarui Sistem.
            Route::resource('updates', Admin\AppUpdateController::class)->except(['show']);
        });
    });

    Route::middleware(['siswa', 'cek_status'])->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [Siswa\BerandaController::class, 'index'])->name('beranda');
        Route::get('/berita/{berita}', [Siswa\BerandaController::class, 'showBerita'])->name('berita.show');

        Route::get('/buku', [Siswa\BukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/{buku}', [Siswa\BukuController::class, 'show'])->name('buku.show');
        Route::get('/pengumuman', [Siswa\PengumumanController::class, 'index'])->name('pengumuman.index');

        Route::get('/bantuan', [Siswa\BantuanController::class, 'index'])->name('bantuan.index');
        Route::post('/bantuan', [Siswa\BantuanController::class, 'store'])
            ->middleware('throttle:20,1')
            ->name('bantuan.store');
        Route::post('/bantuan/{conversation}/pesan', [Siswa\BantuanController::class, 'pesan'])
            ->middleware('throttle:30,1')
            ->name('bantuan.pesan');

        Route::get('/peminjaman', [Siswa\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('/peminjaman/pinjam', [Siswa\PeminjamanController::class, 'pinjam'])->name('peminjaman.pinjam');
        Route::patch('/peminjaman/{peminjaman}/batalkan', [Siswa\PeminjamanController::class, 'batalkan'])->name('peminjaman.batalkan');
        Route::get('/peminjaman/{peminjaman}/qr', [Siswa\PeminjamanController::class, 'showQr'])->name('peminjaman.qr');
        Route::get('/peminjaman/{peminjaman}/qr-kembali', [Siswa\PeminjamanController::class, 'showQrKembali'])->name('peminjaman.qr_kembali');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('siswa.beranda');
})->middleware('auth')->name('dashboard');

// Ganti bahasa antarmuka (ID / EN).
Route::get('/bahasa/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['id', 'en'], true), 404);

    session(['locale' => $locale]);

    return redirect()->back(302, [], route('login'));
})->name('bahasa.ganti');

// Route Request Lupa Password
Route::post('/request-password', [AuthenticatedSessionController::class, 'requestPassword'])
    ->middleware('throttle:5,1')
    ->name('password.request.submit');

// Cek status permintaan (dipakai popup di halaman login, tanpa kode).
Route::post('/request-password/status', [AuthenticatedSessionController::class, 'statusPassword'])
    ->middleware('throttle:10,1')
    ->name('password.request.status');

require __DIR__.'/auth.php';
