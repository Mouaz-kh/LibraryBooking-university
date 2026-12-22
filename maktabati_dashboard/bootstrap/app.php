<?php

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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Backend API errors (see App\Services\LibraryService)
        $backendError = function (string $message, Request $request) {
            return $request->isMethod('GET')
                ? response()->view('errors.backend', ['message' => $message], 503)
                : back()->with('error', $message);
        };
        $exceptions->render(fn (\DomainException $e, Request $request) => $backendError($e->getMessage(), $request));
        $exceptions->render(fn (\Illuminate\Http\Client\ConnectionException $e, Request $request) => $backendError(__('Cannot reach the backend server. Make sure it is running.'), $request));

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
