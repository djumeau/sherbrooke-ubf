<?php

namespace App\Mail;

use App\Models\Inquiry;
use App\Support\Locales;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * An admin's reply to a contact-form inquiry, sent from the dashboard: the reply as written, the rest in French then English.
 */
class InquiryReply extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry, public string $reply) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: Locales::inEachLanguage(fn (string $locale): string => __('inquiryReplySubjectLabel', ['siteTitle' => __('siteTitle', [], $locale)], $locale)),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.inquiry-reply',
        );
    }
}
