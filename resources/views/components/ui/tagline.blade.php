{{--
    Short brush-script phrase in sage, e.g. "A Bible-Centered Ministry" (docs/features/01-design-system.md, §5).
    Short phrases only: never body text or navigation. Always one line: on phones the size shrinks with the
    screen width so the longer French phrase fits ("Un ministère centré sur la Bible").
--}}
<p {{ $attributes->class('whitespace-nowrap font-script text-[clamp(1.25rem,6.5vw,2.25rem)] leading-snug text-primary-ink') }}>{{ $slot }}</p>
