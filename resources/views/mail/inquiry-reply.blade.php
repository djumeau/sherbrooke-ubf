{{-- The Admin's reply is shown as written; the rest is bilingual, French first. --}}
<x-mail::message>
{!! nl2br(e($reply)) !!}

@foreach (\App\Support\Locales::supported() as $locale)
{{ __('regardsLabel', [], $locale) }}<br>
{{ __('siteTitle', [], $locale) }}

@endforeach
<x-mail::panel>
**{{ \App\Support\Locales::inEachLanguage(fn (string $locale): string => __('yourMessageLabel', [], $locale)) }}**<br>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>
</x-mail::message>
