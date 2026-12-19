<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
        $exceptions->map(function (ValidationException $exception): ValidationException {
            $keys = [
                'Unable to register passkey. Please try again.' => 'unableRegisterPasskey',
                'Unable to verify passkey. Please try again.' => 'unableVerifyPasskey',
                'Passkey registration session expired. Please try again.' => 'passkeyRegistrationExpired',
                'Passkey verification session expired. Please try again.' => 'passkeyVerificationExpired',
                'Passkey not recognized. It may have been removed from your account.' => 'passkeyNotRecognized',
                'Unable to register this passkey.' => 'unableRegisterThisPasskey',
                'Unable to sign in with this account.' => 'unableSignInAccount',
            ];

            $key = $keys[$exception->errors()['credential'][0] ?? ''] ?? null;

            return $key === null ? $exception : $exception::withMessages(['credential' => __($key)]);
        });
    })->create();
