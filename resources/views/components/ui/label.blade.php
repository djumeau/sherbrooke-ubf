{{--
    Letter-spaced small-capitals line with dot separators, e.g. "WORSHIP • DISCIPLESHIP • COMMUNITY"
    (docs/features/01-design-system.md, §2). Capitals come from CSS, so accents stay (É, À).
    - items: the words, already translated. A word too long for phones can be given as
      ['label' => 'Formation des disciples', 'short' => 'Formation']: phones show the short form,
      screens from 640 px the full one.
    - highlight: the item (its full label) to mark with the yellow highlighter, if any.
    Always one line: on phones the size and letter spacing shrink with the screen width so three words fit.
--}}
@props([
    'items' => [],
    'highlight' => null,
])

<p {{ $attributes->class('whitespace-nowrap text-[clamp(0.625rem,3.2vw,0.875rem)] font-semibold uppercase tracking-[0.15em] text-ink sm:tracking-label') }}>
    @foreach ($items as $item)
        @php
            $label = is_array($item) ? $item['label'] : $item;
            $shortLabel = is_array($item) ? ($item['short'] ?? $label) : $label;
            $words = $shortLabel === $label
                ? e($label)
                : '<span class="sm:hidden">'.e($shortLabel).'</span><span class="hidden sm:inline">'.e($label).'</span>';
        @endphp
        @if (! $loop->first)
            <span class="mx-[0.4em] text-sage" aria-hidden="true">•</span>
        @endif
        @if ($label === $highlight)
            <x-ui.highlight>{!! $words !!}</x-ui.highlight>
        @else
            <span>{!! $words !!}</span>
        @endif
    @endforeach
</p>
