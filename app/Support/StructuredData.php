<?php

namespace App\Support;

use App\View\Components\BrandLogo;

/**
 * schema.org data for search engines, printed as JSON-LD in the page's <head> by <x-layout>. See docs/SEO.md.
 */
class StructuredData
{
    /**
     * The homepage's data, in the page language: the website, whose name Google can show in search results
     * instead of the address, and the ministry behind it, with its logo and public pages.
     *
     * @return array<string, mixed>
     */
    public static function homepage(): array
    {
        $locale = app()->getLocale();
        $siteUrl = url('/');
        $siteName = __('siteTitle');

        // The site's name in the other languages: "Sherbrooke UBF" on French pages, "CBU Sherbrooke" on English ones.
        $otherNames = array_values(array_unique(array_filter(
            array_map(fn (string $otherLocale): string => __('siteTitle', locale: $otherLocale), Locales::supported()),
            fn (string $name): bool => $name !== $siteName,
        )));

        $organization = array_filter([
            '@type' => 'Organization',
            '@id' => $siteUrl.'/#organization',
            'name' => $siteName,
            'alternateName' => $otherNames,
            'url' => route('home'),
            'logo' => asset('favicons/'.BrandLogo::variantForLocale($locale).'-apple-touch-icon.png'),
            'description' => __('pages/home.descriptionLabel'),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                // Only when the owner has chosen to publish it (config/ministry.php).
                'streetAddress' => config('ministry.organization_street_address'),
                'postalCode' => config('ministry.organization_postal_code'),
                'addressLocality' => 'Sherbrooke',
                'addressRegion' => 'QC',
                'addressCountry' => 'CA',
            ], fn (?string $value): bool => filled($value)),
            'sameAs' => array_values(array_filter([config('ministry.instagram_url'), config('ministry.whatsapp_url')])),
        ], fn (mixed $value): bool => filled($value));

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => $siteUrl.'/#website',
                    'name' => $siteName,
                    'alternateName' => $otherNames,
                    'url' => $siteUrl.'/',
                    'inLanguage' => str_replace('_', '-', $locale),
                    'publisher' => ['@id' => $siteUrl.'/#organization'],
                ],
                $organization,
            ],
        ];
    }
}
