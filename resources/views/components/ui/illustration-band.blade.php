{{--
    Full-width band with the watercolour illustration of Sherbrooke (docs/features/01-design-system.md, §12).
    Its soft transparent edges already blend into the paper, so no extra fade is added.
    Served as WebP in three widths; the browser picks the one that fits the screen.
    - loading: "eager" when the band is at the top of the page (the homepage hero), "lazy" further down.
--}}
@props([
    'loading' => 'lazy',
])

<figure {{ $attributes->class('w-full') }}>
    <img
        src="{{ asset('images/sherbrooke-illustration-1400.webp') }}"
        srcset="{{ asset('images/sherbrooke-illustration-800.webp') }} 800w, {{ asset('images/sherbrooke-illustration-1400.webp') }} 1400w, {{ asset('images/sherbrooke-illustration-2089.webp') }} 2089w"
        sizes="100vw"
        width="2089"
        height="753"
        loading="{{ $loading }}"
        decoding="async"
        alt="{{ __('sherbrookeIllustrationAltLabel') }}"
        class="mx-auto h-auto w-full max-w-[2089px]"
    >
</figure>
