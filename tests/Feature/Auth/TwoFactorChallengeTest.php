<?php

use App\Models\User;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());
});

test('two factor challenge redirects to login when not authenticated', function () {
    $response = $this->get(route('two-factor.login'));

    $response->assertRedirect(route('login'));
});

test('two factor challenge can be rendered', function () {
    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('two-factor.login'));
});

test('a wrong code on the two factor challenge is reported in the page language', function (string $segment, string $locale, string $field, string $messageKey) {
    // A real secret: the factory's placeholder is too short for the code to be checked.
    $user = User::factory()->withTwoFactor()->create([
        'two_factor_secret' => encrypt(app(TwoFactorAuthenticationProvider::class)->generateSecretKey()),
    ]);

    $this->post("/{$segment}/login", ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect("/{$segment}/two-factor-challenge");

    $this->post("/{$segment}/two-factor-challenge", [$field => $field === 'code' ? '000000' : 'not-a-recovery-code'])
        ->assertRedirect("/{$segment}/two-factor-challenge")
        ->assertSessionHasErrors([$field => __($messageKey, locale: $locale)]);
})->with([
    'French, authentication code' => ['fr', 'fr_CA', 'code', 'authenticationCodeInvalidLabel'],
    'English, authentication code' => ['en', 'en_CA', 'code', 'authenticationCodeInvalidLabel'],
    'French, recovery code' => ['fr', 'fr_CA', 'recovery_code', 'recoveryCodeInvalidLabel'],
    'English, recovery code' => ['en', 'en_CA', 'recovery_code', 'recoveryCodeInvalidLabel'],
]);
