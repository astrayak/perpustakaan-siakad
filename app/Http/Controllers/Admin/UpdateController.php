<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUpdate;
use App\Services\UpdateService;

class UpdateController extends Controller
{
    public function index()
    {
        $currentVersion = $this->currentVersion();
        $updates = AppUpdate::with('appliedBy')->latest()->get();

        return view('admin.update.index', compact('currentVersion', 'updates'));
    }

    public function install(AppUpdate $update, UpdateService $updater)
    {
        $hasil = $updater->pasang($update);

        $pesan = $hasil['pesan'];

        if ($hasil['ok'] && $hasil['backup']) {
            $pesan .= ' Cadangan versi sebelumnya: '.$hasil['backup'].'.';
        }

        return back()->with($hasil['ok'] ? 'success' : 'error', $pesan);
    }

    private function currentVersion(): string
    {
        return AppUpdate::where('is_applied', true)
            ->orderByDesc('applied_at')
            ->value('version') ?? config('app.version', '1.0.0');
    }
}
