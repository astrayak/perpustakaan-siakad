<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\LoginLog;
use App\Models\PasswordRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        if (! Auth::user()->is_active) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun ini dinonaktifkan. Hubungi petugas perpustakaan untuk mengaktifkan kembali.',
            ]);
        }

        // Super Admin tidak boleh masuk lewat domain login biasa.
        if (Auth::user()->isSuperAdmin()) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Super Admin harus masuk melalui domain khusus: '.route('login.superadmin'),
            ]);
        }

        $request->session()->regenerate();

        $this->catatLogin($request, Auth::user());

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Halaman login khusus Super Admin.
     */
    public function createSuperAdmin(): View
    {
        abort_unless($this->domainSuperAdminDiizinkan(), 403, 'Halaman Super Admin hanya dapat dibuka melalui domain '.config('app.superadmin_domain'));

        return view('auth.login-superadmin');
    }

    /**
     * Login Super Admin: akun selain Super Admin ditolak.
     */
    public function storeSuperAdmin(LoginRequest $request): RedirectResponse
    {
        abort_unless($this->domainSuperAdminDiizinkan(), 403, 'Halaman Super Admin hanya dapat dibuka melalui domain '.config('app.superadmin_domain'));

        $request->authenticate();

        if (! Auth::user()->is_active) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun ini dinonaktifkan. Hubungi petugas perpustakaan untuk mengaktifkan kembali.',
            ]);
        }

        if (! Auth::user()->isSuperAdmin()) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan Super Admin. Gunakan halaman login utama.',
            ]);
        }

        $request->session()->regenerate();

        $this->catatLogin($request, Auth::user());

        return redirect()->route('admin.dashboard', ['panel' => 'superadmin']);
    }

    /**
     * Cek apakah permintaan datang dari domain khusus Super Admin.
     */
    private function domainSuperAdminDiizinkan(): bool
    {
        $daftar = array_filter(array_map(
            fn (string $domain) => strtolower(trim($domain)),
            explode(',', (string) config('app.superadmin_domain'))
        ));

        if ($daftar === []) {
            return true;
        }

        $host = strtolower(request()->getHost());
        $httpHost = strtolower(request()->getHttpHost());

        // Domain aplikasi sendiri dan alamat lokal selalu boleh, supaya
        // halaman ini tetap terbuka saat diakses lewat vhost Laragon maupun
        // lewat php artisan serve.
        $hostAplikasi = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $daftar = array_merge($daftar, [$hostAplikasi, '127.0.0.1', 'localhost', '::1']);

        foreach (array_filter($daftar) as $domain) {
            $tanpaPort = explode(':', $domain)[0];

            if (in_array($domain, [$host, $httpHost, $tanpaPort], true) || $host === $tanpaPort) {
                return true;
            }
        }

        return false;
    }

    /**
     * Siswa mengirim permintaan lupa password ke dashboard admin.
     */
    public function requestPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:255'],
            'alasan' => ['nullable', 'string', 'max:255'],
        ], [
            'nis.required' => 'Isi NIS atau email Anda terlebih dahulu.',
        ]);

        $siswa = User::where('role', User::ROLE_SISWA)
            ->where(function ($query) use ($data) {
                $query->where('nis', $data['nis'])->orWhere('email', $data['nis']);
            })
            ->first();

        if (! $siswa) {
            throw ValidationException::withMessages([
                'nis' => 'NIS atau email tersebut tidak terdaftar sebagai siswa.',
            ]);
        }

        $identitas = $siswa->nis ?: $siswa->email;
        $berjalan = $this->permintaanBerjalan($identitas);

        if ($berjalan?->isDisetujui()) {
            return back()->with('status', 'Permintaan Anda sudah disetujui. Masukkan NIS/email di kolom lupa password dan form password baru akan langsung terbuka.');
        }

        if ($berjalan?->isPending()) {
            return back()->with('status', 'Permintaan Anda sudah masuk dan sedang menunggu persetujuan Staff/Super Admin.');
        }

        PasswordRequest::create([
            'nis' => $identitas,
            'alasan' => $data['alasan'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Permintaan lupa password terkirim. Tunggu persetujuan Staff/Super Admin, lalu buka form lupa password di halaman login untuk membuat password baru.');
    }

    /**
     * Cek status permintaan lupa password (dipakai popup di halaman login).
     */
    public function statusPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:255'],
        ], [
            'nis.required' => 'Isi NIS atau email Anda terlebih dahulu.',
        ]);

        $permintaan = $this->permintaanBerjalan($this->identitasSiswa($data['nis']));

        if ($permintaan?->isDisetujui()) {
            return response()->json([
                'status' => 'disetujui',
                // Kirim identitas resmi (NIS) agar form password baru selalu
                // mencocokkan baris permintaan, walau siswa mengetik email.
                'nis' => $permintaan->nis,
                'token' => $permintaan->token,
                'pesan' => 'Permintaan disetujui. Buat password baru Anda sekarang.',
            ]);
        }

        return response()->json([
            'status' => $permintaan?->status ?? 'tidak_ada',
            'token' => null,
            'pesan' => match (true) {
                $permintaan?->isPending() => 'Permintaan menunggu persetujuan Staff/Super Admin.',
                $permintaan?->isDitolak() => 'Permintaan sebelumnya ditolak. Silakan kirim permintaan baru.',
                default => 'Belum ada permintaan atas nama ini. Kirim permintaan terlebih dahulu.',
            },
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        if ($user) {
            $this->catatLogout($user, $sessionId);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function identitasSiswa(string $nis): string
    {
        $siswa = User::where('role', User::ROLE_SISWA)
            ->where(function ($query) use ($nis) {
                $query->where('nis', $nis)->orWhere('email', $nis);
            })
            ->first();

        return $siswa?->nis ?: ($siswa?->email ?? $nis);
    }

    private function permintaanBerjalan(string $identitas): ?PasswordRequest
    {
        // Persetujuan yang belum dipakai selalu diutamakan, walaupun ada
        // baris permintaan lain yang lebih baru. Ini mencegah siswa melihat
        // "belum disetujui" padahal Staff sudah menyetujui permintaannya.
        return PasswordRequest::where('nis', $identitas)
            ->where('status', 'disetujui')
            ->whereNotNull('token')
            ->latest('diproses_at')
            ->first()
            ?? PasswordRequest::where('nis', $identitas)
                ->whereIn('status', ['pending', 'disetujui', 'ditolak'])
                ->latest()
                ->first();
    }

    private function catatLogin(Request $request, User $user): void
    {
        LoginLog::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'role' => $user->role,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'session_id' => $request->session()->getId(),
            'login_at' => now(),
        ]);
    }

    private function catatLogout(User $user, string $sessionId): void
    {
        $log = LoginLog::where('user_id', $user->id)
            ->whereNull('logout_at')
            ->where('session_id', $sessionId)
            ->latest('login_at')
            ->first();

        $log ??= LoginLog::where('user_id', $user->id)
            ->whereNull('logout_at')
            ->latest('login_at')
            ->first();

        $log?->update(['logout_at' => now()]);
    }
}
