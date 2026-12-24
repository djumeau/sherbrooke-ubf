{{--
    Dialog of the media gallery pages, inside a Livewire component; Escape or a click outside closes it.
    - open: a JavaScript expression that is true while the dialog is open, e.g. "$wire.editing".
    - close: the component's method that closes it.
    - labelledby: the id of the dialog's heading.
--}}
@props([
    'open',
    'close',
    'labelledby',
])

<div
    x-data
    x-show="{{ $open }}"
    x-cloak
    x-transition.opacity
    x-on:keydown.escape.window="({{ $open }}) && $wire.{{ $close }}()"
    x-on:click.self="$wire.{{ $close }}()"
    class="fixed inset-0 z-50 flex items-center justify-center bg-ink/60 p-4"
>
    <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $labelledby }}"
        x-trap.noscroll="{{ $open }}"
        {{ $attributes->class('max-h-full w-full max-w-2xl overflow-y-auto rounded-xl bg-surface p-6 shadow-xl dark:bg-zinc-800') }}
    >
        {{ $slot }}
    </div>
</div>
