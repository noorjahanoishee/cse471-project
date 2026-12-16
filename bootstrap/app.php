<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
<<<<<<< HEAD
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\ApprovedDriverMiddleware;
=======
use App\Http\Middleware\ApprovedDriverMiddleware;
use App\Http\Middleware\EnsureAccountActiveMiddleware;
use App\Http\Middleware\RoleMiddleware;
>>>>>>> origin/main

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'driver.approved' => ApprovedDriverMiddleware::class,
<<<<<<< HEAD
=======
            'account.active' => EnsureAccountActiveMiddleware::class,
>>>>>>> origin/main
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
