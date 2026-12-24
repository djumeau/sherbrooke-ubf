<x-mail::message>
# {{ __('permissionEmailHeadingLabel', ['name' => $person->name]) }}

{{ __('permissionEmailIntroductionLabel', ['siteTitle' => __('siteTitle')]) }}

<x-mail::button :url="$answerUrl">
{{ __('permissionEmailButtonLabel') }}
</x-mail::button>

{{ __('permissionEmailWithdrawLabel') }}

{{ __('regardsLabel') }}<br>
{{ __('siteTitle') }}
</x-mail::message>
