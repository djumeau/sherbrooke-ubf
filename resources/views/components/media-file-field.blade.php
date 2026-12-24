{{--
    A file field of the gallery's media form, inside a Livewire component. It is the browser's own file field: it is in
    the visitor's language and works with a keyboard.
    - name: the component's property that receives the file.
    - label: the field's label.
    - accept: the file types the browser offers, as in the HTML attribute.
--}}
@props([
    'name',
    'label',
    'accept',
])

<div {{ $attributes->class('flex flex-col gap-2') }}>
    <label for="media-{{ $name }}" class="text-sm font-medium">{{ $label }}</label>
    <input
        id="media-{{ $name }}"
        type="file"
        wire:model="{{ $name }}"
        accept="{{ $accept }}"
        aria-describedby="media-{{ $name }}-status"
        class="rounded-lg border border-line-strong p-2 text-sm file:me-3 file:rounded-md file:border-0 file:bg-accent file:px-3 file:py-1.5 file:text-accent-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent dark:border-zinc-500"
    >
    <div id="media-{{ $name }}-status" role="status">
        <flux:text size="sm" wire:loading wire:target="{{ $name }}">{{ __('pages/gallery/category.uploadingLabel') }}</flux:text>
        <flux:error :name="$name" />
    </div>
</div>
