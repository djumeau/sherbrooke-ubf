{{--
    Yellow highlighter mark behind a word, as on "And MORE!" (docs/features/01-design-system.md, §2).
    Ink on the highlighter is 13.0:1.
--}}
<mark {{ $attributes->class('highlighter bg-transparent text-[inherit]') }}>{{ $slot }}</mark>
