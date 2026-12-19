<?php

test('the contact page is shown in its language and marked in the main navigation', function (string $segment, string $heading, string $worshipLine) {
    config([
        'ministry.sunday_worship_time' => '09:00',
        'ministry.sunday_worship_end_time' => '11:30',
        'ministry.sunday_worship_venue' => 'Caffucino',
    ]);

    $response = $this->get("/{$segment}/contact");

    $response->assertOk()
        ->assertSee("<meta property=\"og:title\" content=\"{$heading} - ", false)
        ->assertSeeInOrder([$worshipLine, 'Caffucino'])
        ->assertDontSee('noindex', false);

    expect($response->getContent())->toMatch('#href="'.preg_quote(url("/{$segment}/contact"), '#').'"\s+aria-current="page"#');
})->with([
    'French' => ['fr', 'Nous joindre', 'Chaque dimanche, de 9h00 à 11h30'],
    'English' => ['en', 'Contact', 'Every Sunday, 9:00 AM to 11:30 AM'],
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
