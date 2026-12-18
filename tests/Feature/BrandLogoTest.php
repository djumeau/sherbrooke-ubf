<?php

use Illuminate\Support\Facades\App;

test('pages show the logo of their language', function (string $segment, string $logo) {
    $response = $this->get("/{$segment}/login");

    $response->assertOk()->assertSee("data-logo=\"{$logo}\"", false);
})->with([
    'French pages show CBU' => ['fr', 'cbu'],
    'English pages show UBF' => ['en', 'ubf'],
]);

test('pages use the browser icon of their language', function (string $segment, string $icon) {
    $response = $this->get("/{$segment}/login");

    $response->assertOk()
        ->assertSee("href=\"/favicons/{$icon}.ico\"", false)
        ->assertSee("href=\"/favicons/{$icon}.svg\"", false)
        ->assertSee("href=\"/favicons/{$icon}-apple-touch-icon.png\"", false);
})->with([
    'French pages use CBU' => ['fr', 'cbu'],
    'English pages use UBF' => ['en', 'ubf'],
]);

test('the logo is named in the page language', function (string $locale, string $logo, string $label) {
    App::setLocale($locale);

    $view = $this->blade('<x-brand-logo />');

    $view->assertSee("data-logo=\"{$logo}\"", false)
        ->assertSee('role="img"', false)
        ->assertSee("aria-label=\"{$label}\"", false);
})->with([
    'French' => ['fr_CA', 'cbu', 'Logo CBU'],
    'English' => ['en_CA', 'ubf', 'UBF logo'],
]);

test('a logo can be forced regardless of the page language', function () {
    App::setLocale('fr_CA');

    $view = $this->blade('<x-brand-logo variant="ubf" />');

    $view->assertSee('data-logo="ubf"', false)
        ->assertSee('aria-label="Logo UBF"', false);
});

test('a decorative logo is hidden from screen readers', function () {
    $view = $this->blade('<x-brand-logo :decorative="true" />');

    $view->assertSee('aria-hidden="true"', false)
        ->assertDontSee('aria-label', false)
        ->assertDontSee('role="img"', false);
});
