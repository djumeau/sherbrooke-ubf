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

        Artisan::call('config:clear');
        Artisan::call('migrate', ['--force' => true]);
        $this->output = Artisan::output();
    }

    /**
     * @return array{migrationStatus: string}
     */
    public function with(): array
    {
        Artisan::call('migrate:status');

        return ['migrationStatus' => Artisan::output()];
    }
}; ?>

<section class="flex w-full flex-col gap-8">
    <div>
        <flux:heading size="xl" level="1">{{ __('Maintenance') }}</flux:heading>
        <flux:subheading>{{ __('Run after a deploy. Back up the database before running migrations.') }}</flux:subheading>
    </div>

    <div class="flex flex-wrap gap-3">
        <flux:button wire:click="clearCaches" icon="arrow-path" data-test="clear-caches-button">
            {{ __('Clear caches') }}
        </flux:button>

        <flux:button
            wire:click="runMigrations"
            wire:confirm="{{ __('Run the pending migrations? Back up the database first.') }}"
            variant="primary"
            icon="circle-stack"
            data-test="run-migrations-button"
        >
            {{ __('Run migrations') }}
        </flux:button>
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
