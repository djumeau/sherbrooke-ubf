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
     * @var list<array{url: string, name: string, hreflang: string}>
     */
    public array $links = [];

    public function __construct(Request $request)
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
                'hreflang' => str_replace('_', '-', $locale),
            ];
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.language-switch');
    }
}
