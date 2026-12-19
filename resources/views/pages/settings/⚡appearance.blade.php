<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('pages/settings/appearance.titleLabel')] class extends Component {
    //
}; ?>

<section class="w-full">
    <x-settings-heading />

    <flux:heading level="2" class="sr-only">{{ __('pages/settings/appearance.titleLabel') }}</flux:heading>

    <x-pages::settings.layout :heading="__('appearanceLabel')" :subheading="__('pages/settings/appearance.descriptionLabel')">
        <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
            <flux:radio value="light" icon="sun">{{ __('pages/settings/appearance.lightLabel') }}</flux:radio>
            <flux:radio value="dark" icon="moon">{{ __('pages/settings/appearance.darkLabel') }}</flux:radio>
            <flux:radio value="system" icon="computer-desktop">{{ __('pages/settings/appearance.systemLabel') }}</flux:radio>
        </flux:radio.group>
    </x-pages::settings.layout>
</section>
