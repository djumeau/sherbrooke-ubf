<?php

use App\Models\User;
use Livewire\Livewire;

test('visitors who are not signed in are sent to the login page', function () {
    $response = $this->get('/en/maintenance');

    $response->assertRedirect('/en/login');
});

test('accounts below admin cannot open the maintenance page', function (string $role) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $response = $this->get('/en/maintenance');

    $response->assertForbidden();
})->with(['guest', 'member', 'leader']);

test('accounts below admin cannot run the maintenance actions', function (string $action) {
    $this->actingAs(User::factory()->state(['role' => 'leader'])->create());

    Livewire::test('pages::admin.maintenance')
        ->call($action)
        ->assertForbidden();
})->with(['clearCaches', 'runMigrations']);

test('the old maintenance links no longer run anything', function (string $path) {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get($path);

    $response->assertNotFound();
})->with(['/clear-all', '/migration-status', '/run-migrations']);

test('admins see the maintenance page with the migration status in the page language', function (string $segment, string $heading) {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get("/{$segment}/maintenance");

    $response->assertOk()
        ->assertSee($heading)
        ->assertSee('create_users_table');
})->with([
    'French' => ['fr', 'État des migrations'],
    'English' => ['en', 'Migration status'],
]);

test('admins can clear caches, and the page reloads to show the result', function () {
    $this->actingAs(User::factory()->admin()->create());

    // Only the redirect is checked here: clearing caches deletes the page's compiled view, which a
    // real reload recompiles in a new request but this test's process would still look for.
    Livewire::test('pages::admin.maintenance')
        ->call('clearCaches')
        ->assertRedirect(route('maintenance'));

    expect(session('maintenance-output'))->toContain('Clearing cached bootstrap files');
});

test('the maintenance page shows the result carried over from the last action', function () {
    $this->actingAs(User::factory()->admin()->create());

    session()->flash('maintenance-output', 'Caches cleared successfully.');

    Livewire::test('pages::admin.maintenance')
        ->assertSee('Caches cleared successfully.');
});

test('admins can run migrations and see the result', function () {
    $this->actingAs(User::factory()->admin()->create());

    Livewire::test('pages::admin.maintenance')
        ->call('runMigrations')
        ->assertOk()
        ->assertSee('Nothing to migrate');
});

test('only admins see the maintenance link in the sidebar', function (string $role, bool $seesLink) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $response = $this->get('/en/dashboard');

    $response->assertOk();
    $seesLink
        ? $response->assertSee('href="'.url('/en/maintenance').'"', false)
        : $response->assertDontSee('href="'.url('/en/maintenance').'"', false);
})->with([
    'admin' => ['admin', true],
    'leader' => ['leader', false],
]);
