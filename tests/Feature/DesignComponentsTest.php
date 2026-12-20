<?php

use Illuminate\View\ViewException;

test('a button with an href is a link, and one without is a button of the given type', function () {
    $this->blade('<x-ui.button href="/fr/calendrier">Calendrier</x-ui.button>')
        ->assertSee('<a href="/fr/calendrier"', false)
        ->assertDontSee('<button', false);

    $this->blade('<x-ui.button type="submit">Envoyer</x-ui.button>')
        ->assertSee('<button type="submit"', false)
        ->assertDontSee('<a ', false);
});

test('button icons and arrows are hidden from screen readers', function () {
    $view = $this->blade('<x-ui.button href="/fr" icon="fa-regular fa-calendar" arrow>Calendrier</x-ui.button>');

    $view->assertSee('<i class="fa-regular fa-calendar" aria-hidden="true"></i>', false)
        ->assertSee('<i class="fa-solid fa-arrow-right text-sm" aria-hidden="true"></i>', false);
});

test('buttons use the brand colours of their variant', function (string $variant, string $class) {
    $this->blade("<x-ui.button variant=\"{$variant}\">Label</x-ui.button>")->assertSee($class, false);
})->with([
    'primary' => ['primary', 'bg-primary'],
    'secondary' => ['secondary', 'border-secondary'],
    'text' => ['text', 'text-primary-ink underline'],
]);

test('an unknown button variant is rejected', function () {
    $this->blade('<x-ui.button variant="loud">Label</x-ui.button>');
})->throws(ViewException::class, 'Unknown button variant [loud].');

test('headings render at the requested level with the requested underline', function () {
    $this->blade('<x-ui.heading :level="1">Titre</x-ui.heading>')->assertSee('<h1', false);

    $this->blade('<x-ui.heading underline="line">Qui sommes-nous?</x-ui.heading>')
        ->assertSee('<h2', false)
        ->assertSee('bg-brick', false);

    $this->blade('<x-ui.heading underline="brush">À propos</x-ui.heading>')
        ->assertSee('text-sage', false);
});

test('messages are announced according to their type', function (string $type, string $role) {
    $this->blade("<x-ui.alert type=\"{$type}\">Message</x-ui.alert>")->assertSee("role=\"{$role}\"", false);
})->with([
    'errors at once' => ['error', 'alert'],
    'successes politely' => ['success', 'status'],
    'warnings politely' => ['warning', 'status'],
    'information politely' => ['info', 'status'],
]);

test('the untranslated notice is an information banner that is part of the page', function () {
    app()->setLocale('en_CA');

    $this->blade('<x-untranslated-notice />')
        ->assertSee('role="note"', false)
        ->assertDontSee('role="status"', false)
        ->assertSee('This page is not yet available in English.');
});

test('the event card shows its number, title, timing and details, with the title at the given level', function () {
    $view = $this->blade(
        '<x-ui.event-card number="01" title="Étude biblique" timing="Chaque mercredi" :details="[\'19 h 00\', \'Université de Sherbrooke\']" :heading-level="4" />'
    );

    $view->assertSee('01')
        ->assertSee('<h4', false)
        ->assertSeeInOrder(['Étude biblique', 'Chaque mercredi', '19 h 00', 'Université de Sherbrooke'])
        ->assertSee('paper-torn', false)
        ->assertDontSee('<i class="fa-', false);
});

test('the event card shows an icon before each detail that has one, hidden from screen readers', function () {
    $view = $this->blade(
        '<x-ui.event-card number="01" title="Adoration" timing="Chaque dimanche" :details="$details" />',
        ['details' => [
            ['text' => '9h00 à 11h30', 'icon' => 'fa-regular fa-clock'],
            ['text' => 'Caffucino', 'icon' => 'fa-solid fa-location-dot'],
            ['text' => '1700 Rue King Ouest'],
        ]],
    );

    $view->assertSeeInOrder(['fa-regular fa-clock', '9h00 à 11h30', 'fa-solid fa-location-dot', 'Caffucino', '1700 Rue King Ouest'], false)
        ->assertSee('aria-hidden="true"', false);

    expect(substr_count((string) $view, '<i class="fa-'))->toBe(2);
});

test('the letter-spaced label hides its separators from screen readers and highlights the chosen word', function () {
    $view = $this->blade(
        '<x-ui.label :items="[\'Culte\', \'Formation\', \'Communauté\']" highlight="Formation" />'
    );

    $view->assertSeeInOrder(['Culte', 'Formation', 'Communauté'])
        ->assertSee('<span class="h-px w-8 bg-sage sm:hidden" aria-hidden="true"></span>', false)
        ->assertSee('<span class="mx-[0.4em] hidden text-sage sm:inline" aria-hidden="true">•</span>', false)
        ->assertSee('<mark class="highlighter', false);

    expect(substr_count((string) $view, 'aria-hidden="true">•</span>'))->toBe(2)
        ->and(substr_count((string) $view, 'aria-hidden="true"></span>'))->toBe(2);
});

test('a label word with a short form shows the short form on phones and the full one from 640 px', function () {
    $view = $this->blade(
        '<x-ui.label :items="[\'Adoration\', [\'label\' => \'Formation des disciples\', \'short\' => \'Formation\'], \'Communauté\']" />'
    );

    $view->assertSee('<span><span class="sm:hidden">Formation</span><span class="hidden sm:inline">Formation des disciples</span></span>', false)
        ->assertSeeInOrder(['Adoration', 'Formation des disciples', 'Communauté']);
});

test('decorative strokes are hidden from screen readers', function (string $component) {
    $this->blade("<x-ui.{$component}>Sherbrooke UBF</x-ui.{$component}>")
        ->assertSee('Sherbrooke UBF')
        ->assertSee('aria-hidden="true" focusable="false"', false);
})->with(['ellipse', 'brush-underline']);

test('feature columns take a Heroicons name or a custom icon', function () {
    $view = $this->blade(<<<'BLADE'
        <x-ui.feature-columns>
            <x-ui.feature-column icon="book-open" title="La Bible">Texte</x-ui.feature-column>
            <x-ui.feature-column title="Croissance">
                <x-slot:icon><x-ui.icon-sprout /></x-slot:icon>
                Texte
            </x-ui.feature-column>
        </x-ui.feature-columns>
        BLADE);

    $view->assertSeeInOrder(['La Bible', 'Croissance'])
        ->assertSee('data-slot="icon"', false)
        ->assertSee('M12 21v-9', false);
});

test('the illustration band offers three widths and alt text in the page language', function (string $locale, string $alt) {
    app()->setLocale($locale);

    $this->blade('<x-ui.illustration-band loading="eager" />')
        ->assertSee('sherbrooke-illustration-winter-800.webp 800w', false)
        ->assertSee('sherbrooke-illustration-winter-1672.webp 1672w', false)
        ->assertSee('loading="eager"', false)
        ->assertSee("alt=\"{$alt}\"", false);
})->with([
    'French' => ['fr_CA', 'Aquarelle de Sherbrooke en hiver : une rivière, un pont, une église et des arbres enneigés'],
    'English' => ['en_CA', 'Watercolour of Sherbrooke in winter: a river, a bridge, a church and snow-covered trees'],
]);
