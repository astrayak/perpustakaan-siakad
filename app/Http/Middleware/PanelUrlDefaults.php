<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class PanelUrlDefaults
{
    /**
     * Isi parameter {panel} pada URL panel admin sesuai peran pengguna,
     * sehingga route('admin.*') tetap menghasilkan tautan yang benar.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isAdmin()) {
            URL::defaults(['panel' => $user->isSuperAdmin() ? 'superadmin' : 'staff']);
        }

        return $next($request);
    }
}
