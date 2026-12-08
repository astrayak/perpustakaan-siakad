<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\LoginLog;
use App\Models\PasswordRequest;
use App\Models\Peminjaman;
use App\Models\Pengumuman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Statistik
        $totalBuku = Buku::count();
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalStaff = User::whereIn('role', ['super_admin', 'staff'])->count();
        $totalPengumuman = Pengumuman::published()->count();
        $menungguDiambil = Peminjaman::where('status', 'menunggu_diambil')->count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

        // 2. Data Grafik
        $topBuku = Peminjaman::select('buku_id', DB::raw('count(*) as total'))->with('buku')
            ->groupBy('buku_id')->orderByDesc('total')->limit(5)->get();

        $tahunSekarang = Carbon::now()->year;
        $tahunAwal = $tahunSekarang - 4;
        $peminjamanTahunan = Peminjaman::select(DB::raw('YEAR(created_at) as tahun'), DB::raw('count(*) as total'))
            ->whereYear('created_at', '>=', $tahunAwal)->groupBy('tahun')->orderBy('tahun')->get();

        $labelsTahun = [];
        $dataTahun = [];
        for ($i = $tahunAwal; $i <= $tahunSekarang; $i++) {
            $labelsTahun[] = (string) $i;
            $match = $peminjamanTahunan->firstWhere('tahun', $i);
            $dataTahun[] = $match ? $match->total : 0;
        }

        // 3. Data Request Password
        $passwordRequests = PasswordRequest::where('status', 'pending')->latest()->take(5)->get();

        // 4. Grafik login 7 hari terakhir
        $loginCounts = LoginLog::where('login_at', '>=', Carbon::today()->subDays(6))
            ->select(DB::raw('DATE(login_at) as tanggal'), DB::raw('count(*) as total'))
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $loginLabels = [];
        $loginData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $loginLabels[] = $tanggal->format('d M');
            $loginData[] = (int) ($loginCounts[$tanggal->toDateString()] ?? 0);
        }

        $loginHariIni = LoginLog::whereDate('login_at', Carbon::today())->count();

        // 5. Log login terbaru untuk kartu Log History di dashboard.
        // Staff hanya melihat aktivitas Staff dan Siswa.
        $recentLogins = LoginLog::with('user')->latest('login_at')
            ->when(! auth()->user()->isSuperAdmin(), function ($query) {
                $query->whereIn('role', [User::ROLE_STAFF, User::ROLE_SISWA]);
            })
            ->take(10)
            ->get();

        // 6. Pengumuman yang ditujukan untuk staff (kartu di dashboard staff)
        $pengumumanStaff = auth()->user()->isStaff()
            ? Pengumuman::published()->untuk('staff')->latest('published_at')->take(4)->get()
            : collect();

        // 7. Kirim semua data ke view
        return view('admin.dashboard', compact(
            'totalBuku', 'totalSiswa', 'totalStaff', 'totalPengumuman',
            'menungguDiambil', 'sedangDipinjam', 'totalDikembalikan',
            'topBuku', 'labelsTahun', 'dataTahun', 'passwordRequests',
            'loginLabels', 'loginData', 'loginHariIni', 'recentLogins',
            'pengumumanStaff'
        ));
    }
}
