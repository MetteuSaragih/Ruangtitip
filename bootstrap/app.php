<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureUserIsActive::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\TrackVisit::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\ComingSoon::class);
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
            'profile.complete' => \App\Http\Middleware\EnsureProfileComplete::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'tripay/callback',
            'biteship/webhook',
        ]);
    })
    //
    ->withExceptions(function (Exceptions $exceptions) {
        //
        
    })->create();
