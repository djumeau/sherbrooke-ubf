<?php

namespace App\Rules;

use Closure;
use DOMAttr;
use DOMDocument;
use DOMXPath;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * An SVG file can hold scripts and links to other sites, which would run when it is opened. Accepts only a drawing:
 * no script, no event handler, no embedded web page and no outside address. The headers sent with the file
 * (App\Http\Controllers\MediaFileController) block them as well.
 */
class SafeSvg implements ValidationRule
{
    private const FORBIDDEN_ELEMENTS = ['script', 'foreignobject', 'iframe', 'object', 'embed', 'handler', 'listener'];

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $contents = $value instanceof UploadedFile ? $value->get() : false;

        if (! is_string($contents) || ! $this->isSafeDrawing($contents)) {
            $fail(__('svgNotSafeLabel'));
        }
    }

    private function isSafeDrawing(string $contents): bool
    {
        // Entities can hide what the file contains.
        if (trim($contents) === '' || stripos($contents, '<!ENTITY') !== false) {
            return false;
        }

        $document = new DOMDocument;
        $previousErrorSetting = libxml_use_internal_errors(true);
        $isXml = $document->loadXML($contents, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);

        if (! $isXml || strtolower((string) $document->documentElement?->localName) !== 'svg' || $document->doctype?->entities->length > 0) {
            return false;
        }

        $xpath = new DOMXPath($document);

        foreach ($xpath->query('//*') ?: [] as $element) {
            if (in_array(strtolower((string) $element->localName), self::FORBIDDEN_ELEMENTS, true)) {
                return false;
            }
        }

        foreach ($xpath->query('//@*') ?: [] as $attribute) {
            if ($attribute instanceof DOMAttr && ! $this->isSafeAttribute(strtolower((string) $attribute->localName), trim($attribute->value))) {
                return false;
            }
        }

        return true;
    }

    /**
     * Links may only point inside the drawing (#shape) or to a picture embedded in it.
     */
    private function isSafeAttribute(string $name, string $value): bool
    {
        if (str_starts_with($name, 'on')) {
            return false;
        }

        return $name !== 'href' || $value === '' || preg_match('/^(#|data:image\/(png|jpe?g|webp|gif);)/i', $value) === 1;
    }
}
