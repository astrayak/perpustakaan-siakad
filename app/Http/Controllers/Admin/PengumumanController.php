<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Pengumuman::with('author')->latest('published_at')->latest();

        // Staff hanya melihat pengumuman yang ditujukan untuk staff.
        if (! $user->isSuperAdmin()) {
            $query->untuk('staff');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->search.'%')
                    ->orWhere('isi', 'like', '%'.$request->search.'%');
            });
        }

        $pengumumans = $query->paginate(10)->withQueryString();

        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return redirect()->route('admin.pengumuman.index', ['form' => 'create']);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $data['published_at'] = $data['is_published'] ? now() : null;

        Pengumuman::create($data);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return redirect()->route('admin.pengumuman.index', ['edit' => $pengumuman->id]);
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $data = $this->validated($request);

        if ($data['is_published'] && ! $pengumuman->published_at) {
            $data['published_at'] = now();
        }

        $pengumuman->update($data);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string'],
            'target' => ['required', 'in:siswa,staff,semua'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
