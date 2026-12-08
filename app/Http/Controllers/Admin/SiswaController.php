<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordRequest;
use App\Models\User;
use App\Support\PasswordRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');
        if ($request->filled('search')) {
            $cari = $request->string('search');
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                    ->orWhere('nis', 'like', "%{$cari}%")
                    ->orWhere('kelas', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%");
            });
        }
        $siswas = $query->latest()->paginate(10);

        // Penanda lupa password di samping nama siswa (status terbaru per NIS/email).
        $permintaanSiswa = [];
        foreach (PasswordRequest::latest()->get() as $permintaan) {
            $permintaanSiswa[$permintaan->nis] ??= $permintaan;
        }

        return view('admin.siswa.index', compact('siswas', 'permintaanSiswa'));
    }

    /**
     * Staff dan Super Admin membuat akun siswa langsung dari halaman Data Siswa.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'nis' => ['required', 'string', 'max:50', 'unique:users,nis'],
            'kelas' => ['required', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'tahun_lulus' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'password' => PasswordRules::rules(),
            'is_active' => ['nullable', 'boolean'],
        ], PasswordRules::messages());

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nis' => $data['nis'],
            'kelas' => $data['kelas'],
            'no_hp' => $data['no_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'tahun_lulus' => $data['tahun_lulus'] ?? null,
            'role' => User::ROLE_SISWA,
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Akun siswa '.$data['name'].' berhasil dibuat.');
    }

    public function show(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }
        $peminjamans = $siswa->peminjamans()->with('buku')->latest()->get();

        // Tunggakan mencakup denda yang belum dibayar dan denda berjalan dari
        // pinjaman yang masih dipinjam/terlambat (belum dikembalikan).
        $totalDenda = $peminjamans->sum(function ($peminjaman) {
            if ($peminjaman->status === 'dikembalikan') {
                return $peminjaman->denda_dibayar ? 0 : (int) $peminjaman->denda;
            }

            return $peminjaman->dendaBerjalan();
        });

        $pinjamanBerjalan = $peminjamans
            ->whereIn('status', ['menunggu_diambil', 'dipinjam', 'terlambat'])
            ->count();

        return view('admin.siswa.show', compact('siswa', 'peminjamans', 'totalDenda', 'pinjamanBerjalan'));
    }

    public function edit(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }

        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$siswa->id],
            'nis' => ['required', 'string', 'max:50', 'unique:users,nis,'.$siswa->id],
            'kelas' => ['required', 'string', 'max:50'],
            'tahun_lulus' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);
        $siswa->update($request->all());

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Staff/Super Admin menetapkan password baru secara manual.
    public function resetPassword(Request $request, User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(404);
        }

        $request->validate([
            'new_password' => PasswordRules::rules(false),
        ], PasswordRules::messages('new_password'));

        $siswa->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Selesaikan request jika ini berasal dari request siswa
        PasswordRequest::where('nis', $siswa->nis)->update(['status' => 'selesai', 'token' => null]);

        return back()->with('success', 'Password siswa berhasil diubah. Sampaikan kata sandi baru kepada siswa secara langsung.');
    }

    /**
     * Setujui permintaan lupa password siswa.
     * Setelah disetujui, siswa langsung bisa membuat password baru dari halaman login.
     */
    public function setujuiRequest($id)
    {
        $passwordReq = PasswordRequest::findOrFail($id);

        if ($passwordReq->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $siswa = User::where('role', 'siswa')
            ->where(function ($query) use ($passwordReq) {
                $query->where('nis', $passwordReq->nis)->orWhere('email', $passwordReq->nis);
            })
            ->first();

        if (! $siswa) {
            $passwordReq->update(['status' => 'ditolak', 'diproses_at' => now()]);

            return back()->with('error', 'Siswa dengan NIS/Email '.$passwordReq->nis.' tidak ditemukan, permintaan ditutup.');
        }

        $passwordReq->update([
            'status' => 'disetujui',
            'token' => Str::random(48),
            'diproses_at' => now(),
        ]);

        return back()->with('success', 'Permintaan '.$siswa->name.' disetujui. Siswa bisa langsung membuat password baru dari halaman login.');
    }

    /**
     * Tolak permintaan lupa password siswa.
     */
    public function tolakRequest($id)
    {
        $passwordReq = PasswordRequest::findOrFail($id);

        if ($passwordReq->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $passwordReq->update([
            'status' => 'ditolak',
            'token' => null,
            'diproses_at' => now(),
        ]);

        return back()->with('success', 'Permintaan lupa password untuk '.$passwordReq->nis.' ditolak.');
    }
}
