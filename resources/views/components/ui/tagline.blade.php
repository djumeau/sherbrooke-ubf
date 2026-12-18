{{--
    Short brush-script phrase in sage, e.g. "A Bible-Centered Ministry" (docs/features/01-design-system.md, §5).
    Short phrases only: never body text or navigation.
--}}
<p {{ $attributes->class('font-script text-3xl leading-snug text-primary-ink sm:text-4xl') }}>{{ $slot }}</p>
