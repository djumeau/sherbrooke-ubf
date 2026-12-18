<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Number;

test('the site root redirects to the French home page', function () {
    $response = $this->get('/');

    $response->assertRedirect('/fr');
});

test('pages render in the language of their URL segment', function (string $segment, string $htmlLang, string $logInLabel) {
    $response = $this->get("/{$segment}/login");

    $response->assertOk()
        ->assertSee("<html lang=\"{$htmlLang}\"", false)
        ->assertSee($logInLabel);
})->with([
    'French' => ['fr', 'fr-CA', 'Se connecter'],
    'English' => ['en', 'en-CA', 'Log in'],
]);

test('page titles are in the language of the page', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/fr/settings/profile');

    $response->assertOk()->assertSee('Paramètres du profil - '.config('app.name'));
});

test('an unsupported language segment returns 404', function () {
    $response = $this->get('/de/login');

    $response->assertNotFound();
});

test('an address without a language segment redirects to the same page in French', function () {
    $response = $this->get('/login?next=events');

    $response->assertRedirect('/fr/login?next=events');
});

test('an address without a language segment redirects to the visitor\'s last language', function () {
    $this->get('/en/login');

    $response = $this->get('/forgot-password');

    $response->assertRedirect('/en/forgot-password');
});

test('an address without a language segment that matches no page returns 404', function () {
    $response = $this->get('/no-such-page');

    $response->assertNotFound();
});

test('routes without a language segment use the visitor\'s last language', function () {
    $this->get('/en/login');

    $response = $this->get(route('well-known.passkeys'));

    $response->assertOk()->assertJson(['manage' => url('/en/settings/security')]);
});

test('the language switch links to the same page in the other language', function () {
    $response = $this->get('/fr/forgot-password?next=events');

    $response->assertOk()
        ->assertSee('href="'.url('/en/forgot-password?next=events').'"', false)
        ->assertSee('English');
});

test('the settings shortcut keeps the current language', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/en/settings');

    $response->assertRedirect('/en/settings/profile');
});

test('signing in from an English page lands on the English dashboard', function () {
    $user = User::factory()->create();

    $response = $this->post('/en/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/en/dashboard');
});

test('signing out from an English page lands on the English home page', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->post('/en/logout');

    $response->assertRedirect('/en');
});

test('validation messages use the page language, including field names', function (string $segment, string $message) {
    $response = $this->post("/{$segment}/login", ['email' => '', 'password' => 'password']);

    $response->assertSessionHasErrors(['email' => $message]);
})->with([
    'French' => ['fr', 'Le champ adresse courriel est obligatoire.'],
    'English' => ['en', 'The email field is required.'],
]);

test('the password reset link keeps the language it was requested in', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->post('/en/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        return str_contains($notification->toMail($user)->actionUrl, '/en/reset-password/');
    });
});

test('numbers are formatted for the page language', function () {
    $this->get('/fr/login');

    expect(Number::format(1.5, 1))->toBe('1,5');
});

test('the untranslated-page notice names the language the visitor asked for', function (string $locale, string $notice) {
    App::setLocale($locale);

    $view = $this->blade('<x-untranslated-notice />');

    $view->assertSee($notice);
})->with([
    'French' => ['fr_CA', 'Cette page n’est pas encore disponible en français.'],
    'English' => ['en_CA', 'This page is not yet available in English.'],
]);

/*
| Translation files. French is the fallback locale, so a string missing from an English
| file would appear in French on an English page.
*/

test('the French and English interface strings list the same keys', function () {
    $french = json_decode(File::get(lang_path('fr_CA.json')), true);
    $english = json_decode(File::get(lang_path('en_CA.json')), true);

    expect(array_keys($english))->toEqualCanonicalizing(array_keys($french));
});

test('every interface string used in the code has a French translation', function () {
    $french = json_decode(File::get(lang_path('fr_CA.json')), true);
    $usedKeys = collect(File::allFiles([app_path(), resource_path('views')]))
        ->flatMap(function (SplFileInfo $file): array {
            preg_match_all("/__\\('((?:[^'\\\\]|\\\\.)*)'/", File::get($file->getPathname()), $matches);

            return array_map(stripslashes(...), $matches[1]);
        })
        ->unique();

    expect($usedKeys->diff(array_keys($french))->values()->all())->toBe([]);
});

test('the French and English message files list the same keys', function (string $file) {
    $french = require lang_path("fr_CA/{$file}");
    $english = require lang_path("en_CA/{$file}");

    expect(array_keys(Arr::dot($english)))->toEqualCanonicalizing(array_keys(Arr::dot($french)));
})->with(['auth.php', 'pagination.php', 'passwords.php', 'validation.php']);
