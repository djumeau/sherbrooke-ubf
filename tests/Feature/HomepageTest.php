<?php

// The expected text is read from the language files, so wording changes there don't break these tests;
// what they check is that each page shows its own language's text.
test('the homepage shows its sections in the page language', function (string $segment, string $locale) {
    $response = $this->get("/{$segment}");

    $response->assertOk()->assertSeeInOrder([
        __('siteTitle', locale: $locale),
        __('pages/home.bibleCenteredMinistryLabel', locale: $locale),
        __('pages/home.aboutOurMinistryLabel', locale: $locale),
        __('pages/home.whatWeDoLabel', locale: $locale),
        __('pages/home.comeAndSeeLabel', locale: $locale),
    ]);
})->with([
    'French' => ['fr', 'fr_CA'],
    'English' => ['en', 'en_CA'],
]);

test('the French homepage names the ministry CBU in its title and introduction', function () {
    $siteTitle = __('siteTitle', locale: 'fr_CA');
    $introduction = __('pages/home.ministryIntroductionLabel', locale: 'fr_CA');

    expect($siteTitle)->toContain('CBU')->not->toContain('UBF')
        ->and($introduction)->toContain('(CBU)');

    $this->get('/fr')
        ->assertOk()
        ->assertSee('<span class="relative">'.e($siteTitle).'</span>', false)
        ->assertSee($introduction)
        ->assertDontSee(__('pages/home.ministryIntroductionLabel', locale: 'en_CA'));
});

test('the homepage highlights Discipleship in the values line', function (string $segment, string $word) {
    $response = $this->get("/{$segment}");

    $response->assertOk()->assertSee("<mark class=\"highlighter bg-transparent text-[inherit]\">{$word}</mark>", false);
})->with([
    'French, short on phones' => ['fr', '<span class="sm:hidden">Formation</span><span class="hidden sm:inline">Formation des disciples</span>'],
    'English' => ['en', 'Discipleship'],
]);

test('the invitation gives the Sunday worship time in the page language', function (string $segment, string $time) {
    config(['ministry.sunday_worship_time' => '09:00']);

    $response = $this->get("/{$segment}");

    $response->assertOk()->assertSee($time);
})->with([
    'French' => ['fr', 'Joignez-vous à nous pour l’adoration du dimanche à 9h00.'],
    'English' => ['en', 'Join us for Sunday worship at 9:00 AM.'],
]);

test('the homepage links to the calendar page in the same language', function () {
    $response = $this->get('/en');

    $response->assertOk()
        ->assertSee('href="'.url('/en/calendar').'"', false)
        ->assertSee('View Full Calendar');
});

test('the homepage has a description and social-sharing tags in its language, with links to both languages', function () {
    $response = $this->get('/fr');

    $response->assertOk()
        ->assertSee('<meta name="description" content="'.e(__('pages/home.descriptionLabel', locale: 'fr_CA')).'" />', false)
        ->assertSee('<meta property="og:locale" content="fr_CA" />', false)
        ->assertSee('<meta property="og:locale:alternate" content="en_CA" />', false)
        ->assertSee('<meta property="og:image" content="'.asset('images/sherbrooke-illustration-christmas-1400.webp').'" />', false)
        ->assertSee('<link rel="alternate" hreflang="fr-CA" href="'.url('/fr').'" />', false)
        ->assertSee('<link rel="alternate" hreflang="en-CA" href="'.url('/en').'" />', false)
        ->assertDontSee('noindex', false);
});

test('the calendar placeholder page is kept out of search engines', function (string $segment, string $heading) {
    $response = $this->get("/{$segment}/calendar");

    $response->assertOk()
        ->assertSee($heading)
        ->assertSee('<meta name="robots" content="noindex" />', false);
})->with([
    'French' => ['fr', 'Calendrier'],
    'English' => ['en', 'Calendar'],
]);

test('the Sunday worship card gives the worship hours, venue and address in the page language', function (string $segment, string $hours, string $address) {
    config([
        'ministry.sunday_worship_time' => '09:00',
        'ministry.sunday_worship_end_time' => '11:30',
        'ministry.sunday_worship_venue' => 'Caffucino',
        'ministry.sunday_worship_street_address' => '1700 Rue King Ouest',
        'ministry.sunday_worship_postal_code' => 'J1J 2C9',
    ]);

    $response = $this->get("/{$segment}");

    $response->assertOk()->assertSeeInOrder([$hours, 'Caffucino', $address]);
})->with([
    'French' => ['fr', '9h00 à 11h30', '1700 Rue King Ouest, Sherbrooke (Québec) J1J 2C9'],
    'English' => ['en', '9:00 AM to 11:30 AM', '1700 Rue King Ouest, Sherbrooke, QC J1J 2C9'],
]);

test('the Sunday worship card gives only the start time when no end time is set', function () {
    config([
        'ministry.sunday_worship_time' => '09:00',
        'ministry.sunday_worship_end_time' => null,
    ]);

    $response = $this->get('/en');

    $response->assertOk()
        ->assertSee('9:00 AM')
        ->assertDontSee('9:00 AM to');
});
