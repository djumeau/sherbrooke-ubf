<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
     * A text in every supported language, in the site's order (French first), e.g. for a bilingual email subject:
     * inEachLanguage(fn (string $locale): string => __('siteTitle', locale: $locale)) is "CBU Sherbrooke / Sherbrooke UBF".
     *
     * @param  callable(string): string  $text  Given each locale, e.g. "fr_CA".
     */
    public static function inEachLanguage(callable $text, string $separator = ' / '): string
    {
        return implode($separator, array_unique(array_map($text, array_values(self::supported()))));
    }

    /**
     * The route pattern that matches a supported URL segment, e.g. "fr|en".
     */
    public static function segmentPattern(): string
    {
        return implode('|', array_map(preg_quote(...), array_keys(self::supported())));
    }

    /**
     * Address words that differ by language, by name and then by URL segment (config/app.php).
     *
     * @return array<string, array<string, string>> e.g. ['privacy' => ['fr' => 'confidentialite', 'en' => 'privacy']]
     */
    public static function localizedSlugs(): array
    {
        return config('app.localized_slugs');
    }

    /**
     * The address word of a localized slug in a language: slug('privacy', 'fr') is "confidentialite".
     */
    public static function slug(string $name, string $segment): string
    {
        return self::localizedSlugs()[$name][$segment];
    }

    /**
     * The route parameter that holds a localized slug: "privacySlug" for "privacy".
     */
    public static function slugParameter(string $name): string
    {
        return $name.'Slug';
    }

    /**
     * The route pattern that matches a localized slug in any language, e.g. "confidentialite|privacy".
     */
    public static function slugPattern(string $name): string
    {
        return implode('|', array_map(preg_quote(...), self::localizedSlugs()[$name]));
    }

    /**
     * The value of each localized slug parameter in a language, for URL::defaults() and route().
     *
     * @return array<string, string> e.g. ['privacySlug' => 'confidentialite']
     */
    public static function slugParameters(string $segment): array
    {
        $parameters = [];

        foreach (array_keys(self::localizedSlugs()) as $name) {
            $parameters[self::slugParameter($name)] = self::slug($name, $segment);
        }

        return $parameters;
    }

    /**
     * The address of a named page in a language, with its localized slugs in that language.
     */
    public static function routeUrl(string $name, string $segment): string
    {
        $route = Route::getRoutes()->getByName($name);
        $parameters = array_intersect_key(self::slugParameters($segment), array_flip($route?->parameterNames() ?? []));

        return route($name, ['locale' => $segment, ...$parameters]);
    }

    /**
     * The URL of the current page in another locale, keeping the rest of the path and the query string.
     * Localized slugs are put in that locale's words: /fr/confidentialite becomes /en/privacy.
     */
    public static function urlForSegment(Request $request, string $segment): string
    {
        $pathSegments = $request->segments();

        if (self::isSupportedSegment($pathSegments[0] ?? null)) {
            array_shift($pathSegments);
        }

        $pathSegments = array_map(fn (string $pathSegment): string => self::translateSlug($pathSegment, $segment), $pathSegments);

        $url = url(implode('/', [$segment, ...$pathSegments]));
        $queryString = $request->getQueryString();

        return $queryString === null ? $url : $url.'?'.$queryString;
    }

    /**
     * A path segment in another locale's words when it is a localized slug in any language, otherwise unchanged.
     */
    private static function translateSlug(string $pathSegment, string $segment): string
    {
        foreach (self::localizedSlugs() as $slugs) {
            if (in_array($pathSegment, $slugs, true)) {
                return $slugs[$segment];
            }
        }

        return $pathSegment;
    }
}
