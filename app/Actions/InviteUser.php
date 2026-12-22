<?php

namespace App\Actions;

use App\Enums\UserRole;
use App\Mail\AccountCreated;
use App\Models\User;
use App\Support\Locales;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

/**
 * Accounts are created only by an Admin (public registration is off): from a registration request in the inbox,
 * or on the Users page. The new user chooses their own password from an email. See docs/features/07-inquiries.md
 * and docs/features/08-admin-dashboard.md.
 */
class InviteUser
{
    /**
     * Creates the account, verified, with a random password no one knows: only its owner, who receives the
     * set-password email at that address, can sign in. The caller validates the values first.
     */
    public function create(string $name, string $email, UserRole $role, string $locale): User
    {
        $user = new User(['name' => $name, 'email' => Str::lower(trim($email)), 'password' => Str::password(32)]);
        $user->forceFill(['role' => $role, 'locale' => $locale, 'email_verified_at' => now()])->save();

        return $user;
    }

    /**
     * Emails the user a link to choose their password, in their language: Fortify's password-reset page, valid
     * for config auth.passwords.*.expire minutes. False when the email could not be sent (the error is reported).
     */
    public function sendSetPasswordLink(User $user): bool
    {
        $locale = $user->locale ?? Locales::defaultLocale();
        $broker = config('fortify.passwords');

        $setPasswordUrl = route('password.reset', [
            'locale' => Locales::segmentForLocale($locale),
            'token' => Password::broker($broker)->createToken($user),
            'email' => $user->email,
        ]);

        try {
            Mail::to($user->email, $user->name)->locale($locale)
                ->send(new AccountCreated($user, $setPasswordUrl, (int) config("auth.passwords.{$broker}.expire")));
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }
}
