<?php

namespace App\Mail;

use App\Models\Farmer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DuplicateDetectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Farmer $farmer,
        public string $reason,
        public string $confidence,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '⚠ AI Duplicate Detected — '
                   . $this->farmer->full_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.duplicate-detected',
        );
    }
}