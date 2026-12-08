<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordRequest;
use App\Models\User;
use App\Support\PasswordRules;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => PasswordRules::rules(),
        ], PasswordRules::messages());

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }

    /**
     * Halaman ganti password siswa setelah permintaan disetujui admin.
     */
    public function createSiswa(): View
    {
        return view('auth.ganti-password');
    }

    /**
     * Siswa membuat password baru setelah permintaan disetujui admin.
     */
    public function storeSiswa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:255'],
            'token' => ['required', 'string', 'max:64'],
            'password' => PasswordRules::rules(),
        ], [
            'nis.required' => 'Isi NIS atau email Anda.',
            'token.required' => 'Permintaan Anda belum disetujui admin. Kirim permintaan lupa password dari halaman login.',
        ] + PasswordRules::messages());

        $siswa = User::where('role', User::ROLE_SISWA)
            ->where(function ($query) use ($data) {
                $query->where('nis', $data['nis'])->orWhere('email', $data['nis']);
            })
            ->first();

        if (! $siswa) {
            throw ValidationException::withMessages([
                'nis' => 'Data siswa tidak ditemukan. Hubungi admin perpustakaan.',
            ]);
        }

        // Baris permintaan disimpan dengan identitas resmi (NIS bila ada),
        // sedangkan siswa bisa mengetik NIS maupun email. Samakan dulu.
        $identitas = $siswa->nis ?: $siswa->email;

        $permintaan = PasswordRequest::where('nis', $identitas)
            ->where('status', 'disetujui')
            ->where('token', $data['token'])
            ->latest('diproses_at')
            ->first();

        if (! $permintaan) {
            throw ValidationException::withMessages([
                'token' => 'Permintaan belum disetujui Staf/Super Admin atau sesi ini sudah dipakai. Ulangi dari halaman login.',
            ]);
        }

        $siswa->forceFill([
            'password' => Hash::make($data['password']),
            'remember_token' => Str::random(60),
        ])->save();

        $permintaan->update([
            'status' => 'selesai',
            'token' => null,
            'diproses_at' => now(),
        ]);

        event(new PasswordReset($siswa));

        return redirect()->route('login')
            ->with('status', 'Password berhasil diganti. Silakan login dengan password baru Anda.');
    }
}
