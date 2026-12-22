{{--
    The page shell every layout builds on, used as <x-layout> (App\View\Components\Layout): <html> in the
    page language, the shared <head>, and <body> with the toast messages and Flux's scripts.
    Attributes such as class go on <body>.

    Public pages pass :follows-appearance-setting="false": they always show the paper look, and only the
    account pages follow the Light / Dark / System setting (docs/features/01-design-system.md, §7).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <title>
            {{ $fullTitle() }}
        </title>

        @if ($noindex)
            <meta name="robots" content="noindex" />
        @else
            <link rel="canonical" href="{{ $canonicalUrl() }}" />
        @endif

        @if (filled($description))
            <meta name="description" content="{{ $metaDescription() }}" />

            @foreach ($alternateUrls() as $hreflang => $url)
                <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $url }}" />
            @endforeach

            <meta property="og:type" content="website" />
            <meta property="og:site_name" content="{{ __('siteTitle') }}" />
            <meta property="og:title" content="{{ $fullTitle() }}" />
            <meta property="og:description" content="{{ $metaDescription() }}" />
            <meta property="og:url" content="{{ $canonicalUrl() }}" />
            <meta property="og:locale" content="{{ app()->getLocale() }}" />
            @foreach (array_diff(\App\Support\Locales::supported(), [app()->getLocale()]) as $otherLocale)
                <meta property="og:locale:alternate" content="{{ $otherLocale }}" />
            @endforeach
            @php($sharePicture = $shareImage())
            <meta property="og:image" content="{{ $sharePicture['url'] }}" />
            @if ($sharePicture['width'] !== null)
                {{-- Lets Facebook show the picture from the first share, before it has fetched the image. --}}
                <meta property="og:image:width" content="{{ $sharePicture['width'] }}" />
                <meta property="og:image:height" content="{{ $sharePicture['height'] }}" />
            @endif
            @if ($sharePicture['alt'] !== null)
                <meta property="og:image:alt" content="{{ $sharePicture['alt'] }}" />
            @endif
            <meta name="twitter:card" content="summary_large_image" />
        @endif

        @if ($structuredDataJson() !== null)
            {{-- JSON-LD: what the page is about, for search engines; not shown on the page. --}}
            <script type="application/ld+json">{!! $structuredDataJson() !!}</script>
        @endif

        <x-favicons />

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @if ($followsAppearanceSetting)
            @fluxAppearance
        @endif
    </head>
    <body {{ $attributes }}>
        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
