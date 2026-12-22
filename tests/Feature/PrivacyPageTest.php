<?php

/*
 * The Law 25 privacy policy page (/fr/confidentialite, /en/privacy) and the links to it. See docs/features/07-inquiries.md.
 */

test('the privacy policy is shown in the language of its address and names the person in charge of personal information', function (string $address, string $heading, string $officerTitle) {
    config(['ministry.privacy_officer_name' => 'Jane Doe', 'ministry.privacy_officer_email' => 'privacy@example.com']);

    $response = $this->get($address);

    $response->assertOk()
        ->assertSee($heading)
        ->assertSeeInOrder(['Jane Doe', $officerTitle, 'href="mailto:privacy@example.com"'], false)
        ->assertSee('cai.gouv.qc.ca')
        ->assertDontSee('noindex', false);
})->with([
    'French' => ['/fr/confidentialite', 'Politique de confidentialité', 'Développeur'],
    'English' => ['/en/privacy', 'Privacy Policy', 'Developer'],
]);

test('the privacy policy address written in the other language\'s word redirects permanently to this language\'s', function (string $address, string $redirect) {
    $response = $this->get($address);

    $response->assertMovedPermanently()->assertRedirect($redirect);
})->with([
    'French segment, English word' => ['/fr/privacy', '/fr/confidentialite'],
    'English segment, French word' => ['/en/confidentialite', '/en/privacy'],
]);

test('the language switch and the hreflang links lead to the privacy policy in the other language', function () {
    $response = $this->get('/fr/confidentialite');

    $response->assertOk()
        ->assertSee('href="'.url('/en/privacy').'"', false)
        ->assertSee('<link rel="alternate" hreflang="en-CA" href="'.url('/en/privacy').'" />', false)
        ->assertSee('<link rel="canonical" href="'.url('/fr/confidentialite').'" />', false);
});

test('the footer links to the privacy policy in the page language, marked as current on the policy itself', function () {
    $homepage = $this->get('/en');
    $policy = $this->get('/fr/confidentialite');

    $homepage->assertOk()->assertSee('href="'.url('/en/privacy').'"', false);
    expect($policy->getContent())->toMatch('#href="'.preg_quote(url('/fr/confidentialite'), '#').'"\s+aria-current="page"#');
});

test('the contact form says why it asks for a name and email address and links to the privacy policy', function () {
    $response = $this->get('/fr/contact');

    $response->assertOk()
        ->assertSeeInOrder([
            'Nous utilisons votre nom et votre adresse courriel uniquement pour répondre à votre message.',
            'href="'.url('/fr/confidentialite').'"',
            'Lire notre politique de confidentialité',
        ], false);
});

test('the sitemap lists the privacy policy under its address in each language', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk()
        ->assertSee('<loc>'.url('/fr/confidentialite').'</loc>', false)
        ->assertSee('<loc>'.url('/en/privacy').'</loc>', false)
        ->assertDontSee(url('/en/confidentialite'), false);
});
