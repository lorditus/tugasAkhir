<?php

namespace App\Mail;

use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewClassActivityMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $studentName,
        public string $className,
        public string $itemType,
        public string $itemTitle,
        public ?string $description,
        public string $actionUrl,
        public CarbonInterface $publishedAt,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Germ.id] {$this->itemType} Baru: {$this->itemTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.newClassActivity');
    }
}
