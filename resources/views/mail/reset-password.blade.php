{{-- Password reset, bilingual, French first: each language has its own button, to the reset page in that language. --}}
<x-mail::message>
@foreach (\App\Support\Locales::supported() as $locale)
@unless ($loop->first)
<hr>

@endunless
# {{ __('emailGreetingLabel', [], $locale) }}

{{ __('resetRequestReceivedLabel', [], $locale) }}

<x-mail::button :url="$resetUrls[$locale]">
{{ __('resetPasswordButtonLabel', [], $locale) }}
</x-mail::button>

{{ __('resetLinkExpiryLabel', ['count' => $expiresInMinutes], $locale) }}

{{ __('noResetRequestedLabel', [], $locale) }}

{{ __('emailSignOffLabel', [], $locale) }}<br>
{{ __('siteTitle', [], $locale) }}

@endforeach
<x-slot:subcopy>
@foreach (\App\Support\Locales::supported() as $locale)
{{ __('emailButtonHelpLabel', ['actionText' => __('resetPasswordButtonLabel', [], $locale)], $locale) }} <span class="break-all">[{{ $resetUrls[$locale] }}]({{ $resetUrls[$locale] }})</span>

@endforeach
</x-slot:subcopy>
</x-mail::message>
