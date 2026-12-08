<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Models\User;

class LogController extends Controller
{
    public function index()
    {
        // Riwayat login Super Admin digabung ke halaman Riwayat Aktivitas.
        if (auth()->user()->isSuperAdmin()) {
            return redirect()->route('admin.aktivitas.index');
        }

        $query = LoginLog::with('user')->latest('login_at');

        // Staff hanya melihat aktivitas login Staff dan Siswa.
        $query->whereIn('role', [User::ROLE_STAFF, User::ROLE_SISWA]);

        $logs = $query->paginate(10);

        return view('admin.index', compact('logs'));
    }
}
