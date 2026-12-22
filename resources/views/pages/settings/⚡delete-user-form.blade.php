<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="mt-10 space-y-6">
    <div class="relative mb-5">
        <flux:heading>{{ __('pages/settings/profile.deleteAccountLabel') }}</flux:heading>
        <flux:subheading>{{ __('pages/settings/profile.deleteAccountDescription') }}</flux:subheading>
    </div>

    {{-- The site's only active Admin can't delete their account: no one would be left to manage the site. --}}
    @if (auth()->user()->isOnlyAdmin())
        <flux:callout variant="warning" icon="exclamation-triangle" :heading="__('pages/settings/profile.onlyAdminLabel')" data-test="only-admin" />
    @else
        <flux:modal.trigger name="confirm-user-deletion">
            <flux:button variant="danger" data-test="delete-user-button">
                {{ __('pages/settings/profile.deleteAccountLabel') }}
            </flux:button>
        </flux:modal.trigger>

        <livewire:pages::settings.delete-user-modal />
    @endif
</section>
