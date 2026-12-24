<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Locales;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Mime\Address;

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
        $this->configureMail();
    }

    /**
     * What only admins may do. Used by routes through ->can('ability').
     */
    protected function configureGates(): void
    {
        Gate::define('use-maintenance-routes', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-inquiries', fn (User $user): bool => $user->isAdmin());
        // The Users page: Leaders and Admins see the list; only Admins add, change, suspend or delete accounts.
        Gate::define('view-users', fn (User $user): bool => in_array($user->role, [UserRole::Leader, UserRole::Admin], true));
        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());
        // The media gallery: every account can browse it; Leaders and Admins manage it and see the tagged people.
        Gate::define('manage-media', fn (User $user): bool => in_array($user->role, [UserRole::Leader, UserRole::Admin], true));
    }

    /**
     * Emails are bilingual, French first. Those sent from the site's own address carry the site title in both
     * languages as the sender name ("CBU Sherbrooke / Sherbrooke UBF") instead of MAIL_FROM_NAME.
     */
    protected function configureMail(): void
    {
        Event::listen(function (MessageSending $event): void {
            $siteAddress = config('mail.from.address');

            $senders = array_map(
                fn (Address $sender): Address => $sender->getAddress() === $siteAddress
                    ? new Address($sender->getAddress(), Locales::inEachLanguage(fn (string $locale): string => __('siteTitle', [], $locale)))
                    : $sender,
                $event->message->getFrom(),
            );

            $event->message->from(...$senders);
        });

        $this->configureVerificationEmail();
        $this->configurePasswordResetEmail();
    }

    /**
     * The password-reset email, in French then English (resources/views/mail/reset-password.blade.php), with the
     * reset page in each language. The token is Laravel's.
     */
    protected function configurePasswordResetEmail(): void
    {
        ResetPassword::toMailUsing(function (User $notifiable, string $token): MailMessage {
            $resetUrls = [];

            foreach (Locales::supported() as $segment => $locale) {
                $resetUrls[$locale] = url(route('password.reset', [
                    'locale' => $segment,
                    'token' => $token,
                    'email' => $notifiable->getEmailForPasswordReset(),
                ], false));
            }

            return (new MailMessage)
                ->subject(Locales::inEachLanguage(fn (string $locale): string => __('resetEmailSubjectLabel', [], $locale)))
                ->markdown('mail.reset-password', [
                    'resetUrls' => $resetUrls,
                    'expiresInMinutes' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
                ]);
        });
    }

    /**
     * The email-verification email, in French then English (resources/views/mail/verify-email.blade.php).
     * The signed link is Laravel's.
     */
    protected function configureVerificationEmail(): void
    {
        VerifyEmail::toMailUsing(fn (object $notifiable, string $verificationUrl): MailMessage => (new MailMessage)
            ->subject(Locales::inEachLanguage(fn (string $locale): string => __('verifyEmailSubjectLabel', [], $locale)))
            ->markdown('mail.verify-email', ['verificationUrl' => $verificationUrl]));
    }

    /**
     * Default route() to the site's default locale outside web requests (console, queued jobs,
     * tests); the SetLocale middleware replaces it with the request's locale.
     */
    protected function configureLocales(): void
    {
        URL::defaults(['locale' => Locales::defaultSegment(), ...Locales::slugParameters(Locales::defaultSegment())]);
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
