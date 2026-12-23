<?php

use App\Enums\PrivacyCoverage;
use App\Support\SiteFeatures;
use App\Support\WordDocument;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

/*
 * Admin-only maintenance: the production host has no SSH, so Artisan runs from here.
 * Actions are Livewire requests (POST with CSRF), so a link alone cannot trigger them.
 * It also lists the site's features (config/site-features.php), flags those the privacy policy doesn't describe yet,
 * and downloads the list as a Word document.
 * See docs/DEPLOYMENT.md.
 */
new #[Title('maintenanceLabel')] class extends Component {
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
            $this->output = __('pages/admin/maintenance.noMigrationsToRunLabel');

            return;
        }

        Artisan::call('config:clear');
        Artisan::call('migrate', ['--force' => true]);
        $this->output = Artisan::output();
    }

    /**
     * The feature list as a Word document, in the page language.
     */
    public function downloadFeatures(): StreamedResponse
    {
        Gate::authorize('use-maintenance-routes');

        $features = SiteFeatures::all();
        $flagged = $features->where('privacy', PrivacyCoverage::UpdateNeeded);

        $document = (new WordDocument(landscape: true))
            ->heading(__('pages/admin/maintenance.featuresDocumentTitleLabel', ['site' => __('siteTitle')]))
            ->paragraph(__('pages/admin/maintenance.featuresGeneratedLabel', ['date' => $this->formatDate(now())]), ['italic' => true, 'color' => '595959'])
            ->paragraph(__('pages/admin/maintenance.privacyPolicyDateLabel', ['date' => $this->formatDate(SiteFeatures::privacyPolicyUpdated())]));

        if ($flagged->isNotEmpty()) {
            $document->paragraph(
                trans_choice('pages/admin/maintenance.privacyUpdateNeededMessageLabel', $flagged->count(), ['features' => $flagged->pluck('name')->join(', ')]),
                ['bold' => true, 'color' => '7F4F00', 'shading' => 'FFF2CC'],
            );
        }

        $document->table(
            [
                __('pages/admin/maintenance.featureLabel'),
                __('pages/admin/maintenance.featureDescriptionLabel'),
                __('pages/admin/maintenance.areaLabel'),
                __('pages/admin/maintenance.featureStatusLabel'),
                __('pages/admin/maintenance.liveSinceLabel'),
                __('pages/admin/maintenance.personalDataLabel'),
                __('privacyPolicyLabel'),
            ],
            $features->map(fn (array $feature): array => [
                [$feature['name'], ['bold' => true]],
                $feature['description'],
                __("pages/admin/maintenance.areaListLabel.{$feature['area']}"),
                __("pages/admin/maintenance.statusListLabel.{$feature['status']}"),
                $this->formatDate($feature['liveSince']),
                $feature['handlesPersonalData'] ? __('pages/admin/maintenance.yesLabel') : __('pages/admin/maintenance.noLabel'),
                [$feature['privacy']->label(), match ($feature['privacy']) {
                    PrivacyCoverage::UpdateNeeded => ['bold' => true, 'fill' => 'FFE699'],
                    PrivacyCoverage::Covered, PrivacyCoverage::Reviewed => ['fill' => 'E2EFDA'],
                    default => [],
                }],
            ])->all(),
            [2000, 4400, 1200, 1100, 1300, 1000, 1700],
        );

        $contents = $document->contents();
        $fileName = Str::slug(__('pages/admin/maintenance.featuresFileNameLabel')).'-'.now()->format('Y-m-d').'.docx';

        return response()->streamDownload(function () use ($contents): void {
            echo $contents;
        }, $fileName, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
    }

    /**
     * A feature's date in the page language, or a dash when it isn't live yet.
     */
    public function formatDate(?CarbonInterface $date): string
    {
        return $date?->copy()->locale(app()->getLocale())->isoFormat('LL') ?? '—';
    }

    /**
     * @return array{migrationStatus: string, pendingMigrations: list<string>, features: \Illuminate\Support\Collection<int, array<string, mixed>>, privacyPolicyUpdated: Carbon}
     */
    public function with(): array
    {
        Artisan::call('migrate:status');

        return [
            'migrationStatus' => Artisan::output(),
            'pendingMigrations' => $this->pendingMigrations(),
            'features' => SiteFeatures::all(),
            'privacyPolicyUpdated' => SiteFeatures::privacyPolicyUpdated(),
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
        <flux:heading size="xl" level="1">{{ __('maintenanceLabel') }}</flux:heading>
        <flux:subheading>{{ __('pages/admin/maintenance.descriptionLabel') }}</flux:subheading>
    </div>

    <div class="flex flex-col gap-3">
        <div class="flex flex-wrap gap-3">
            <flux:button wire:click="clearCaches" icon="arrow-path" data-test="clear-caches-button">
                {{ __('pages/admin/maintenance.clearCachesLabel') }}
            </flux:button>

            <flux:button
                wire:click="runMigrations"
                wire:confirm="{{ __('pages/admin/maintenance.confirmPendingMigrationsLabel') }}"
                variant="primary"
                icon="circle-stack"
                :disabled="$pendingMigrations === []"
                data-test="run-migrations-button"
            >
                {{ __('pages/admin/maintenance.runMigrationsLabel') }}
            </flux:button>
        </div>

        @if ($pendingMigrations === [])
            <flux:text data-test="no-pending-migrations">
                {{ __('pages/admin/maintenance.migrationsUpToDateLabel') }}
            </flux:text>
        @else
            <div data-test="pending-migrations">
                <flux:text>{{ __('pages/admin/maintenance.migrationsWaitingToRunLabel') }}</flux:text>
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
            <flux:heading level="2" id="maintenance-output-heading">{{ __('pages/admin/maintenance.resultLabel') }}</flux:heading>
            <pre tabindex="0" aria-labelledby="maintenance-output-heading" class="overflow-x-auto rounded-lg border border-line bg-surface p-4 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent dark:border-zinc-700 dark:bg-zinc-900" data-test="maintenance-output">{{ $output }}</pre>
        </div>
    @endif

    @php($flagged = $features->where('privacy', PrivacyCoverage::UpdateNeeded))
    <div class="flex flex-col gap-4" data-test="site-features">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="max-w-3xl">
                <flux:heading level="2" id="site-features-heading">{{ __('pages/admin/maintenance.featuresHeadingLabel') }}</flux:heading>
                <flux:text class="mt-1">{{ __('pages/admin/maintenance.featuresIntroductionLabel') }}</flux:text>
            </div>

            <flux:button wire:click="downloadFeatures" icon="arrow-down-tray" data-test="download-features-button">
                {{ __('pages/admin/maintenance.downloadWordLabel') }}
            </flux:button>
        </div>

        {{-- Live features that handle personal data and went live after the privacy policy's date --}}
        @if ($flagged->isNotEmpty())
            <flux:callout variant="warning" icon="exclamation-triangle" data-test="privacy-update-needed"
                :heading="trans_choice('pages/admin/maintenance.privacyUpdateNeededMessageLabel', $flagged->count(), ['features' => $flagged->pluck('name')->join(', ')])">
                <flux:callout.text>
                    {{ __('pages/admin/maintenance.privacyUpdateHowLabel') }}
                    {{ __('pages/admin/maintenance.privacyPolicyDateLabel', ['date' => $this->formatDate($privacyPolicyUpdated)]) }}
                    <flux:callout.link :href="route('privacy')" target="_blank">{{ __('pages/admin/maintenance.openPrivacyPolicyLabel') }}</flux:callout.link>
                </flux:callout.text>
            </flux:callout>
        @else
            <flux:callout variant="success" icon="check-circle" data-test="privacy-ok"
                :heading="__('pages/admin/maintenance.privacyUpToDateLabel')">
                <flux:callout.text>{{ __('pages/admin/maintenance.privacyPolicyDateLabel', ['date' => $this->formatDate($privacyPolicyUpdated)]) }}</flux:callout.text>
            </flux:callout>
        @endif

        {{-- The wrapper scrolls instead of Flux's own scroll area, so keyboard users can focus it and scroll (WCAG 2.1.1) --}}
        <div tabindex="0" role="region" aria-labelledby="site-features-heading" class="overflow-x-auto rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent [&_ui-table-scroll-area]:overflow-visible">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>{{ __('pages/admin/maintenance.featureLabel') }}</flux:table.column>
                    <flux:table.column>{{ __('pages/admin/maintenance.areaLabel') }}</flux:table.column>
                    <flux:table.column>{{ __('pages/admin/maintenance.featureStatusLabel') }}</flux:table.column>
                    <flux:table.column>{{ __('pages/admin/maintenance.liveSinceLabel') }}</flux:table.column>
                    <flux:table.column>{{ __('pages/admin/maintenance.personalDataLabel') }}</flux:table.column>
                    <flux:table.column>{{ __('privacyPolicyLabel') }}</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($features as $feature)
                        <flux:table.row :key="'feature-'.$feature['key']" data-feature="{{ $feature['key'] }}">
                            <flux:table.cell class="whitespace-normal! min-w-64">
                                <span class="font-medium text-ink dark:text-white">{{ $feature['name'] }}</span>
                                <span class="block text-xs text-muted dark:text-zinc-400">{{ $feature['description'] }}</span>
                            </flux:table.cell>
                            <flux:table.cell>{{ __("pages/admin/maintenance.areaListLabel.{$feature['area']}") }}</flux:table.cell>
                            <flux:table.cell>{{ __("pages/admin/maintenance.statusListLabel.{$feature['status']}") }}</flux:table.cell>
                            <flux:table.cell class="whitespace-nowrap">{{ $this->formatDate($feature['liveSince']) }}</flux:table.cell>
                            <flux:table.cell>{{ $feature['handlesPersonalData'] ? __('pages/admin/maintenance.yesLabel') : __('pages/admin/maintenance.noLabel') }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$feature['privacy']->badgeColor()">{{ $feature['privacy']->label() }}</flux:badge>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <flux:heading level="2" id="migration-status-heading">{{ __('pages/admin/maintenance.migrationStatusLabel') }}</flux:heading>
        <pre tabindex="0" aria-labelledby="migration-status-heading" class="overflow-x-auto rounded-lg border border-line bg-surface p-4 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent dark:border-zinc-700 dark:bg-zinc-900">{{ $migrationStatus }}</pre>
    </div>
</section>
