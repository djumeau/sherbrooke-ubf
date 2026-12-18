<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * The site's supported locales and the URL segments (/fr, /en) that select them.
 */
class Locales
{
    /**
     * @return array<string, string> URL segment => locale, e.g. ['fr' => 'fr_CA']
     */
    public static function supported(): array
    {
        return config('app.supported_locales');
    }

    public static function isSupportedSegment(?string $segment): bool
    {
        return $segment !== null && array_key_exists($segment, self::supported());
    }

    public static function localeForSegment(string $segment): string
    {
        return self::supported()[$segment];
    }

    public static function segmentForLocale(string $locale): string
    {
        return array_search($locale, self::supported(), true) ?: self::defaultSegment();
    }

    /**
     * The first supported locale is the site's default. config('app.locale') can't be used
     * for this because App::setLocale() overwrites it for the current request.
     */
    public static function defaultSegment(): string
    {
        return array_key_first(self::supported());
    }

    public static function defaultLocale(): string
    {
        return self::localeForSegment(self::defaultSegment());
    }

    /**
     * The route pattern that matches a supported URL segment, e.g. "fr|en".
     */
    public static function segmentPattern(): string
    {
        return implode('|', array_map(preg_quote(...), array_keys(self::supported())));
    }

    /**
     * The URL of the current page in another locale, keeping the rest of the path and the query string.
     */
    public static function urlForSegment(Request $request, string $segment): string
    {
        $pathSegments = $request->segments();

        if (self::isSupportedSegment($pathSegments[0] ?? null)) {
            array_shift($pathSegments);
        }

        $url = url(implode('/', [$segment, ...$pathSegments]));
        $queryString = $request->getQueryString();

        return $queryString === null ? $url : $url.'?'.$queryString;
    }
}
