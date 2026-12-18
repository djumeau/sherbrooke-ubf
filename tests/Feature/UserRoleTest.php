<?php

use App\Enums\UserRole;
use App\Models\User;
use Laravel\Fortify\Features;

test('a new registration is a guest even when the form asks to be an admin', function () {
    $this->skipUnlessFortifyHas(Features::registration());

    $this->post(route('register.store'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ]);

    $user = User::where('email', 'jane@example.com')->firstOrFail();
    expect($user->role)->toBe(UserRole::Guest)
        ->and($user->isAdmin())->toBeFalse();
});

test('an account promoted to admin is an admin', function () {
    $user = User::factory()->admin()->create();

    expect($user->fresh()->isAdmin())->toBeTrue();
});

test('guest, member and leader accounts are not admins', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    expect($user->fresh()->isAdmin())->toBeFalse();
})->with(['guest', 'member', 'leader']);

test('each role is named in the page language', function (UserRole $role, string $french, string $english) {
    app()->setLocale('fr_CA');
    $frenchLabel = $role->label();
    app()->setLocale('en_CA');
    $englishLabel = $role->label();

    expect($frenchLabel)->toBe($french)
        ->and($englishLabel)->toBe($english);
})->with([
    'guest' => [UserRole::Guest, 'Invité', 'Guest'],
    'member' => [UserRole::Member, 'Membre', 'Member'],
    'leader' => [UserRole::Leader, 'Responsable', 'Leader'],
    'admin' => [UserRole::Admin, 'Administrateur', 'Admin'],
]);
