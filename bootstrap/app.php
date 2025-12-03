<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
<<<<<<< HEAD
use App\Http\Middleware\CheckIsLogin;
use App\Http\Middleware\CheckRole;
=======
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
<<<<<<< HEAD
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
		    'checkislogin' => CheckIsLogin::class,
            'checkrole' => CheckRole::class,
		]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
=======
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
>>>>>>> 8acde8d3a6f16fbfd01f6038eeb82589f5fbfdf7
        //
    })->create();
