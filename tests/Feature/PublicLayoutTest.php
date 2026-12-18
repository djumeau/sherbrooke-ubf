<?php

use App\Models\User;

test('public pages show the header, navigation, language switch and footer in their language', function (string $segment, string $logo, array $texts, string $otherLanguageUrl) {
    $response = $this->get("/{$segment}");

    $response->assertOk()
        ->assertSee("data-logo=\"{$logo}\"", false)
        ->assertSeeInOrder($texts)
        ->assertSee('href="'.url($otherLanguageUrl).'"', false);
})->with([
    'French' => ['fr', 'cbu', ['Passer au contenu principal', 'Navigation principale', 'Accueil', 'Sherbrooke (Québec)', 'Se connecter'], '/en'],
    'English' => ['en', 'ubf', ['Skip to main content', 'Main navigation', 'Home', 'Sherbrooke, QC', 'Log in'], '/fr'],
]);

test('the header and footer show the other language as a two-letter button named for screen readers', function (string $segment, string $code, string $name) {
    $response = $this->get("/{$segment}");

    $content = $response->assertOk()->getContent();

    expect(substr_count($content, "<span aria-hidden=\"true\">{$code}</span>"))->toBe(2)
        ->and(substr_count($content, "<span class=\"sr-only\">{$name}</span>"))->toBe(2);
})->with([
    'French page' => ['fr', 'EN', 'English'],
    'English page' => ['en', 'FR', 'Français'],
]);

test('the account sidebar shows the other language as a two-letter button', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/fr/dashboard');

    $response->assertOk()
        ->assertSee('<span aria-hidden="true">EN</span>', false)
        ->assertSee('<span class="sr-only">English</span>', false);
});

test('the current page is marked in the main navigation', function () {
    $response = $this->get('/en');

    $response->assertOk()->assertSee('aria-current="page"', false);
});

test('public pages ignore the dark mode setting while account pages follow it', function () {
    $this->get('/en')->assertOk()->assertDontSee('flux.appearance', false);

    $this->get('/en/login')->assertOk()->assertSee('flux.appearance', false);
});

test('the footer shows the Sunday worship time in the page language when it is set', function (string $segment, string $worshipLine) {
    config(['ministry.sunday_worship_time' => '09:00']);

    $response = $this->get("/{$segment}");

    $response->assertOk()->assertSee($worshipLine);
})->with([
    'French' => ['fr', 'Adoration le dimanche à 9h00'],
    'English' => ['en', 'Sunday worship at 9:00 AM'],
]);

test('the footer shows the social links that are set', function () {
    config([
        'ministry.instagram_url' => 'https://www.instagram.com/example',
        'ministry.whatsapp_url' => null,
    ]);

    $response = $this->get('/en');

    $response->assertOk()
        ->assertSee('Follow us')
        ->assertSee('href="https://www.instagram.com/example"', false)
        ->assertDontSee('WhatsApp');
});

test('the footer hides the worship time and social links until they are set', function () {
    config([
        'ministry.sunday_worship_time' => null,
        'ministry.instagram_url' => null,
        'ministry.whatsapp_url' => null,
    ]);

    $response = $this->get('/en');

    $response->assertOk()
        ->assertDontSee('data-worship-time', false)
        ->assertDontSee('Follow us');
});

test('the footer links signed-in members to their dashboard', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/en');

    $response->assertOk()
        ->assertSee('href="'.url('/en/dashboard').'"', false)
        ->assertSee('fa-gear', false)
        ->assertSee('<span class="sr-only">Dashboard</span>', false)
        ->assertDontSee('href="'.url('/en/login').'"', false);
});
