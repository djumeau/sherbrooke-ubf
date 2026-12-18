{{--
    The browser icon follows the page language, like the logo: CBU on French pages, UBF on English pages.
    The SVG icons turn ivory on dark browser tabs. /favicon.ico and /apple-touch-icon.png at the site root
    are copies of the CBU icons, for browsers and apps that ask for them without reading the page.
--}}
@php($icon = \App\View\Components\BrandLogo::variantForLocale(app()->getLocale()))
<link rel="icon" href="/favicons/{{ $icon }}.ico" sizes="any">
<link rel="icon" href="/favicons/{{ $icon }}.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/favicons/{{ $icon }}-apple-touch-icon.png">
