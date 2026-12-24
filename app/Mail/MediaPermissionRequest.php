<?php

namespace App\Mail;

use App\Models\MediaPerson;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Asks a tagged person for permission to use a photo or video publicly, with a link to see it and answer.
 * See docs/features/05-media-library.md.
 */
class MediaPermissionRequest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  string  $answerUrl  The person's private permission page.
     */
    public function __construct(public MediaPerson $person, public string $answerUrl) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('permissionEmailSubjectLabel', ['siteTitle' => __('siteTitle')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.media-permission-request',
        );
    }
}
