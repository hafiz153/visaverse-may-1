<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware
        $middleware->use([
            // \App\Http\Middleware\TrustProxies::class,
            // \Fruitcake\Cors\HandleCors::class,
            \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
            \App\Http\Middleware\TrimStrings::class,
            \App\Http\Middleware\SetCharsetMiddleware::class,
            \App\Http\Middleware\ForceHttps::class,
            // \App\Http\Middleware\SecurityHeadersMiddleware::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        ]);

        // Web middleware group
        $middleware->web([
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            // \App\Http\Middleware\NoCache::class,
            \App\Http\Middleware\LanguageManager::class,
            // \App\Http\Middleware\DetectSessionCloning::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        $middleware->alias([
            'activity' => \App\Http\Middleware\Activity::class,
            'admin' => \App\Http\Middleware\CheckUserPermission::class,
            'rcic' => \App\Http\Middleware\RcicRoleMiddleware::class,
            'user' => \App\Http\Middleware\UserRoleMiddleware::class,

        ]);


    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
