<?php

namespace App\Mail;

use App\Models\User;
use App\Support\Locales;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent when an Admin creates an account, in French then English: a link to choose a password. No password is ever sent. See docs/features/07-inquiries.md.
 */
class AccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $setPasswordUrls  The password-reset page in each language (locale => URL), with a token for this account.
     * @param  int  $expiresInMinutes  How long the link works (config auth.passwords.*.expire).
     */
    public function __construct(public User $user, public array $setPasswordUrls, public int $expiresInMinutes) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: Locales::inEachLanguage(fn (string $locale): string => __('accountCreatedSubjectLabel', ['siteTitle' => __('siteTitle', [], $locale)], $locale)),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.account-created',
        );
    }
}
