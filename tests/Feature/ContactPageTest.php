<?php

test('the contact page is shown in its language and marked in the main navigation', function (string $segment, string $heading, string $worshipLine) {
    config(['ministry.sunday_worship_time' => '09:00']);

    $response = $this->get("/{$segment}/contact");

    $response->assertOk()
        ->assertSee("<meta property=\"og:title\" content=\"{$heading} - ", false)
        ->assertSee($worshipLine)
        ->assertDontSee('noindex', false);

    expect($response->getContent())->toMatch('#href="'.preg_quote(url("/{$segment}/contact"), '#').'"\s+aria-current="page"#');
})->with([
    'French' => ['fr', 'Nous joindre', 'Adoration le dimanche à 9h00'],
    'English' => ['en', 'Contact', 'Sunday worship at 9:00 AM'],
]);

test('the contact page shows only the social links that are set', function () {
    config([
        'ministry.instagram_url' => 'https://www.instagram.com/example',
        'ministry.whatsapp_url' => null,
    ]);

    $response = $this->get('/en/contact');

    $response->assertOk()
        ->assertSee('Follow us on Instagram')
        ->assertDontSee('Message us on WhatsApp');
});
