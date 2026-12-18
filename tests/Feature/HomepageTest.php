<?php

test('the homepage shows its sections in the page language', function (string $segment, array $texts) {
    $response = $this->get("/{$segment}");

    $response->assertOk()->assertSeeInOrder($texts);
})->with([
    'French' => ['fr', ['Sherbrooke CBU', 'Un ministère centré sur la Bible', 'À propos de notre ministère', 'Nos activités', 'Venez et voyez']],
    'English' => ['en', ['Sherbrooke UBF', 'A Bible-Centered Ministry', 'About Our Ministry', 'What we do', 'Come and see']],
]);

test('the French homepage names the ministry CBU in its title and introduction', function () {
    $response = $this->get('/fr');

    $response->assertOk()
        ->assertSee('<span class="relative">Sherbrooke CBU</span>', false)
        ->assertSee('La Communion biblique universitaire (CBU)')
        ->assertDontSee('University Bible Fellowship');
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
        ->assertSee('<meta name="description" content="Sherbrooke CBU est un ministère centré sur la Bible', false)
        ->assertSee('<meta property="og:locale" content="fr_CA" />', false)
        ->assertSee('<meta property="og:locale:alternate" content="en_CA" />', false)
        ->assertSee('<meta property="og:image" content="'.asset('images/sherbrooke-illustration-1400.webp').'" />', false)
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
