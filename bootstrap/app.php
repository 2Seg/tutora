<?php

declare(strict_types=1);

use App\Exceptions\ExceptionHandler;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->web([HandleInertiaRequests::class]);
        $middleware->redirectGuestsTo(fn(Request $request) => route('auth.show'));
        $middleware->redirectUsersTo(fn(Request $request) => route('teacher.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->map(
            fn(Throwable $exception): Throwable => app(ExceptionHandler::class)($exception),
        );
    })->create();
