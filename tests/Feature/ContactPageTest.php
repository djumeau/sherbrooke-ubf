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
    'French' => ['fr', 'Contactez-nous', 'Chaque dimanche, de 9h00 à 11h30'],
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

test('the contact page gives the Sunday worship times, venue and address in its language', function (string $segment, array $texts) {
    config([
        'ministry.sunday_worship_time' => '09:00',
        'ministry.sunday_worship_end_time' => '11:30',
        'ministry.sunday_worship_venue' => 'Caffucino',
        'ministry.sunday_worship_street_address' => '1700 Rue King Ouest',
        'ministry.sunday_worship_postal_code' => 'J1J 2C9',
    ]);

    $response = $this->get("/{$segment}/contact");

    $response->assertOk()->assertSeeInOrder($texts);
})->with([
    'French' => ['fr', ['Adoration du dimanche', 'Chaque dimanche, de 9h00 à 11h30', 'Caffucino', '1700 Rue King Ouest, Sherbrooke (Québec) J1J 2C9']],
    'English' => ['en', ['Sunday worship', 'Every Sunday, 9:00 AM to 11:30 AM', 'Caffucino', '1700 Rue King Ouest, Sherbrooke, QC J1J 2C9']],
]);

test('the contact page gives only the Sunday worship start time when no end time is set', function () {
    config([
        'ministry.sunday_worship_time' => '09:00',
        'ministry.sunday_worship_end_time' => null,
    ]);

    $response = $this->get('/en/contact');

    $response->assertOk()->assertSee('Every Sunday at 9:00 AM');
});

test('the contact page hides the Sunday worship details until they are set', function () {
    config([
        'ministry.sunday_worship_time' => null,
        'ministry.sunday_worship_venue' => null,
        'ministry.sunday_worship_street_address' => null,
    ]);

    $response = $this->get('/en/contact');

    $response->assertOk()
        ->assertDontSee('data-worship-time', false)
        ->assertDontSee('data-worship-venue', false);
});
