<?php

namespace App\Mail;

use App\Models\MasterList;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MasterListSyncedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public MasterList $masterList,
        public int        $synced,
        public int        $duplicates,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📋 Master List Synced — '
                   . $this->masterList->file_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.masterlist-synced',
        );
    }
}