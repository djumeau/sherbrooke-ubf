{{--
    Bilingual tags in a media gallery form, for a Livewire component that extends App\Livewire\ComponentWithMediaTags.
    - tags: every tag of the gallery (App\Models\MediaTag).
--}}
@props([
    'tags',
])

<fieldset {{ $attributes->class('flex flex-col gap-3') }} data-test="tag-picker">
    <legend class="mb-2 text-sm font-medium">{{ __('tagsLabel') }}</legend>
    @if ($tags->isNotEmpty())
        <div class="flex flex-wrap gap-4">
            @foreach ($tags as $tag)
                <flux:checkbox wire:model="tagIds" :value="(string) $tag->id" :label="$tag->textInPageLanguage('name')" wire:key="pick-tag-{{ $tag->id }}" />
            @endforeach
        </div>
    @endif
    {{-- Enter adds the tag instead of saving the whole form. --}}
    <div class="flex flex-wrap items-end gap-3" x-on:keydown.enter.prevent="$wire.addTag()">
        <flux:input wire:model="nameFr" :label="__('newTagInFrenchLabel')" lang="fr" placeholder="CBU" class="max-w-44" />
        <flux:input wire:model="nameEn" :label="__('newTagInEnglishLabel')" lang="en" placeholder="UBF" class="max-w-44" />
        <flux:button icon="plus" wire:click="addTag" data-test="add-tag">{{ __('addTagLabel') }}</flux:button>
    </div>
</fieldset>
