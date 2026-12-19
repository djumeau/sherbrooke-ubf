<?php

use App\Models\User;

test('confirm password screen can be rendered', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('password.confirm'));

    $response->assertOk();
});

test('a wrong password on the confirm password page is reported in the page language', function (string $segment, string $locale) {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from("/{$segment}/user/confirm-password")
        ->post("/{$segment}/user/confirm-password", ['password' => 'not-the-password']);

    $response->assertRedirect("/{$segment}/user/confirm-password")
        ->assertSessionHasErrors(['password' => __('passwordIncorrectLabel', locale: $locale)]);

    expect(__('passwordIncorrectLabel', locale: 'fr_CA'))->not->toBe(__('passwordIncorrectLabel', locale: 'en_CA'));
})->with([
    'French' => ['fr', 'fr_CA'],
    'English' => ['en', 'en_CA'],
]);
