<?php

namespace App\View\Components;

use App\Support\Locales;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

/**
 * The page shell every layout builds on: <x-layout>. Its view is resources/views/layout.blade.php.
 */
class Layout extends Component
{
    /**
     * The picture shown when a page without its own is shared, under public/, and its size in pixels.
     */
    private const DEFAULT_SHARE_IMAGE = 'images/sherbrooke-illustration-winter-1400.webp';

    private const DEFAULT_SHARE_IMAGE_WIDTH = 1400;

    private const DEFAULT_SHARE_IMAGE_HEIGHT = 564;

    /**
     * The longest description search engines show in full; a longer one is cut there.
     */
    private const DESCRIPTION_LENGTH = 160;

    /**
     * @param  string|null  $title  The page title, already translated; the site name is added after it.
     * @param  bool  $followsAppearanceSetting  False on public pages, which always show the paper look; account pages follow the Light / Dark / System setting.
     * @param  string|null  $description  The page summary for search engines and social sharing, already translated. When given, the page also gets social-sharing tags and links to its other languages.
     * @param  string|null  $image  Full address of the picture shown when the page is shared on social media; the Sherbrooke illustration when none is given.
     * @param  bool  $noindex  Keep the page out of search engines, e.g. a placeholder page.
     * @param  array<string, mixed>|null  $structuredData  schema.org data for search engines (App\Support\StructuredData), left out on noindex pages.
     */
    public function __construct(
        public ?string $title = null,
        public bool $followsAppearanceSetting = true,
        public ?string $description = null,
        public ?string $image = null,
        public bool $noindex = false,
        public ?array $structuredData = null,
    ) {}

    /**
     * The page title as the browser tab and social media show it: "Page - Site title", or the site title alone.
     * The site title follows the page language: "CBU Sherbrooke" in French, "Sherbrooke UBF" in English.
     */
    public function fullTitle(): string
    {
        $siteName = __('siteTitle');

        return filled($this->title) ? __($this->title).' - '.$siteName : $siteName;
    }

    /**
     * The description as search engines and social media show it: plain text of at most 160 characters.
     */
    public function metaDescription(): string
    {
        return Str::of(strip_tags((string) $this->description))->squish()->limit(self::DESCRIPTION_LENGTH, '…')->toString();
    }

    /**
     * The page's one official address, for the canonical link and og:url: the current address without its query string.
     */
    public function canonicalUrl(): string
    {
        return url()->current();
    }

    /**
     * The current page in each supported language, for hreflang links, without the query string (as the canonical
     * address). x-default, the version for visitors in any other language, is the site's default language, French.
     *
     * @return array<string, string> hreflang (e.g. "fr-CA" or "x-default") => URL
     */
    public function alternateUrls(): array
    {
        $urls = [];

        foreach (Locales::supported() as $segment => $locale) {
            $urls[str_replace('_', '-', $locale)] = Str::before(Locales::urlForSegment(request(), $segment), '?');
        }

        $urls['x-default'] = $urls[str_replace('_', '-', Locales::defaultLocale())];

        return $urls;
    }

    /**
     * The picture shown when the page is shared: the page's own, else the Sherbrooke illustration. Only the
     * illustration's size and description are known.
     *
     * @return array{url: string, width: int|null, height: int|null, alt: string|null}
     */
    public function shareImage(): array
    {
        if (filled($this->image)) {
            return ['url' => $this->image, 'width' => null, 'height' => null, 'alt' => null];
        }

        return [
            'url' => asset(self::DEFAULT_SHARE_IMAGE),
            'width' => self::DEFAULT_SHARE_IMAGE_WIDTH,
            'height' => self::DEFAULT_SHARE_IMAGE_HEIGHT,
            'alt' => __('sherbrookeIllustrationAltLabel'),
        ];
    }

    /**
     * The structured data as JSON for its <script> tag. JSON_HEX_TAG writes < and > as \u003C and \u003E,
     * so a text holding "</script>" can't end the tag early.
     */
    public function structuredDataJson(): ?string
    {
        if ($this->noindex || $this->structuredData === null) {
            return null;
        }

        return json_encode($this->structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
    }

    public function render(): View|Closure|string
    {
        return view('layout');
    }
}
