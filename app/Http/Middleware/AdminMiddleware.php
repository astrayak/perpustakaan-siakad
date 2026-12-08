<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check() || ! auth()->user()->isAdmin()) {
            abort(403, 'Akses khusus admin dan staff perpustakaan.');
        }

        // Setiap peran hanya boleh memakai awalan URL panahnya sendiri:
        // Super Admin di /superadmin, Staff di /staff.
        $panel = $request->segment(1);
        $panelSesuai = $panel === (auth()->user()->isSuperAdmin() ? 'superadmin' : 'staff');

        abort_if(! $panelSesuai, 404);

        // Parameter awalan hanya untuk URL, bukan argumen controller.
        $request->route()?->forgetParameter('panel');

        return $next($request);
    }
}
