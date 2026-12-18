<?php

use App\Models\User;

test('guests cannot use the maintenance routes', function (string $routeName) {
    $response = $this->get(route($routeName));
    $response->assertRedirect(route('login'));
})->with(['maintenance.clear-all', 'maintenance.migration-status', 'maintenance.run-migrations']);

test('accounts below admin cannot use the maintenance routes', function (string $role, string $routeName) {
    $this->actingAs(User::factory()->state(['role' => $role])->create());

    $response = $this->get(route($routeName));

    $response->assertForbidden();
})->with(['guest', 'member', 'leader'])
    ->with(['maintenance.clear-all', 'maintenance.migration-status', 'maintenance.run-migrations']);

test('admins can clear caches', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('maintenance.clear-all'));
    $response->assertOk();
});

test('admins can view migration status', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('maintenance.migration-status'));
    $response->assertOk()->assertSee('create_users_table');
});

test('admins can run migrations and see the result', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('maintenance.run-migrations'));

    $response->assertOk()->assertSee('Nothing to migrate');
});
