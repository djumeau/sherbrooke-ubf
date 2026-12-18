<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Laravel\Passkeys\Exceptions\InvalidPasskeyException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
        ]);

        // URL defaults must be set before auth redirects (to the login page) and route model binding.
        $middleware->prependToPriorityList(
            before: AuthenticatesRequests::class,
            prepend: SetLocale::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // The passkeys package looks up its messages by their English text; swap them for our short keys.
        $exceptions->map(function (InvalidPasskeyException $exception): InvalidPasskeyException {
            $keys = [
                'Unable to register passkey. Please try again.' => 'unableRegisterPasskey',
            ];

            $key = $keys[$exception->errors()['credential'][0] ?? ''] ?? null;

            return $key === null ? $exception : InvalidPasskeyException::make(__($key));
        });
    })->create();
