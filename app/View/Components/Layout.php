<?php

namespace App\View\Components;

use App\Support\Locales;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The page shell every layout builds on: <x-layout>. Its view is resources/views/layout.blade.php.
 */
class Layout extends Component
{
    /**
     * @param  string|null  $title  The page title, already translated; the site name is added after it.
     * @param  bool  $followsAppearanceSetting  False on public pages, which always show the paper look; account pages follow the Light / Dark / System setting.
     * @param  string|null  $description  The page summary for search engines and social sharing, already translated. When given, the page also gets social-sharing tags and links to its other languages.
     * @param  string|null  $image  Full address of the picture shown when the page is shared on social media.
     * @param  bool  $noindex  Keep the page out of search engines, e.g. a placeholder page.
     */
    public function __construct(
        public ?string $title = null,
        public bool $followsAppearanceSetting = true,
        public ?string $description = null,
        public ?string $image = null,
        public bool $noindex = false,
    ) {}

    /**
     * The page title as the browser tab and social media show it: "Page - Site title", or the site title alone.
     * The site title follows the page language: "Sherbrooke CBU" in French, "Sherbrooke UBF" in English.
     */
    public function fullTitle(): string
    {
        $siteName = __('siteTitle');

        return filled($this->title) ? __($this->title).' - '.$siteName : $siteName;
    }

    /**
     * The current page in each supported language, for hreflang links.
     *
     * @return array<string, string> hreflang (e.g. "fr-CA") => URL
     */
    public function alternateUrls(): array
    {
        $urls = [];

        foreach (Locales::supported() as $segment => $locale) {
            $urls[str_replace('_', '-', $locale)] = Locales::urlForSegment(request(), $segment);
        }

        return $urls;
    }

    public function render(): View|Closure|string
    {
        return view('layout');
    }
}
