<?php

use Illuminate\Support\Str;

/*
 * What search engines and link previews see: the head tags of <x-layout> and /sitemap.xml. See docs/SEO.md.
 */

test('a public page gives its canonical address and its language versions without the query string, French as x-default', function () {
    $response = $this->get('/en/contact?utm_source=newsletter');

    $response->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/en/contact').'" />', false)
        ->assertSee('<meta property="og:url" content="'.url('/en/contact').'" />', false)
        ->assertSee('<link rel="alternate" hreflang="fr-CA" href="'.url('/fr/contact').'" />', false)
        ->assertSee('<link rel="alternate" hreflang="en-CA" href="'.url('/en/contact').'" />', false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/fr/contact').'" />', false);

    expect(Str::before($response->getContent(), '</head>'))->not->toContain('utm_source');
});

test('a page without its own sharing picture is shared with the Sherbrooke illustration, its size and its description', function () {
    $response = $this->get('/fr/contact');

    $response->assertOk()
        ->assertSee('<meta property="og:image" content="'.asset('images/sherbrooke-illustration-winter-1400.webp').'" />', false)
        ->assertSee('<meta property="og:image:width" content="1400" />', false)
        ->assertSee('<meta property="og:image:height" content="564" />', false)
        ->assertSee('<meta property="og:image:alt" content="'.e(__('sherbrookeIllustrationAltLabel', locale: 'fr_CA')).'" />', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image" />', false);
});

test('a page with its own sharing picture gives no size or description for it', function () {
    $view = $this->blade('<x-layout title="Test" description="A page." image="https://example.com/picture.jpg">Content</x-layout>');

    $view->assertSee('<meta property="og:image" content="https://example.com/picture.jpg" />', false)
        ->assertDontSee('og:image:width', false)
        ->assertDontSee('og:image:alt', false);
});

test('the login page is kept out of search engines and gives no canonical address', function () {
    $response = $this->get('/fr/login');

    $response->assertOk()
        ->assertSee('<meta name="robots" content="noindex" />', false)
        ->assertDontSee('rel="canonical"', false);
});

test('a description longer than 160 characters is cut to 160, without its HTML tags', function () {
    $description = '<p>'.Str::repeat('Sherbrooke ', 20).'</p>';

    $view = $this->blade('<x-layout title="Test" :description="$description">Content</x-layout>', ['description' => $description]);

    $view->assertSee('<meta name="description" content="'.Str::repeat('Sherbrooke ', 14).'Sherbr…" />', false);
});

test('the sitemap lists each public page in both languages with its language versions, and leaves out the pages kept out of search engines', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSeeInOrder([
            '<loc>'.url('/fr').'</loc>',
            '<xhtml:link rel="alternate" hreflang="fr-CA" href="'.url('/fr').'"/>',
            '<xhtml:link rel="alternate" hreflang="en-CA" href="'.url('/en').'"/>',
            '<xhtml:link rel="alternate" hreflang="x-default" href="'.url('/fr').'"/>',
            '<loc>'.url('/en').'</loc>',
            '<loc>'.url('/fr/contact').'</loc>',
            '<loc>'.url('/en/contact').'</loc>',
        ], false)
        ->assertDontSee('calendar', false)
        ->assertDontSee('login', false);
});

test('the homepage tells search engines the site\'s name in each language, its logo and its public pages', function (string $segment, string $name, string $otherName, string $logo) {
    config(['ministry.instagram_url' => 'https://www.instagram.com/example', 'ministry.whatsapp_url' => null]);

    $response = $this->get("/{$segment}");

    $response->assertOk();
    $graph = collect(structuredDataOf($response->getContent())['@graph'])->keyBy('@type');
    expect($graph['WebSite'])
        ->name->toBe($name)
        ->alternateName->toBe([$otherName])
        ->url->toBe(url('/').'/')
        ->and($graph['Organization'])
        ->name->toBe($name)
        ->url->toBe(url("/{$segment}"))
        ->logo->toBe(asset("favicons/{$logo}-apple-touch-icon.png"))
        ->sameAs->toBe(['https://www.instagram.com/example']);
})->with([
    'French' => ['fr', 'CBU Sherbrooke', 'Sherbrooke UBF', 'cbu'],
    'English' => ['en', 'Sherbrooke UBF', 'CBU Sherbrooke', 'ubf'],
]);

test('the ministry\'s street address is given to search engines only once it is set', function (?string $street, ?string $postalCode, array $address) {
    config(['ministry.organization_street_address' => $street, 'ministry.organization_postal_code' => $postalCode]);

    $response = $this->get('/en');

    $response->assertOk();
    $organization = collect(structuredDataOf($response->getContent())['@graph'])->firstWhere('@type', 'Organization');
    expect($organization['address'])->toBe($address);
})->with([
    'not set' => [null, null, ['@type' => 'PostalAddress', 'addressLocality' => 'Sherbrooke', 'addressRegion' => 'QC', 'addressCountry' => 'CA']],
    'set' => ['123 Example Street', 'J1A 1A1', ['@type' => 'PostalAddress', 'streetAddress' => '123 Example Street', 'postalCode' => 'J1A 1A1', 'addressLocality' => 'Sherbrooke', 'addressRegion' => 'QC', 'addressCountry' => 'CA']],
]);

test('structured data can\'t end its script tag early and is left out of pages kept out of search engines', function () {
    $data = ['@context' => 'https://schema.org', '@type' => 'Thing', 'name' => '</script><script>alert(1)</script>'];

    $indexed = $this->blade('<x-layout title="Test" :structured-data="$data">Content</x-layout>', ['data' => $data]);
    $hidden = $this->blade('<x-layout title="Test" noindex :structured-data="$data">Content</x-layout>', ['data' => $data]);

    $indexed->assertSee('\u003C/script\u003E', false)
        ->assertDontSee('<script>alert(1)</script>', false);
    expect(structuredDataOf((string) $indexed))->name->toBe('</script><script>alert(1)</script>');
    $hidden->assertDontSee('application/ld+json', false);
});

/**
 * The JSON-LD of a page, decoded.
 *
 * @return array<string, mixed>
 */
function structuredDataOf(string $html): array
{
    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

    return json_decode($matches[1] ?? 'null', true, flags: JSON_THROW_ON_ERROR);
}
