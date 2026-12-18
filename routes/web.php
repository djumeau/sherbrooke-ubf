<?php

use App\Http\Controllers\RedirectToLocalizedUrlController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
|
| Every page sits under its language segment (/fr/..., /en/...); Fortify's
| pages get the same prefix from config/fortify.php. See App\Support\Locales.
|
*/

Route::prefix('{locale}')->group(function () {
    Route::view('/', 'pages.home.index')->name('home');

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::view('dashboard', 'pages.dashboard.index')->name('dashboard');
    });

    require __DIR__.'/settings.php';
});

Route::get('/', fn () => redirect()->route('home'))->name('root');

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');

/*
|--------------------------------------------------------------------------
| Maintenance routes
|--------------------------------------------------------------------------
|
| The production host has no SSH access, so these run Artisan over HTTP.
| See docs/DEPLOYMENT.md.
|
*/

Route::middleware('auth')->group(function () {
    Route::get('/clear-all', function () {
        Artisan::call('optimize:clear');

        return response('<pre>'.e(Artisan::output()).'</pre>');
    })->name('maintenance.clear-all');

    Route::get('/migration-status', function () {
        Artisan::call('migrate:status');

        return response('<pre>'.e(Artisan::output()).'</pre>');
    })->name('maintenance.migration-status');
});

/*
| Run migrations -- comment out when not in use.
|
| First deploy only: no user account exists yet, so this route has no sign-in
| check. Once the login system has roles, restrict it to Admin users.
| It skips the session middleware and only runs config:clear first, because
| the sessions and cache tables may not exist yet.
*/
/*
Route::get('/run-migrations', function () {
    Artisan::call('config:clear');
    Artisan::call('migrate', ['--force' => true]);

    return response('<pre>'.e(Artisan::output()).'</pre>');
})->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
    ->name('maintenance.run-migrations');
*/

// An address without a language segment (/login) goes to the same page in the visitor's language.
Route::fallback(RedirectToLocalizedUrlController::class);
