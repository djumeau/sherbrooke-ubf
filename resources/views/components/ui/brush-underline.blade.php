{{--
    Sage brush stroke under a word or heading, as under "About Our Ministry" (docs/features/01-design-system.md, §2).
    The stroke is decoration only (light sage, 2.6:1), so the text keeps its own colour.
--}}
<span {{ $attributes->class('relative inline-block pb-[0.35em]') }}>
    <span class="relative">{{ $slot }}</span>
    <svg class="pointer-events-none absolute inset-x-0 bottom-0 h-[0.3em] w-full text-sage" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        {{-- A filled stroke, thicker in the middle and tapering at both ends, slightly rising to the right. --}}
        <path d="M2 9C30 6 70 4 110 3.5c32-.4 60 0 86-1.5 2 .2 2.4 2 .4 2.6C170 7 132 7.6 100 8.4 66 9.2 34 10.6 4 11.4c-3 .1-4-2-2-2.4z" fill="currentColor" />
    </svg>
</span>
