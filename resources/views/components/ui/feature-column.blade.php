{{--
    One column of <x-ui.feature-columns>: a thin sage line icon, a heading and a short text.
    - icon: a Heroicons name for Flux (e.g. "book-open", "user-group"), or pass an <x-slot:icon> such as
      <x-ui.icon-sprout />. Icons are decoration (light sage), hidden from screen readers.
    - title: the column heading.
    - headingLevel: rank of the heading, to fit the page's heading order.
--}}
@props([
    'icon' => null,
    'title',
    'headingLevel' => 3,
])

<div {{ $attributes->class('flex flex-col items-center gap-3 px-6 py-8 text-center') }}>
    <div class="text-sage [&_svg]:size-12" aria-hidden="true">
        @isset($icon)
            @if ($icon instanceof \Illuminate\View\ComponentSlot)
                {{ $icon }}
            @else
                <flux:icon :name="$icon" variant="outline" class="size-12 stroke-[1.25]" />
            @endif
        @endisset
    </div>
    <x-ui.heading :level="$headingLevel" class="text-xl!">{{ $title }}</x-ui.heading>
    <div class="text-muted">{{ $slot }}</div>
</div>
