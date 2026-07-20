<?php

namespace App\Mail;

use App\Models\Intervention;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterventionAddedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Intervention $intervention,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🌱 New Intervention Added — '
                   . $this->intervention->farmer->full_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.intervention-added',
        );
    }
}