<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CekStatusSiswa;
use App\Http\Middleware\KeamananHeader;
use App\Http\Middleware\PanelUrlDefaults;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SiswaMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\TerjemahkanAntarmuka;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [SetLocale::class, TerjemahkanAntarmuka::class, PanelUrlDefaults::class]);
        $middleware->append(KeamananHeader::class);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'super_admin' => SuperAdminMiddleware::class,
            'siswa' => SiswaMiddleware::class,
            'cek_status' => CekStatusSiswa::class,
        ]);
    })
        //
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
