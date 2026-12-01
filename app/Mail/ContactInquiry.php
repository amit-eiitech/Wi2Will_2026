<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactInquiry extends Mailable
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $company,
        public readonly ?string $phone,
        public readonly string $inquiryMessage,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New contact inquiry',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-inquiry',
        );
    }
}
