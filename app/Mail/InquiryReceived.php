<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Copy of a new contact-form inquiry, sent to the address set on the dashboard.
 * Replying to it from a mail app writes to the visitor.
 */
class InquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->inquiry->email, $this->inquiry->name)],
            subject: __('newInquirySubjectLabel', ['category' => $this->inquiry->category->label()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.inquiry-received',
        );
    }
}
