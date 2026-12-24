{{-- Bilingual, French first: each language has its own button, to the set-password page in that language. --}}
<x-mail::message>
@foreach (\App\Support\Locales::supported() as $locale)
@unless ($loop->first)
<hr>

@endunless
# {{ __('accountCreatedHeadingLabel', ['name' => $user->name], $locale) }}

{{ __('accountCreatedIntroductionLabel', ['siteTitle' => __('siteTitle', [], $locale)], $locale) }}

<x-mail::button :url="$setPasswordUrls[$locale]">
{{ __('choosePasswordButtonLabel', [], $locale) }}
</x-mail::button>

{{ __('choosePasswordExpiryLabel', ['count' => $expiresInMinutes], $locale) }}

{{ __('regardsLabel', [], $locale) }}<br>
{{ __('siteTitle', [], $locale) }}

@endforeach
</x-mail::message>
