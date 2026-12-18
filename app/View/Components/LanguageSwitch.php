<?php

namespace App\View\Components;

use App\Support\Locales;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Locale;

/**
 * Links to the current page in each of the site's other languages.
 */
class LanguageSwitch extends Component
{
    /**
     * @var list<array{url: string, name: string, code: string, hreflang: string}>
     */
    public array $links = [];

    /**
     * @param  bool  $compact  Show each language as an outlined two-letter button ("EN", "FR") instead of its name.
     */
    public function __construct(Request $request, public bool $compact = false)
    {
        foreach (Locales::supported() as $segment => $locale) {
            if ($locale === App::getLocale()) {
                continue;
            }

            $this->links[] = [
                'url' => Locales::urlForSegment($request, $segment),
                // Each language is named in its own language ("Français", "English"), so it is never translated.
                // If PHP's intl data has no name for it, the locale code is shown instead.
                'name' => Str::ucfirst(Locale::getDisplayLanguage($locale, $locale) ?: $locale),
                'code' => Str::upper($segment),
                'hreflang' => str_replace('_', '-', $locale),
            ];
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.language-switch');
    }
}
