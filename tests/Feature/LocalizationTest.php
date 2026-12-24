<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Number;
use Symfony\Component\Mime\Email;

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

// Expected titles are read from the language files, so wording changes there don't break these tests.
test('page titles and the site title are in the language of the page', function (string $segment, string $locale) {
    $profileTitle = e(__('pages/settings/profile.titleLabel', locale: $locale));
    $siteTitle = e(__('siteTitle', locale: $locale));
    $this->actingAs(User::factory()->create());

    $this->get("/{$segment}/settings/profile")
        ->assertOk()
        ->assertSee("<title>\n            {$profileTitle} - {$siteTitle}\n        </title>", false);

    $this->get("/{$segment}")
        ->assertOk()
        ->assertSee("<title>\n            {$siteTitle}\n        </title>", false)
        ->assertSee("<meta property=\"og:site_name\" content=\"{$siteTitle}\" />", false);
})->with([
    'French' => ['fr', 'fr_CA'],
    'English' => ['en', 'en_CA'],
]);

test('the sign-in page and the account sidebar name the site in the language of the page', function (string $segment, string $locale) {
    // APP_NAME can match the English title (as in .env.example), so give the app a name of its own.
    config(['app.name' => 'Internal App Name']);
    $siteTitle = __('siteTitle', locale: $locale);
    $this->get("/{$segment}/login")
        ->assertOk()
        ->assertSee("<span class=\"sr-only\">{$siteTitle}</span>", false);

    $this->actingAs(User::factory()->create())
        ->get("/{$segment}/dashboard")
        ->assertOk()
        ->assertSee($siteTitle)
        ->assertDontSee(config('app.name'));
})->with([
    'French' => ['fr', 'fr_CA'],
    'English' => ['en', 'en_CA'],
]);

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

test('the password reset email links to the reset page in each language', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->post('/en/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
        $resetUrls = $notification->toMail($user)->viewData['resetUrls'];

        return str_contains($resetUrls['fr_CA'], '/fr/reset-password/') && str_contains($resetUrls['en_CA'], '/en/reset-password/');
    });
});

test('emails carry the site title in both languages as sender name and in their text, whichever language they were requested in', function (string $segment) {
    // APP_NAME can match the English title (as in .env.example), so give the app a name of its own.
    config(['app.name' => 'Internal App Name']);
    $siteTitle = 'CBU Sherbrooke / Sherbrooke UBF';
    $user = User::factory()->create();

    $this->post("/{$segment}/forgot-password", ['email' => $user->email]);

    $sentMessages = app('mailer')->getSymfonyTransport()->messages();
    expect($sentMessages)->toHaveCount(1);

    /** @var Email $email */
    $email = $sentMessages->first()->getOriginalMessage();

    expect($email->getFrom()[0]->getName())->toBe($siteTitle)
        ->and($email->getFrom()[0]->getAddress())->toBe(config('mail.from.address'))
        ->and($email->getHtmlBody())->toContain($siteTitle)->not->toContain(config('app.name'))
        ->and($email->getTextBody())->toContain($siteTitle)->not->toContain(config('app.name'));
})->with([
    'French page' => ['fr'],
    'English page' => ['en'],
]);

test('the password reset and verification emails are in French then English, whichever language they were requested in', function (string $segment) {
    $this->post("/{$segment}/forgot-password", ['email' => User::factory()->create()->email]);

    $this->actingAs(User::factory()->unverified()->create())
        ->post("/{$segment}/email/verification-notification");

    $emails = app('mailer')->getSymfonyTransport()->messages()
        ->map(fn ($sentMessage): Email => $sentMessage->getOriginalMessage())
        ->values();

    expect($emails->map(fn (Email $email): ?string => $email->getSubject())->all())->toBe([
        'Réinitialisez votre mot de passe / Reset your password',
        'Confirmez votre adresse courriel / Verify your email address',
    ]);

    $sharedTexts = ['Bonjour,', 'Cordialement,', 'ne fonctionne pas', 'Hello!', 'Regards,', 'having trouble clicking', 'Tous droits réservés.', 'All rights reserved.'];
    $closingLines = [
        ['Si vous n’avez pas demandé de réinitialisation, vous n’avez rien à faire.', 'If you did not request a password reset, no further action is required.'],
        ['Si vous n’avez pas créé de compte, vous n’avez rien à faire.', 'If you did not create an account, no further action is required.'],
    ];

    foreach ($emails as $index => $email) {
        foreach ([$email->getHtmlBody(), $email->getTextBody()] as $body) {
            expect($body)->toContain(...$sharedTexts)
                ->and(strpos($body, 'Bonjour,'))->toBeLessThan(strpos($body, 'Hello!'));
        }

        [$frenchClosingLine, $englishClosingLine] = $closingLines[$index];
        expect(strpos($email->getTextBody(), $frenchClosingLine))->toBeLessThan(strpos($email->getTextBody(), $englishClosingLine));
    }
})->with([
    'French page' => ['fr'],
    'English page' => ['en'],
]);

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

test('every interface string used in the code is translated in French and English', function () {
    $usedKeys = collect(File::allFiles([app_path(), resource_path('views')]))
        ->flatMap(function (SplFileInfo $file): array {
            // __('key') and @lang('key') calls, and Livewire #[Title('key')] page titles, which the layout translates.
            // Keys are in lang/*.json, or in a page file for text used on one page only: __('pages/home.key').
            preg_match_all("/(?:__|@lang|#\\[Title)\\(\\s*'((?:[^'\\\\]|\\\\.)*)'/", File::get($file->getPathname()), $matches);

            return array_map(stripslashes(...), $matches[1]);
        })
        ->unique();

    $untranslated = $usedKeys
        ->reject(fn (string $key): bool => Lang::hasForLocale($key, 'fr_CA') && Lang::hasForLocale($key, 'en_CA'))
        ->values()
        ->all();

    expect($untranslated)->toBe([]);
});

test('the French and English message and page files list the same keys', function (string $file) {
    $french = require lang_path("fr_CA/{$file}");
    $english = require lang_path("en_CA/{$file}");

    expect(array_keys(Arr::dot($english)))->toEqualCanonicalizing(array_keys(Arr::dot($french)));
})->with(function (): array {
    // Datasets are built before the application boots, so the files are listed without lang_path().
    $englishDirectory = dirname(__DIR__, 2).'/lang/en_CA';
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($englishDirectory, FilesystemIterator::SKIP_DOTS));

    return collect(iterator_to_array($files))
        ->map(fn (SplFileInfo $file): string => str_replace('\\', '/', substr($file->getPathname(), strlen($englishDirectory) + 1)))
        ->sort()
        ->values()
        ->all();
});

test('French and English have the same message and page files', function () {
    $files = fn (string $locale): array => collect(File::allFiles(lang_path($locale)))
        ->map(fn (SplFileInfo $file): string => str_replace('\\', '/', $file->getRelativePathname()))
        ->sort()
        ->values()
        ->all();

    expect($files('en_CA'))->toBe($files('fr_CA'));
});
