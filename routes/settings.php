<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // A closure rather than Route::redirect(), so the target keeps the current language segment.
    Route::get('settings', fn () => redirect()->route('profile.edit'));

    Route::livewire('settings/profile', 'pages::settings.profile')->name('profile.edit');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('settings/appearance', 'pages::settings.appearance')->name('appearance.edit');

    Route::livewire('settings/security', 'pages::settings.security')
        ->middleware([
            'password.confirm',
        ])
        ->name('security.edit');
});
