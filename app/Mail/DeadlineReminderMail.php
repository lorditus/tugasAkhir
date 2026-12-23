<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DeadlineReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $studentName,
        public string $className,
        public string $itemType,
        public string $itemTitle,
        public Carbon $deadline,
        public string $actionUrl,
    ) {}

    public function envelope(): Envelope
    {
        $prefix = $this->itemType === 'Materi'
            ? "[Germ.id] Materi Baru: {$this->itemTitle}"
            : "[Germ.id] Pengingat Tenggat {$this->itemType}: {$this->itemTitle}";

        return new Envelope(
            subject: $prefix,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.deadlineReminder',
        );
    }
}
