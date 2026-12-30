<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use App\Http\Middleware\BkspAccessMiddleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
    // Memuat route untuk halaman web.
    web: __DIR__.'/../routes/web.php',

    // Memuat route untuk API.
    api: __DIR__.'/../routes/api.php',

    // Memuat route perintah Artisan.
    commands: __DIR__.'/../routes/console.php',

    // Endpoint untuk memeriksa kesehatan aplikasi.
    health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'abilities' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
            'bksp.access' => BkspAccessMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();