<?php

namespace App\Mail;

use App\Models\CareerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CareerApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CareerApplication $application)
    {
        $this->application->loadMissing('career');
    }

    public function envelope(): Envelope
    {
        $replyTo = ! empty($this->application->email)
            ? [new Address($this->application->email, $this->application->full_name)]
            : [];

        return new Envelope(
            subject: "[Lamaran Karir Website] {$this->application->full_name} — {$this->application->position_title}",
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.career-application',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if (empty($this->application->cv_path)) {
            return [];
        }

        $fullPath = public_path($this->application->cv_path);
        if (! is_file($fullPath)) {
            return [];
        }

        return [
            Attachment::fromPath($fullPath)
                ->as($this->application->cv_original_name ?: basename($fullPath)),
        ];
    }
}
