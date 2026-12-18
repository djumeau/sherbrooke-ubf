<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Title;
use Livewire\Component;

/*
 * Admin-only maintenance: the production host has no SSH, so Artisan runs from here.
 * Actions are Livewire requests (POST with CSRF), so a link alone cannot trigger them.
 * See docs/DEPLOYMENT.md.
 */
new #[Title('Maintenance')] class extends Component {
    /**
     * Output of the last action, shown under the buttons.
     */
    public string $output = '';

    public function mount(): void
    {
        $this->output = (string) session('maintenance-output', '');
    }

    /**
     * Clearing caches also deletes this page's compiled view, so it cannot re-render in the
     * same request: the output goes through the session and the page reloads.
     */
    public function clearCaches(): void
    {
        Gate::authorize('use-maintenance-routes');

        Artisan::call('optimize:clear');
        session()->flash('maintenance-output', Artisan::output());

        $this->skipRender();
        $this->redirectRoute('maintenance');
    }

    /**
     * Clears the config cache first so new .env values (e.g. ADMIN_EMAIL) are read.
     */
    public function runMigrations(): void
    {
        Gate::authorize('use-maintenance-routes');

        // The button is disabled when nothing is pending; this also covers a stale page.
        if ($this->pendingMigrations() === []) {
            $this->output = __('No migrations to run.');

            return;
        }

        Artisan::call('config:clear');
        Artisan::call('migrate', ['--force' => true]);
        $this->output = Artisan::output();
    }

    /**
     * @return array{migrationStatus: string, pendingMigrations: list<string>}
     */
    public function with(): array
    {
        Artisan::call('migrate:status');

        return [
            'migrationStatus' => Artisan::output(),
            'pendingMigrations' => $this->pendingMigrations(),
        ];
    }

    /**
     * Migration files not yet run, found the same way as `migrate` finds them.
     *
     * @return list<string>
     */
    protected function pendingMigrations(): array
    {
        $migrator = app('migrator');

        $files = $migrator->getMigrationFiles([...$migrator->paths(), database_path('migrations')]);
        $ran = $migrator->repositoryExists() ? $migrator->getRepository()->getRan() : [];

        return array_values(array_diff(array_keys($files), $ran));
    }
}; ?>

<section class="flex w-full flex-col gap-8">
    <div>
        <flux:heading size="xl" level="1">{{ __('Maintenance') }}</flux:heading>
        <flux:subheading>{{ __('Run after a deploy. Back up the database before running migrations.') }}</flux:subheading>
    </div>

    <div class="flex flex-col gap-3">
        <div class="flex flex-wrap gap-3">
            <flux:button wire:click="clearCaches" icon="arrow-path" data-test="clear-caches-button">
                {{ __('Clear caches') }}
            </flux:button>

            <flux:button
                wire:click="runMigrations"
                wire:confirm="{{ __('Run the pending migrations? Back up the database first.') }}"
                variant="primary"
                icon="circle-stack"
                :disabled="$pendingMigrations === []"
                data-test="run-migrations-button"
            >
                {{ __('Run migrations') }}
            </flux:button>
        </div>

        @if ($pendingMigrations === [])
            <flux:text data-test="no-pending-migrations">
                {{ __('All migrations have been run. Run migrations becomes active when a new migration file is deployed.') }}
            </flux:text>
        @else
            <div data-test="pending-migrations">
                <flux:text>{{ __('Migrations waiting to run:') }}</flux:text>
                <ul class="mt-1 text-sm">
                    @foreach ($pendingMigrations as $migration)
                        <li wire:key="pending-{{ $migration }}"><code>{{ $migration }}</code></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @if ($output !== '')
        <div class="flex flex-col gap-2">
            <flux:heading level="2">{{ __('Result') }}</flux:heading>
            <pre class="overflow-x-auto rounded-lg border border-zinc-200 bg-zinc-50 p-4 text-sm dark:border-zinc-700 dark:bg-zinc-900" data-test="maintenance-output">{{ $output }}</pre>
        </div>
    @endif

    <div class="flex flex-col gap-2">
        <flux:heading level="2">{{ __('Migration status') }}</flux:heading>
        <pre class="overflow-x-auto rounded-lg border border-zinc-200 bg-zinc-50 p-4 text-sm dark:border-zinc-700 dark:bg-zinc-900">{{ $migrationStatus }}</pre>
    </div>
</section>
