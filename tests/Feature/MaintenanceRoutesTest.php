<?php

use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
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

test('run migrations is disabled, with a note, when every migration has run', function () {
    $this->actingAs(User::factory()->admin()->create());
    app()->setLocale('en_CA');

    $component = Livewire::test('pages::admin.maintenance')
        ->assertSee('All migrations have been run. Run migrations becomes active when a new migration file is deployed.')
        ->assertDontSee('Migrations waiting to run:');

    expect(runMigrationsButton($component->html()))->toContain('disabled');

    $component->call('runMigrations')
        ->assertSet('output', 'No migrations to run.');
});

test('run migrations is active and lists the files when a migration is pending, then runs it', function () {
    $this->actingAs(User::factory()->admin()->create());
    app()->setLocale('en_CA');

    $directory = storage_path('framework/testing/pending-migrations');
    File::ensureDirectoryExists($directory);
    File::put($directory.'/2099_01_01_000000_create_maintenance_test_items_table.php', <<<'PHP'
        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration
        {
            public function up(): void
            {
                Schema::create('maintenance_test_items', function (Blueprint $table) {
                    $table->id();
                });
            }
        };
        PHP);
    app('migrator')->path($directory);

    try {
        $component = Livewire::test('pages::admin.maintenance')
            ->assertSee('Migrations waiting to run:')
            ->assertSee('2099_01_01_000000_create_maintenance_test_items_table')
            ->assertDontSee('All migrations have been run.');

        expect(runMigrationsButton($component->html()))->not->toContain('disabled');

        $component->call('runMigrations')
            ->assertSee('2099_01_01_000000_create_maintenance_test_items_table')
            ->assertSee('All migrations have been run.');

        expect(Schema::hasTable('maintenance_test_items'))->toBeTrue();
    } finally {
        File::deleteDirectory($directory);
    }
});

/**
 * The opening tag of the Run migrations button without its class list (Flux's classes include
 * "disabled:" variants), to check whether it carries the disabled attribute.
 */
function runMigrationsButton(string $html): string
{
    preg_match('/<button[^>]*data-test="run-migrations-button"[^>]*>/', $html, $matches);

    $tag = $matches[0] ?? throw new RuntimeException('Run migrations button not found.');

    return (string) preg_replace('/\sclass="[^"]*"/', '', $tag);
}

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
