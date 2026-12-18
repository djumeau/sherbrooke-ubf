<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Locales;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Set here rather than in boot(): Fortify registers its routes while packages boot, before this provider.
        Route::pattern('locale', Locales::segmentPattern());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureLocales();
        $this->configureGates();
    }

    /**
     * What only admins may do. Used by routes through ->can('ability').
     */
    protected function configureGates(): void
    {
        Gate::define('use-maintenance-routes', fn (User $user): bool => $user->isAdmin());
    }

    /**
     * Default route() to the site's default locale outside web requests (console, queued jobs,
     * tests); the SetLocale middleware replaces it with the request's locale.
     */
    protected function configureLocales(): void
    {
        URL::defaults(['locale' => Locales::defaultSegment()]);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
