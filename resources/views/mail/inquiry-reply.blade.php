<x-mail::message>
{!! nl2br(e($reply)) !!}

{{ __('regardsLabel') }}<br>
{{ __('siteTitle') }}

<x-mail::panel>
**{{ __('yourMessageLabel') }}**<br>
{!! nl2br(e($inquiry->message)) !!}
</x-mail::panel>
</x-mail::message>
