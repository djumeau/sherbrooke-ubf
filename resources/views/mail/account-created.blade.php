<x-mail::message>
# {{ __('accountCreatedHeadingLabel', ['name' => $user->name]) }}

{{ __('accountCreatedIntroductionLabel', ['siteTitle' => __('siteTitle')]) }}

<x-mail::button :url="$setPasswordUrl">
{{ __('choosePasswordButtonLabel') }}
</x-mail::button>

{{ __('choosePasswordExpiryLabel', ['count' => $expiresInMinutes]) }}

{{ __('regardsLabel') }}<br>
{{ __('siteTitle') }}
</x-mail::message>
