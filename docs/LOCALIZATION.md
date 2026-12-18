# Localization

How the site handles French and English. Back to the [README](../README.md).

The site is in Canadian French (`fr_CA`, the default) and Canadian English (`en_CA`). The list of supported languages lives in one place: `supported_locales` in [config/app.php](../config/app.php), keyed by URL segment (`fr`, `en`).

## Addresses

Every page has its language at the start of its address: `/fr/login`, `/en/login`, `/fr/dashboard`.

- `/` goes to `/fr`.
- An address without a language segment, such as `/login`, goes to the same page in the visitor's last language (French for a first visit). If no such page exists, it returns 404.
- An unsupported segment, such as `/de/login`, returns 404.
- A few addresses have no language segment: `/up`, `/.well-known/passkey-endpoints`, Livewire's background requests (`/livewire/...`) and the maintenance routes (`/clear-all`, `/migration-status`, `/run-migrations`). They use the visitor's last language.

[App\Http\Middleware\SetLocale](../app/Http/Middleware/SetLocale.php) applies the language on every request: interface text, dates and number formatting. It also makes `route()` add the current language, so links never need to pass it:

```blade
<a href="{{ route('dashboard') }}">…</a>          {{-- /fr/dashboard on a French page --}}
<a href="{{ route('dashboard', ['locale' => 'en']) }}">…</a>  {{-- always English --}}
```

Fortify's pages (login, registration, password reset) get the same prefix from `'prefix' => '{locale}'` in [config/fortify.php](../config/fortify.php).

## Adding a page

Put its route inside the `Route::prefix('{locale}')` group in [routes/web.php](../routes/web.php). Nothing else is needed for the address to work in both languages.

## Adding interface text

1. Write the English text in the view with `__()`: `{{ __('Upcoming events') }}`.
2. Add the string to **both** files (each kept in alphabetical order):
   - [lang/fr_CA.json](../lang/fr_CA.json): `"Upcoming events": "Activités à venir"`
   - [lang/en_CA.json](../lang/en_CA.json): `"Upcoming events": "Upcoming events"`

French is the fallback language, so a string missing from `en_CA.json` would show **in French** on English pages. The tests in [tests/Feature/LocalizationTest.php](../tests/Feature/LocalizationTest.php) fail when a string used in `app/` or `resources/views/` has no French translation, or when the two files list different strings.

Times of day use one translatable format, so French shows `9h00` and English `9:00 AM`: `$time->isoFormat(__('h:mm A'))` (`"h:mm A": "H[h]mm"` in `fr_CA.json`). Use it for every time shown on the site.

Laravel's own messages (validation errors, login errors, password reset, pagination) are in `lang/fr_CA/*.php` and `lang/en_CA/*.php`; keep both sets of files in step the same way. Form field names used in validation messages are in the `attributes` list at the end of each `validation.php`.

Ministry, theological and event content is not translated automatically: each translation is reviewed before it is published.

## Language switch and missing translations

- `<x-language-switch />` links to the current page in the other language.
- `<x-untranslated-notice />` tells a visitor that a page is not yet available in their language. Content features show it when a page exists in only one language, together with the version that exists.
