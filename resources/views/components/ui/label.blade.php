{{--
    Letter-spaced small-capitals line with dot separators, e.g. "WORSHIP • DISCIPLESHIP • COMMUNITY"
    (docs/features/01-design-system.md, §2). Capitals come from CSS, so accents stay (É, À).
    - items: the words, already translated.
    - highlight: the item to mark with the yellow highlighter, if any.
--}}
@props([
    'items' => [],
    'highlight' => null,
])

<p {{ $attributes->class('text-sm font-semibold uppercase tracking-label text-ink') }}>
    @foreach ($items as $item)
        @if (! $loop->first)
            <span class="mx-[0.4em] text-sage" aria-hidden="true">•</span>
        @endif
        @if ($item === $highlight)
            <x-ui.highlight>{{ $item }}</x-ui.highlight>
        @else
            <span>{{ $item }}</span>
        @endif
    @endforeach
</p>
