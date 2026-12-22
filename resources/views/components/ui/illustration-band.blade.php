{{--
    Full-width band with the watercolour illustration of Sherbrooke, currently its winter version
    (docs/features/01-design-system.md, §12).
    Its soft transparent edges already blend into the paper, so no extra fade is added.
    Served as WebP in three widths; the browser picks the one that fits the screen.
    - loading: "eager" when the band is at the top of the page (the homepage hero), "lazy" further down. An eager band
      is also fetched first, before other images (fetchpriority), as the largest picture on screen when the page opens.
--}}
@props([
    'loading' => 'lazy',
])

<figure {{ $attributes->class('w-full') }}>
    <img
        src="{{ asset('images/sherbrooke-illustration-winter-1400.webp') }}"
        srcset="{{ asset('images/sherbrooke-illustration-winter-800.webp') }} 800w, {{ asset('images/sherbrooke-illustration-winter-1400.webp') }} 1400w, {{ asset('images/sherbrooke-illustration-winter-1672.webp') }} 1672w"
        sizes="100vw"
        width="1672"
        height="673"
        loading="{{ $loading }}"
        @if ($loading === 'eager') fetchpriority="high" @endif
        decoding="async"
        alt="{{ __('sherbrookeIllustrationAltLabel') }}"
        class="mx-auto h-auto w-full max-w-[1672px]"
    >
</figure>
