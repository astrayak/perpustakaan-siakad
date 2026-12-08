<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Models\ScanLog;
use App\Models\User;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    /**
     * Riwayat aktivitas semua pengguna: sesi login dan pelayanan peminjaman.
     */
    public function index(Request $request)
    {
        $cari = trim((string) $request->get('search', ''));
        $role = (string) $request->get('role', '');

        $logsQuery = LoginLog::with('user')->latest('login_at');

        if ($cari !== '') {
            $logsQuery->where(function ($q) use ($cari) {
                $q->where('name', 'like', '%'.$cari.'%')
                    ->orWhere('ip_address', 'like', '%'.$cari.'%');
            });
        }

        if (in_array($role, [User::ROLE_SUPER_ADMIN, User::ROLE_STAFF, User::ROLE_SISWA], true)) {
            $logsQuery->where('role', $role);
        }

        $logs = $logsQuery->paginate(12, ['*'], 'log_page');

        $aktivitasQuery = ScanLog::with(['peminjaman.buku', 'peminjaman.user', 'admin'])->latest('scanned_at');

        if ($cari !== '') {
            $aktivitasQuery->where(function ($q) use ($cari) {
                $q->where('keterangan', 'like', '%'.$cari.'%')
                    ->orWhere('ip_address', 'like', '%'.$cari.'%')
                    ->orWhereHas('admin', fn ($u) => $u->where('name', 'like', '%'.$cari.'%'))
                    ->orWhereHas('peminjaman.buku', fn ($b) => $b->where('judul', 'like', '%'.$cari.'%'));
            });
        }

        $aktivitas = $aktivitasQuery->paginate(12, ['*'], 'aktivitas_page');

        $totalPengguna = User::count();

        return view('admin.aktivitas.index', compact('logs', 'aktivitas', 'cari', 'role', 'totalPengguna'));
    }
}
