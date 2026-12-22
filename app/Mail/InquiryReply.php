<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * An admin's reply to a contact-form inquiry, sent from the dashboard in the language the visitor wrote in.
 */
class InquiryReply extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry, public string $reply) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('inquiryReplySubjectLabel', ['siteTitle' => __('siteTitle')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.inquiry-reply',
        );
    }
}
