{{-- Bilingual, French first. The visitor's own message is shown once, as they wrote it. --}}
<x-mail::message>
@foreach (\App\Support\Locales::supported() as $locale)
@unless ($loop->first)
<hr>

@endunless
# {{ __('newInquiryLabel', [], $locale) }}

**{{ __('nameLabel', [], $locale) }}:** {{ $inquiry->name }}<br>
**{{ __('emailLabel', [], $locale) }}:** {{ $inquiry->email }}<br>
**{{ __('categoryLabel', [], $locale) }}:** {{ $inquiry->category->label($locale) }}
@if ($inquiry->wants_account)
<br>**{{ __('accountRequestLabel', [], $locale) }}:** {{ __('wantsAccountYesLabel', [], $locale) }}
@endif

@if ($loop->first)
<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

@endif
{{ __('replyFromDashboardLabel', [], $locale) }}

<x-mail::button :url="\App\Support\Locales::routeUrl('dashboard', \App\Support\Locales::segmentForLocale($locale))">
{{ __('openDashboardLabel', [], $locale) }}
</x-mail::button>

@endforeach
</x-mail::message>
