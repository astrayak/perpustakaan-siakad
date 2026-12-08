<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Models\ScanLog;
use App\Models\User;
use App\Support\PasswordRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereIn('role', [User::ROLE_SUPER_ADMIN, User::ROLE_STAFF])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $penggunas = $query->paginate(10)->withQueryString();

        return view('admin.pengguna.index', compact('penggunas'));
    }

    /**
     * Riwayat aktivitas akun Staff/Super Admin: sesi login dan pelayanan
     * peminjaman yang ia proses.
     */
    public function aktivitas(User $pengguna)
    {
        $this->ensureAdminAccount($pengguna);

        $logs = LoginLog::where('user_id', $pengguna->id)
            ->latest('login_at')
            ->simplePaginate(10, ['*'], 'log_page');

        $aktivitas = ScanLog::with(['peminjaman.buku', 'peminjaman.user'])
            ->where('admin_id', $pengguna->id)
            ->latest('scanned_at')
            ->simplePaginate(10, ['*'], 'aktivitas_page');

        return view('admin.pengguna.aktivitas', compact('pengguna', 'logs', 'aktivitas'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_STAFF])],
            'password' => PasswordRules::rules(),
            'is_active' => ['nullable', 'boolean'],
        ], PasswordRules::messages());

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        $this->ensureAdminAccount($pengguna);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $this->ensureAdminAccount($pengguna);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_STAFF])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($pengguna->id === auth()->id()) {
            $data['role'] = User::ROLE_SUPER_ADMIN;
            $data['is_active'] = true;
        } else {
            $data['is_active'] = $request->boolean('is_active');
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function toggleActive(User $pengguna)
    {
        $this->ensureAdminAccount($pengguna);

        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $pengguna->update(['is_active' => ! $pengguna->is_active]);

        return back()->with('success', $pengguna->is_active
            ? 'Akun berhasil diaktifkan.'
            : 'Akun berhasil dinonaktifkan.');
    }

    public function resetPassword(Request $request, User $pengguna)
    {
        $this->ensureAdminAccount($pengguna);

        $request->validate([
            'new_password' => PasswordRules::rules(false),
        ], PasswordRules::messages('new_password'));

        $pengguna->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password berhasil diubah. Sampaikan kata sandi baru kepada yang bersangkutan secara langsung, bukan melalui chat.');
    }

    private function ensureAdminAccount(User $pengguna): void
    {
        abort_unless(in_array($pengguna->role, [User::ROLE_SUPER_ADMIN, User::ROLE_STAFF]), 404);
    }
}
