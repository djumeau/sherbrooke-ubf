<x-mail::message>
# {{ __('newInquiryLabel') }}

**{{ __('nameLabel') }}:** {{ $inquiry->name }}<br>
**{{ __('emailLabel') }}:** {{ $inquiry->email }}<br>
**{{ __('categoryLabel') }}:** {{ $inquiry->category->label() }}
@if ($inquiry->wants_account)
<br>**{{ __('accountRequestLabel') }}:** {{ __('wantsAccountYesLabel') }}
@endif

<x-mail::panel>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>

{{ __('replyFromDashboardLabel') }}

<x-mail::button :url="route('dashboard')">
{{ __('openDashboardLabel') }}
</x-mail::button>
</x-mail::message>
