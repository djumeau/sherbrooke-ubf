<?php

use App\Models\User;
use App\UserRole;
use Laravel\Fortify\Features;

test('a new registration is a member even when the form asks to be an admin', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $this->post(route('register.store'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ]);

    $user = User::where('email', 'jane@example.com')->firstOrFail();
    expect($user->role)->toBe(UserRole::Member)
        ->and($user->isAdmin())->toBeFalse();
});

test('an account promoted to admin is an admin', function () {
    $user = User::factory()->admin()->create();

    expect($user->fresh()->isAdmin())->toBeTrue();
});

test('a member account is not an admin', function () {
    $user = User::factory()->create();

    expect($user->fresh()->isAdmin())->toBeFalse();
});
