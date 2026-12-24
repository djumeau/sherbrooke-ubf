<?php

use App\Enums\MediaPermission;
use App\Enums\MediaType;
use App\Models\MediaPerson;
use Livewire\Attributes\Locked;
use Livewire\Component;

/*
 * A tagged person's answer to a permission request. The token in their link is their only key, so an unknown or
 * replaced one gives a 404. They can come back and change their answer. See docs/features/05-media-library.md.
 */
new class extends Component {
    #[Locked]
    public string $token;

    public function allow(): void
    {
        $this->person()->answer(MediaPermission::Granted, byHand: false);
    }

    public function refuse(): void
    {
        $this->person()->answer(MediaPermission::Refused, byHand: false);
    }

    private function person(): MediaPerson
    {
        return MediaPerson::findByToken($this->token) ?? abort(404);
    }

    /**
     * @return array{person: MediaPerson}
     */
    public function with(): array
    {
        return ['person' => $this->person()->load('item')];
    }
}; ?>

<div class="mt-8 flex flex-col gap-6">
    <x-ui.prose>
        <p>{{ __('pages/media-permission.introductionLabel', ['name' => $person->name, 'siteTitle' => __('siteTitle')]) }}</p>
    </x-ui.prose>

    <figure class="rounded-sm bg-surface p-3 shadow-paper">
        <img src="{{ $person->item->fileUrl() }}?permission={{ $token }}" alt="{{ $person->item->textInPageLanguage('alt') }}" class="mx-auto h-auto max-h-[32rem] max-w-full">
        <figcaption class="mt-3 text-sm text-muted">
            {{ __('mediaCreditLabel', ['name' => $person->item->credit]) }}
            @if ($person->item->video_url)
                · <x-ui.button variant="text" :href="$person->item->video_url" rel="noopener">{{ __('mediaWatchVideoLabel', ['provider' => $person->item->videoProvider()]) }}</x-ui.button>
            @elseif ($person->item->type === MediaType::Document)
                · <x-ui.button variant="text" :href="$person->item->documentUrl().'?permission='.$token">{{ __('mediaOpenDocumentLabel') }}</x-ui.button>
            @endif
        </figcaption>
    </figure>

    <div role="status" data-test="current-answer">
        @if ($person->permission === MediaPermission::Granted)
            <x-ui.alert type="success" role="note">{{ __('pages/media-permission.grantedLabel') }}</x-ui.alert>
        @elseif ($person->permission === MediaPermission::Refused)
            <x-ui.alert type="info" role="note">{{ __('pages/media-permission.refusedLabel') }}</x-ui.alert>
        @endif
    </div>

    <div class="flex flex-wrap gap-4">
        @if ($person->permission !== MediaPermission::Granted)
            <x-ui.button wire:click="allow" data-test="allow">{{ __('pages/media-permission.allowButtonLabel') }}</x-ui.button>
        @endif
        @if ($person->permission !== MediaPermission::Refused)
            <x-ui.button variant="secondary" wire:click="refuse" data-test="refuse">{{ __('pages/media-permission.refuseButtonLabel') }}</x-ui.button>
        @endif
    </div>

    <p class="text-sm text-muted">{{ __('pages/media-permission.withdrawLabel') }}</p>
</div>
