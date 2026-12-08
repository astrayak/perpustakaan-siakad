<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        Peminjaman::perbaruiStatusTerlambat();

        $status = $request->get('status', 'semua');
        $sort = $request->get('sort', 'terbaru');

        // Gunakan query builder untuk menampung berbagai filter
        $query = Peminjaman::with(['user', 'buku']);

        // 1. Filter Status
        if ($status !== 'semua') {
            if ($status === 'denda') {
                // Termasuk denda yang masih berjalan (belum masuk kolom denda).
                $query->where(function ($q) {
                    $q->where('denda', '>', 0)
                        ->orWhere('status', 'terlambat');
                });
            } else {
                $query->where('status', $status);
            }
        }

        // 2. Filter Tanggal Kustom
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_pinjam', [$request->start_date, $request->end_date]);
        }

        // 3. Fitur Urutkan (Sorting)
        if ($sort === 'terlama') {
            $query->oldest('tanggal_pinjam');
        } else {
            $query->latest('tanggal_pinjam');
        }

        // 4. Ambil data dengan pagination
        $peminjamans = $query->paginate(15)->appends($request->all());

        return view('admin.peminjaman.index', compact('peminjamans', 'status', 'sort'));
    }

    /**
     * Tandai denda sudah dibayar sekaligus menyelesaikan peminjaman.
     */
    public function bayarDenda(Peminjaman $peminjaman)
    {
        $denda = $peminjaman->dendaSaatIni();

        if ($denda <= 0 && $peminjaman->status !== 'terlambat') {
            return back()->with('error', 'Tidak ada denda yang perlu dibayar.');
        }

        if ($peminjaman->denda_dibayar) {
            return back()->with('error', 'Denda peminjaman ini sudah lunas.');
        }

        $belumDikembalikan = $peminjaman->dikembalikan_at === null;

        $peminjaman->update([
            'denda' => $denda,
            'denda_dibayar' => true,
            'status' => 'dikembalikan',
            'tanggal_kembali' => $peminjaman->tanggal_kembali ?? today(),
            'dikembalikan_at' => $peminjaman->dikembalikan_at ?? now(),
            'petugas_id' => auth()->id(),
        ]);

        if ($belumDikembalikan) {
            $peminjaman->buku()->increment('stok_tersedia');
        }

        return back()->with('success', 'Denda dibayar. Peminjaman ditandai selesai.');
    }
}
