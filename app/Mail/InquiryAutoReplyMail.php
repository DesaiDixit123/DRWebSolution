<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryAutoReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function envelope(): Envelope
    {
        $isCareer = str_contains(strtolower($this->payload['subject'] ?? ''), 'career')
            || str_contains(strtolower($this->payload['subject'] ?? ''), 'hiring');

        return new Envelope(
            subject: $isCareer
                ? 'We received your application — DnrCodex Careers'
                : 'Thank you for contacting DnrCodex — We received your inquiry',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry_autoreply',
            with: ['data' => $this->payload],
        );
    }
}
