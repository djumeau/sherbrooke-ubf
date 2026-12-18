{{--
    Brand button (docs/features/01-design-system.md, §3.5). A link when given an href, otherwise a <button>.
    - variant: primary (sage pill, white text), secondary (ink outline pill) or text (text link).
    - icon: a Font Awesome class shown before the label, e.g. "fa-regular fa-calendar".
    - arrow: show a trailing arrow, as on "View Full Calendar".
--}}
@props([
    'variant' => 'primary',
    'href' => null,
    'icon' => null,
    'arrow' => false,
    'type' => 'button',
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'rounded-full bg-primary px-6 py-3 text-white hover:bg-primary-hover',
        'secondary' => 'rounded-full border border-secondary px-6 py-3 text-secondary hover:bg-secondary hover:text-surface',
        'text' => 'rounded-sm text-primary-ink underline underline-offset-4 hover:text-ink',
        default => throw new InvalidArgumentException("Unknown button variant [{$variant}]."),
    };
    $classes = "inline-flex items-center justify-center gap-2 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink {$variantClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
@endif
    @if ($icon)
        <i class="{{ $icon }}" aria-hidden="true"></i>
    @endif
    <span>{{ $slot }}</span>
    @if ($arrow)
        <i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>
    @endif
@if ($href)
    </a>
@else
    </button>
@endif
