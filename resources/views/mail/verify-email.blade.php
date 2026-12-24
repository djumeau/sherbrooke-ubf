{{-- Email verification, bilingual, French first. The signed link is the same in both languages. --}}
<x-mail::message>
@foreach (\App\Support\Locales::supported() as $locale)
@unless ($loop->first)
<hr>

@endunless
# {{ __('emailGreetingLabel', [], $locale) }}

{{ __('verifyEmailInstructionsLabel', [], $locale) }}

<x-mail::button :url="$verificationUrl">
{{ __('verifyEmailButtonLabel', [], $locale) }}
</x-mail::button>

{{ __('noActionRequiredLabel', [], $locale) }}

{{ __('emailSignOffLabel', [], $locale) }}<br>
{{ __('siteTitle', [], $locale) }}

@endforeach
<x-slot:subcopy>
@foreach (\App\Support\Locales::supported() as $locale)
{{ __('emailButtonHelpLabel', ['actionText' => __('verifyEmailButtonLabel', [], $locale)], $locale) }} <span class="break-all">[{{ $verificationUrl }}]({{ $verificationUrl }})</span>

@endforeach
</x-slot:subcopy>
</x-mail::message>
