<?php

use App\Models\User;

/*
 * Accounts are not open to public registration: an Admin creates them from a registration request (Feature 07).
 */

test('the registration page is not found and its form creates no account', function () {
    $page = $this->get('/fr/register');
    $submission = $this->post('/fr/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $page->assertNotFound();
    $submission->assertMethodNotAllowed();
    expect(User::where('email', 'jane@example.com')->exists())->toBeFalse();
});

test('the sign-in page offers no sign-up link', function () {
    $response = $this->get('/en/login');

    $response->assertOk()
        ->assertDontSee('/en/register', false)
        ->assertDontSee('Sign up');
});
