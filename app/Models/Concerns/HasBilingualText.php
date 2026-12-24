<?php

namespace App\Models\Concerns;

use App\Support\Locales;

/**
 * For a model that stores a text in one column per language, named after the URL segment: title_fr, title_en.
 */
trait HasBilingualText
{
    /**
     * The text in the page language: textInPageLanguage('title') reads title_fr on a French page.
     */
    public function textInPageLanguage(string $name): string
    {
        return (string) $this->getAttribute($name.'_'.Locales::segmentForLocale(app()->getLocale()));
    }
}
