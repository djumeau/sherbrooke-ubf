<?php

namespace App\Mail;

use App\Models\MediaPerson;
use App\Support\Locales;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * In French then English, asks a tagged person for permission to use a photo or video publicly, with a link to see it and answer.
 * See docs/features/05-media-library.md.
 */
class MediaPermissionRequest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $answerUrls  The person's private permission page in each language (locale => URL).
     */
    public function __construct(public MediaPerson $person, public array $answerUrls) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: Locales::inEachLanguage(fn (string $locale): string => __('permissionEmailSubjectLabel', ['siteTitle' => __('siteTitle', [], $locale)], $locale)),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.media-permission-request',
        );
    }
}
