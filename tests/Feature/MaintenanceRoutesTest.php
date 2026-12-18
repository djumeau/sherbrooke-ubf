<?php

use App\Models\User;

test('guests cannot clear caches or view migration status', function (string $routeName) {
    $response = $this->get(route($routeName));
    $response->assertRedirect(route('login'));
})->with(['maintenance.clear-all', 'maintenance.migration-status']);

test('authenticated users can clear caches', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('maintenance.clear-all'));
    $response->assertOk();
});

test('authenticated users can view migration status', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(route('maintenance.migration-status'));
    $response->assertOk()->assertSee('create_users_table');
});

test('run migrations reports the migration result', function () {
    $response = $this->get(route('maintenance.run-migrations'));
    $response->assertOk()->assertSee('Nothing to migrate');
});

test('run migrations works before the sessions table exists', function () {
    config(['session.driver' => 'database']);
    Schema::drop('sessions');

    $response = $this->get(route('maintenance.run-migrations'));
    $response->assertOk();
});
