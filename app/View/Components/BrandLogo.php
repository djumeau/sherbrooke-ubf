<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\View\Component;

/**
 * The ministry's logo: CBU (Communion biblique universitaire) on French pages, UBF on all others.
 */
class BrandLogo extends Component
{
    public const string FRENCH = 'cbu';

    public const string ENGLISH = 'ubf';

    /**
     * Which logo to draw: "cbu" or "ubf".
     */
    public string $variant;

    /**
     * The accessible name of the logo, in the page language.
     */
    public string $label;

    /**
     * @param  'cbu'|'ubf'|null  $variant  Forces one logo; by default the page language decides.
     * @param  bool  $decorative  Hides the logo from screen readers when text next to it already names the site.
     */
    public function __construct(?string $variant = null, public bool $decorative = false)
    {
        $this->variant = $variant ?? self::variantForLocale(App::getLocale());

        $this->label = $this->variant === self::FRENCH ? __('cbuLogoLabel') : __('ubfLogoLabel');
    }

    /**
     * The logo used for a locale, such as "fr_CA" or "en_CA": CBU for French, UBF for every other language.
     */
    public static function variantForLocale(string $locale): string
    {
        return str_starts_with($locale, 'fr') ? self::FRENCH : self::ENGLISH;
    }

    public function render(): View|Closure|string
    {
        return view('components.brand-logo');
    }
}
