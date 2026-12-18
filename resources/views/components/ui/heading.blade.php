{{--
    Serif heading in the brand sizes (docs/features/01-design-system.md, §3.5).
    - level: 1–4, the heading's rank (<h1>–<h4>); keep the page's heading order.
    - underline: none, "line" (short dark-red rule, as on the flyer) or "brush" (sage brush stroke, as on
      "About Our Ministry").
--}}
@props([
    'level' => 2,
    'underline' => null,
])

@php
    $sizeClasses = match ((int) $level) {
        1 => 'text-4xl sm:text-5xl',
        2 => 'text-3xl sm:text-4xl',
        3 => 'text-2xl',
        4 => 'text-xl',
        default => throw new InvalidArgumentException("Unsupported heading level [{$level}]."),
    };
    $tag = 'h'.(int) $level;
@endphp

<{{ $tag }} {{ $attributes->class("font-serif font-semibold leading-tight text-ink text-balance {$sizeClasses}") }}>
    @if ($underline === 'brush')
        <x-ui.brush-underline>{{ $slot }}</x-ui.brush-underline>
    @else
        {{ $slot }}
    @endif
    @if ($underline === 'line')
        <span class="mt-3 block h-0.5 w-12 bg-brick" aria-hidden="true"></span>
    @endif
</{{ $tag }}>
