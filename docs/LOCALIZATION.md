# Localization

How the site handles French and English. Back to the [README](../README.md).

The site is in Canadian French (`fr_CA`, the default) and Canadian English (`en_CA`). The list of supported languages lives in one place: `supported_locales` in [config/app.php](../config/app.php), keyed by URL segment (`fr`, `en`).

## Addresses

Every page has its language at the start of its address: `/fr/login`, `/en/login`, `/fr/dashboard`.

- `/` goes to `/fr`.
- An address without a language segment, such as `/login`, goes to the same page in the visitor's last language (French for a first visit). If no such page exists, it returns 404.
- An unsupported segment, such as `/de/login`, returns 404.
- A few addresses have no language segment: `/up`, `/.well-known/passkey-endpoints` and Livewire's background requests (`/livewire/...`). They use the visitor's last language.

[App\Http\Middleware\SetLocale](../app/Http/Middleware/SetLocale.php) applies the language on every request: interface text, dates and number formatting. It also makes `route()` add the current language, so links never need to pass it:

```blade
<a href="{{ route('dashboard') }}">…</a>          {{-- /fr/dashboard on a French page --}}
<a href="{{ route('dashboard', ['locale' => 'en']) }}">…</a>  {{-- always English --}}
```

Fortify's pages (login, registration, password reset) get the same prefix from `'prefix' => '{locale}'` in [config/fortify.php](../config/fortify.php).

## Adding a page

Put its route inside the `Route::prefix('{locale}')` group in [routes/web.php](../routes/web.php). Nothing else is needed for the address to work in both languages.

### Addresses in each language's words

Most addresses use the same word in both languages (`/fr/contact`, `/en/contact`). When a page needs a word of its own in each language, such as the privacy policy (`/fr/confidentialite`, `/en/privacy`), it is a **localized slug**:

1. List its words in `localized_slugs` in [config/app.php](../config/app.php), keyed by a name and by URL segment, without accents (they keep addresses plain): `'privacy' => ['fr' => 'confidentialite', 'en' => 'privacy']`.
2. Give its route the parameter `{nameSlug}`, limited to those words:
   ```php
   Route::view('{privacySlug}', 'pages.privacy.index')
       ->where('privacySlug', Locales::slugPattern('privacy'))
       ->name('privacy');
   ```

`route('privacy')` then gives the word of the current language, like the language segment. The language switch, the hreflang links and the sitemap give each language its own word (`App\Support\Locales::urlForSegment()` and `routeUrl()`), and an address with the other language's word (`/fr/privacy`) redirects permanently to the right one ([SetLocale](../app/Http/Middleware/SetLocale.php)).

## Adding interface text

Keys are camelCase, one to four words, with no spaces. For a short label, the key is the label (`upcomingEvents`); for a sentence or a paragraph, name what the text is (`ministryIntroduction`, `loginDescription`). Each key goes in one of two places, always in **both** languages, with the full text as the value:

1. **Text used on one page only** goes in that page's file, which mirrors the page's folder in `resources/views/pages`: the homepage's text is in `lang/fr_CA/pages/home.php` and `lang/en_CA/pages/home.php`, the login page's in `lang/*/pages/auth/login.php`. Use it with the file's path: `{{ __('pages/home.ministryIntroductionLabel') }}`, `#[Title('pages/settings/profile.titleLabel')]`. Dialogs and sections that belong to one page use that page's file (the delete-account dialog uses `pages/settings/profile.php`). Keys in a page file don't repeat the page name and end in `Label` (`titleLabel`, `headingLabel`, `rememberMeLabel`), except a short text that explains a label, which ends in `Description` (`bibleStudyDescription`, `deleteAccountDescription`).
   ```php
   // lang/fr_CA/pages/home.php
   'ministryIntroductionLabel' => 'La Communion biblique universitaire (CBU) est…',
   ```
2. **Text used on several pages**, or by a shared component, a layout or an email template, goes in [lang/fr_CA.json](../lang/fr_CA.json) and [lang/en_CA.json](../lang/en_CA.json) (each kept in alphabetical order), without a prefix and with the same `Label` ending (except `siteTitle`, the site's name, and `timeFormat`, which holds a time format rather than text): `{{ __('seeWhatWeDoLabel') }}`, `"seeWhatWeDoLabel": "Voir nos activités"`. When text from a page file starts being used on a second page, move it to the JSON files.

Exception: Laravel and its packages (Fortify, passkeys) look some messages up by their full English text. Where the package offers a hook, the site replaces the message instead: the emails (`toMailUsing` in `App\Providers\AppServiceProvider`) the wrong-password message on the confirm-password page (`App\Http\Responses\FailedPasswordConfirmationResponse`, `passwordIncorrectLabel`) and the wrong-code messages on the two-factor sign-in page (`App\Http\Responses\FailedTwoFactorLoginResponse`, `authenticationCodeInvalidLabel`, `recoveryCodeInvalidLabel`); the two-factor setup dialog catches Fortify's error and shows `authenticationCodeInvalidLabel`; and the passkey errors are swapped for `unableRegisterPasskeyLabel`, `unableVerifyPasskeyLabel`, `passkeyRegistrationExpiredLabel`, `passkeyVerificationExpiredLabel`, `passkeyNotRecognizedLabel`, `unableRegisterThisPasskeyLabel`, `unableSignInAccountLabel` and `invalidCredentialFormatLabel` by `App\Support\PasskeyMessages` (registered as an exception map in `bootstrap/app.php`), which matches the package's English text (add other passkey errors to its `KEYS` list to rename them). Password-rule messages come from `lang/*/validation.php`, not the JSON files. When a package message has no hook, keep its key exactly as the package writes it in the JSON files, or the message loses its translation.

French is the fallback language, so a string missing in English would show **in French** on English pages. The tests in [tests/Feature/LocalizationTest.php](../tests/Feature/LocalizationTest.php) fail when a key used in `app/` or `resources/views/` is missing in either language, when the two JSON files or two matching page files list different keys, or when a page file exists in only one language.

Times of day use one translatable format, so French shows `9h00` and English `9:00 AM`: `$time->isoFormat(__('timeFormat'))` (`"timeFormat": "H[h]mm"` in `fr_CA.json`, `"h:mm A"` in `en_CA.json`). Use it for every time shown on the site.

Every email is bilingual, French first, whatever page it was requested from (owner, 2026-12-24). The subject, the sender name, the header and the footer give both languages (`App\Support\Locales::inEachLanguage()`, e.g. "CBU Sherbrooke / Sherbrooke UBF"). In the body, each language has its own section, separated by a line, with its own button to the page in that language: the templates in `resources/views/mail` loop over `Locales::supported()` and pass the locale to `__()`. The layout is published in `resources/views/vendor/mail`. The password-reset and verification emails are built in `App\Providers\AppServiceProvider`, with the templates `mail.reset-password` and `mail.verify-email`. Text the visitor or an Admin wrote (an inquiry, a reply) is shown once, as written.

Laravel's own messages (validation errors, login errors, password reset, pagination) are in `lang/fr_CA/*.php` and `lang/en_CA/*.php`; keep both sets of files in step the same way. Form field names used in validation messages are in the `attributes` list at the end of each `validation.php`.

Ministry, theological and event content is not translated automatically: each translation is reviewed before it is published.

## Language switch and missing translations

- `<x-language-switch />` links to the current page in the other language.
- `<x-untranslated-notice />` tells a visitor that a page is not yet available in their language. Content features show it when a page exists in only one language, together with the version that exists.
