{{-- Bilingual, French first: each language has its own button, to the permission page in that language. --}}
<x-mail::message>
@foreach (\App\Support\Locales::supported() as $locale)
@unless ($loop->first)
<hr>

@endunless
# {{ __('permissionEmailHeadingLabel', ['name' => $person->name], $locale) }}

{{ __('permissionEmailIntroductionLabel', ['siteTitle' => __('siteTitle', [], $locale)], $locale) }}

<x-mail::button :url="$answerUrls[$locale]">
{{ __('permissionEmailButtonLabel', [], $locale) }}
</x-mail::button>

{{ __('permissionEmailWithdrawLabel', [], $locale) }}

{{ __('regardsLabel', [], $locale) }}<br>
{{ __('siteTitle', [], $locale) }}

@endforeach
</x-mail::message>
