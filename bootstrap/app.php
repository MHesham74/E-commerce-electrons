<?php

use App\Http\Middleware\CheckAdminAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        api: __DIR__ . '/../routes/api.php',
        health: '/up',
        then: function () {

            Route::middleware("web")
                ->prefix("dash")
                ->group(base_path("routes/admin.php"));
        },
    )

    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias(['authadmin' => CheckAdminAuth::class]);
        // $middleware->web(append: [CheckAdminAuth::class]); // global middleware
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
