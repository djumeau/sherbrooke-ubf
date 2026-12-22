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
