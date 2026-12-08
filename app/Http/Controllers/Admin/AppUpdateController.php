<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AppUpdateController extends Controller
{
    public function index(Request $request)
    {
        $query = AppUpdate::with('appliedBy')->latest();

        if ($request->filled('search')) {
            $query->where('version', 'like', '%'.$request->search.'%')
                ->orWhere('judul', 'like', '%'.$request->search.'%');
        }

        $updates = $query->paginate(10)->withQueryString();

        return view('admin.updates.index', compact('updates'));
    }

    public function create()
    {
        return view('admin.updates.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $paket = $request->hasFile('paket') ? $request->file('paket') : null;

        $update = AppUpdate::create($data);

        if ($paket) {
            $update->update(['package_path' => $paket->store('updates', 'local')]);
        }

        return redirect()->route('admin.updates.index')
            ->with('success', 'Update baru berhasil ditambahkan.');
    }

    public function edit(AppUpdate $update)
    {
        return view('admin.updates.edit', compact('update'));
    }

    public function update(Request $request, AppUpdate $update)
    {
        $data = $this->validated($request, $update->id);
        $paket = $request->hasFile('paket') ? $request->file('paket') : null;

        if ($paket) {
            if ($update->package_path) {
                Storage::disk('local')->delete($update->package_path);
            }

            $data['package_path'] = $paket->store('updates', 'local');
        }

        $update->update($data);

        return redirect()->route('admin.updates.index')
            ->with('success', 'Data update berhasil diperbarui.');
    }

    public function destroy(AppUpdate $update)
    {
        if ($update->is_applied) {
            return back()->with('error', 'Update yang sudah terpasang tidak dapat dihapus.');
        }

        if ($update->package_path) {
            Storage::disk('local')->delete($update->package_path);
        }

        $update->delete();

        return back()->with('success', 'Data update berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:50', 'unique:app_updates,version'.($ignoreId ? ','.$ignoreId : '')],
            'judul' => ['required', 'string', 'max:200'],
            'changelog' => ['nullable', 'string'],
            'paket' => ['nullable', 'file', 'mimes:zip', 'max:51200'],
            'github_url' => ['nullable', 'url', 'max:500'],
        ], [
            'paket.mimes' => 'Paket update harus berupa berkas .zip.',
            'paket.max' => 'Ukuran paket update maksimal 50 MB.',
            'github_url.url' => 'Tautan GitHub harus berupa URL yang valid.',
        ]);

        $paket = $data['paket'] ?? null;
        $github = $data['github_url'] ?? null;

        unset($data['paket']);

        if ($paket === null && blank($github)) {
            throw ValidationException::withMessages([
                'github_url' => 'Isi tautan GitHub atau unggah paket ZIP (minimal salah satu).',
            ]);
        }

        $data['github_url'] = filled($github) ? $github : null;

        return $data;
    }
}
