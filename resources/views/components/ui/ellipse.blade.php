{{--
    Hand-drawn dark-red ellipse around a word or title, as around "SHERBROOKE UBF" on the homepage design
    (docs/features/01-design-system.md, §2). The stroke is decoration: screen readers read only the text.
--}}
<span {{ $attributes->class('relative inline-block px-[0.55em] py-[0.35em]') }}>
    <svg class="pointer-events-none absolute inset-0 size-full overflow-visible text-brick" viewBox="0 0 200 100" preserveAspectRatio="none" fill="none" aria-hidden="true" focusable="false">
        {{-- One loose loop that overshoots where it starts, like a pen stroke. --}}
        <path d="M118 6C64 2 10 18 6 50c-4 30 52 46 106 44 52-2 86-20 82-46C190 20 146 4 92 8 70 10 48 16 34 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" vector-effect="non-scaling-stroke" />
    </svg>
    <span class="relative">{{ $slot }}</span>
</span>
