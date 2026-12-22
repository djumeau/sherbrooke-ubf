<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent when an Admin creates an account from a registration request, in the language of the request:
 * a link to choose a password. No password is ever sent. See docs/features/07-inquiries.md.
 */
class AccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  string  $setPasswordUrl  The password-reset page, with a token for this account.
     * @param  int  $expiresInMinutes  How long the link works (config auth.passwords.*.expire).
     */
    public function __construct(public User $user, public string $setPasswordUrl, public int $expiresInMinutes) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('accountCreatedSubjectLabel', ['siteTitle' => __('siteTitle')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.account-created',
        );
    }
}
