<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;
    public ?string $resumeAbsolutePath;
    public ?string $resumeOriginalName;

    public function __construct(array $payload, ?string $resumeAbsolutePath = null, ?string $resumeOriginalName = null)
    {
        $this->payload = $payload;
        $this->resumeAbsolutePath = $resumeAbsolutePath;
        $this->resumeOriginalName = $resumeOriginalName;
    }

    public function envelope(): Envelope
    {
        $isCareer = str_contains(strtolower($this->payload['subject'] ?? ''), 'career')
            || str_contains(strtolower($this->payload['subject'] ?? ''), 'hiring');

        $prefix = $isCareer ? '[Career Application]' : '[New Project Inquiry]';
        $subjectLine = $prefix . ' ' . ($this->payload['name'] ?? 'Website Visitor')
            . (!empty($this->payload['service_needed']) ? ' — ' . $this->payload['service_needed'] : '');

        $replyTo = !empty($this->payload['email'])
            ? [new Address($this->payload['email'], $this->payload['name'] ?? '')]
            : [];

        return new Envelope(
            subject: $subjectLine,
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry_admin',
            with: ['data' => $this->payload],
        );
    }

    public function attachments(): array
    {
        if ($this->resumeAbsolutePath && file_exists($this->resumeAbsolutePath)) {
            return [
                Attachment::fromPath($this->resumeAbsolutePath)
                    ->as($this->resumeOriginalName ?: basename($this->resumeAbsolutePath)),
            ];
        }

        return [];
    }
}
