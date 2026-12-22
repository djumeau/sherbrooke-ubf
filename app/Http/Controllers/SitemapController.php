<?php

namespace App\Http\Controllers;

use App\Support\Locales;
use Illuminate\Http\Response;

/**
 * The sitemap for search engines, /sitemap.xml: every public page they may index, in each language,
 * with the addresses of its other language versions. See docs/SEO.md.
 */
class SitemapController extends Controller
{
    /**
     * Route names of the public pages search engines may index. A new public page is added here.
     * Pages kept out of search engines (noindex), such as the calendar placeholder, are not listed.
     */
    private const PAGES = [
        'home',
        'contact',
        'privacy',
    ];

    public function __invoke(): Response
    {
        $entries = [];

        foreach (self::PAGES as $routeName) {
            $alternates = $this->alternates($routeName);

            foreach ($alternates as $hreflang => $url) {
                if ($hreflang !== 'x-default') {
                    $entries[] = ['url' => $url, 'alternates' => $alternates];
                }
            }
        }

        return response()
            ->view('sitemap', ['entries' => $entries])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * The page's address in each language, plus x-default (the site's default language), as its hreflang links give them.
     *
     * @return array<string, string> hreflang (e.g. "fr-CA") => URL
     */
    private function alternates(string $routeName): array
    {
        $alternates = [];

        foreach (Locales::supported() as $segment => $locale) {
            $alternates[str_replace('_', '-', $locale)] = Locales::routeUrl($routeName, $segment);
        }

        $alternates['x-default'] = Locales::routeUrl($routeName, Locales::defaultSegment());

        return $alternates;
    }
}
