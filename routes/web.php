<?php

use App\Http\Controllers\MediaFileController;
use App\Http\Controllers\RedirectToLocalizedUrlController;
use App\Http\Controllers\SitemapController;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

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

    // Placeholder until the events calendar (Feature 03); see docs/features/02-homepage.md.
    Route::view('calendar', 'pages.calendar.index')->name('calendar');

    Route::view('contact', 'pages.contact.index')->name('contact');

    // Law 25 privacy policy: /fr/confidentialite, /en/privacy (localized slug, see config/app.php).
    Route::view('{privacySlug}', 'pages.privacy.index')
        ->where('privacySlug', Locales::slugPattern('privacy'))
        ->name('privacy');

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::view('dashboard', 'pages.dashboard.index')->name('dashboard');

        // The media gallery: its categories, then the media of one. See docs/features/05-media-library.md.
        Route::livewire('gallery', 'pages::gallery.categories')->name('gallery');
        Route::livewire('gallery/{mediaCategory}', 'pages::gallery.category')->name('gallery.category');
    });

    // Where a person tagged in the gallery answers the permission request, from the private link in their email.
    Route::view('media-permission/{token}', 'pages.media-permission.index')->name('media.permission');

    // Leaders and Admins see the accounts; only Admins manage them. See docs/features/08-admin-dashboard.md.
    Route::livewire('users', 'pages::admin.users')
        ->middleware(['auth', 'can:view-users'])
        ->name('users');

    // The production host has no SSH, so Artisan runs from this Admin-only page. See docs/DEPLOYMENT.md.
    Route::livewire('maintenance', 'pages::admin.maintenance')
        ->middleware(['auth', 'can:use-maintenance-routes'])
        ->name('maintenance');

    require __DIR__.'/settings.php';
});

Route::get('/', fn () => redirect()->route('home'))->name('root');

// The public pages in both languages, for search engines; robots.txt gives its address. See docs/SEO.md.
Route::get('sitemap.xml', SitemapController::class)->name('sitemap');

// The gallery's pictures, the same in both languages, and its PDF documents, one per language; the controller checks who may see each one.
Route::get('media/{mediaItem}/{size}', MediaFileController::class)
    ->whereNumber('mediaItem')
    ->whereIn('size', ['full', 'thumbnail', 'document-fr', 'document-en'])
    ->name('media.file');

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');

// An address without a language segment (/login) goes to the same page in the visitor's language.
Route::fallback(RedirectToLocalizedUrlController::class);
