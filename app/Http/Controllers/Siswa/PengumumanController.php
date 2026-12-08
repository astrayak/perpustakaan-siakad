<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengumuman::published()
            ->untuk('siswa')
            ->with('author')
            ->orderByDesc('published_at');

        if ($request->filled('search')) {
            $cari = $request->search;
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('isi', 'like', "%{$cari}%");
            });
        }

        $pengumumans = $query->paginate(10)->withQueryString();

        return view('siswa.pengumuman.index', compact('pengumumans'));
    }
}
