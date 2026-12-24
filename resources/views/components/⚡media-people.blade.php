<?php

use App\Actions\RequestMediaPermission;
use App\Enums\MediaPermission;
use App\Models\MediaItem;
use App\Models\MediaPerson;
use App\Support\Locales;
use Flux\Flux;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/*
 * The dialog that tags the people of a gallery element, by name and email address, and follows their permission to use
 * it publicly: asked by email, or recorded by hand. Leaders and Admins only (manage-media).
 * See docs/features/05-media-library.md.
 */
new class extends Component {
    #[Locked]
    public int $itemId;

    public string $personName = '';

    public string $personEmail = '';

    public string $personLocale = 'fr_CA';

    public function mount(): void
    {
        Gate::authorize('manage-media');

        $this->personLocale = app()->getLocale();
    }

    public function close(): void
    {
        $this->dispatch('media-people-closed');
    }

    public function addPerson(): void
    {
        Gate::authorize('manage-media');

        $this->personEmail = Str::lower(trim($this->personEmail));

        $validated = $this->validate([
            'personName' => ['required', 'string', 'max:255'],
            'personEmail' => ['required', 'string', 'email', 'max:255', Rule::unique(MediaPerson::class, 'email')->where('media_item_id', $this->itemId)],
            'personLocale' => ['required', Rule::in(Locales::supported())],
        ], ['personEmail.unique' => __('pages/gallery/category.personTaggedLabel')]);

        MediaItem::findOrFail($this->itemId)->people()->create([
            'name' => trim($validated['personName']),
            'email' => $validated['personEmail'],
            'locale' => $validated['personLocale'],
        ]);

        $this->reset('personName', 'personEmail');
    }

    public function sendRequest(int $personId, RequestMediaPermission $requestPermission): void
    {
        Gate::authorize('manage-media');

        $person = $this->person($personId);

        $requestPermission->send($person)
            ? Flux::toast(variant: 'success', text: __('pages/gallery/category.requestSentLabel', ['email' => $person->email]))
            : Flux::toast(variant: 'danger', text: __('pages/gallery/category.requestFailedLabel', ['email' => $person->email]));
    }

    /**
     * For an answer given in person or on paper; "pending" clears one recorded by mistake.
     */
    public function recordAnswer(int $personId, string $permission): void
    {
        Gate::authorize('manage-media');

        $this->person($personId)->answer(MediaPermission::from($permission), byHand: true);
    }

    public function removePerson(int $personId): void
    {
        Gate::authorize('manage-media');

        $this->person($personId)->delete();
    }

    private function person(int $personId): MediaPerson
    {
        return MediaPerson::query()->where('media_item_id', $this->itemId)->findOrFail($personId);
    }

    /**
     * @return array{item: MediaItem, languages: array<string, string>}
     */
    public function with(): array
    {
        return [
            'item' => MediaItem::with(['people' => fn ($people) => $people->orderBy('name')->orderBy('id')])->findOrFail($this->itemId),
            // Each language named in its own language, as in the language switch.
            'languages' => collect(Locales::supported())
                ->mapWithKeys(fn (string $locale): array => [$locale => Str::ucfirst(Locale::getDisplayLanguage($locale, $locale) ?: $locale)])
                ->all(),
        ];
    }
}; ?>

<div>
    <x-gallery-modal open="true" close="close" labelledby="people-modal-heading">
        <div class="flex items-start justify-between gap-4">
            <div>
                <flux:heading size="lg" level="2" id="people-modal-heading">{{ __('pages/gallery/category.peopleLabel') }}</flux:heading>
                <flux:text class="mt-2">{{ __('pages/gallery/category.peopleDescriptionLabel') }}</flux:text>
            </div>
            <flux:button variant="ghost" size="sm" icon="x-mark" wire:click="close" :aria-label="__('closeLabel')" />
        </div>

        <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->textInPageLanguage('alt') }}" class="mt-4 max-h-48 rounded-lg">

        @if ($item->people->isNotEmpty())
            <ul class="mt-6 flex flex-col gap-4">
                @foreach ($item->people as $person)
                    <li wire:key="person-{{ $person->id }}" class="flex flex-col gap-3 rounded-lg border border-line p-4 dark:border-zinc-700" data-test="person">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold">{{ $person->name }}</p>
                                <flux:text>{{ $person->email }}</flux:text>
                            </div>
                            <flux:badge size="sm" :color="$person->permission->color()">{{ $person->permission->label() }}</flux:badge>
                        </div>
                        <flux:text size="sm">
                            @if ($person->answered_at)
                                @if ($person->recorded_by_hand)
                                    {{ __('pages/gallery/category.answeredByHandLabel', ['date' => $person->answered_at->timezone('America/Toronto')->isoFormat('lll')]) }}
                                @else
                                    {{ __('pages/gallery/category.answeredByLinkLabel', ['date' => $person->answered_at->timezone('America/Toronto')->isoFormat('lll')]) }}
                                @endif
                            @elseif ($person->requested_at)
                                {{ __('pages/gallery/category.requestedOnLabel', ['date' => $person->requested_at->timezone('America/Toronto')->isoFormat('lll')]) }}
                            @else
                                {{ __('pages/gallery/category.notRequestedLabel') }}
                            @endif
                        </flux:text>
                        <div class="flex flex-wrap gap-2">
                            @if ($person->permission === MediaPermission::Pending)
                                <flux:button size="sm" variant="primary" icon="envelope" wire:key="person-{{ $person->id }}-send" wire:click="sendRequest({{ $person->id }})" data-test="send-request">{{ __('pages/gallery/category.sendRequestLabel') }}</flux:button>
                                <flux:button size="sm" icon="check" wire:key="person-{{ $person->id }}-granted" wire:click="recordAnswer({{ $person->id }}, 'granted')">{{ __('pages/gallery/category.markGrantedLabel') }}</flux:button>
                                <flux:button size="sm" icon="x-mark" wire:key="person-{{ $person->id }}-refused" wire:click="recordAnswer({{ $person->id }}, 'refused')">{{ __('pages/gallery/category.markRefusedLabel') }}</flux:button>
                            @elseif ($person->permission === MediaPermission::Granted)
                                {{-- Someone who withdraws their permission in person or by email. --}}
                                <flux:button size="sm" icon="x-mark" wire:key="person-{{ $person->id }}-refused" wire:click="recordAnswer({{ $person->id }}, 'refused')">{{ __('pages/gallery/category.markRefusedLabel') }}</flux:button>
                            @endif
                            @if ($person->permission !== MediaPermission::Pending && $person->recorded_by_hand)
                                <flux:button size="sm" icon="arrow-uturn-left" wire:key="person-{{ $person->id }}-pending" wire:click="recordAnswer({{ $person->id }}, 'pending')">{{ __('pages/gallery/category.markPendingLabel') }}</flux:button>
                            @endif
                            <flux:button size="sm" variant="danger" icon="trash" wire:key="person-{{ $person->id }}-remove" wire:click="removePerson({{ $person->id }})" wire:confirm="{{ __('pages/gallery/category.confirmRemovePersonLabel', ['name' => $person->name]) }}">{{ __('deleteLabel') }}</flux:button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <form wire:submit="addPerson" class="mt-6 flex flex-col gap-4" data-test="person-form">
            <flux:input wire:model="personName" :label="__('nameLabel')" required />
            <flux:input wire:model="personEmail" :label="__('emailLabel')" type="email" required />
            <flux:select wire:model="personLocale" :label="__('pages/gallery/category.requestLanguageLabel')">
                @foreach ($languages as $locale => $languageName)
                    <flux:select.option :value="$locale" wire:key="language-{{ $locale }}">{{ $languageName }}</flux:select.option>
                @endforeach
            </flux:select>
            <div class="flex justify-end gap-2">
                <flux:button variant="ghost" wire:click="close">{{ __('closeLabel') }}</flux:button>
                <flux:button type="submit" icon="user-plus" data-test="add-person">{{ __('pages/gallery/category.addPersonLabel') }}</flux:button>
            </div>
        </form>
    </x-gallery-modal>
</div>
