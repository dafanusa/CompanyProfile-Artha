<?php

namespace App\Mail;

use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactInquiry $inquiry)
    {
        $this->inquiry->loadMissing('service');
    }

    public function envelope(): Envelope
    {
        $serviceName = $this->inquiry->service?->title
            ?? ($this->inquiry->service_interest ?: 'Konsultasi Proyek');

        $replyTo = ! empty($this->inquiry->email)
            ? [new Address($this->inquiry->email, $this->inquiry->full_name)]
            : [];

        return new Envelope(
            subject: "[Penawaran Proyek Website] {$this->inquiry->full_name} — {$serviceName}",
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if (empty($this->inquiry->attachment_path)) {
            return [];
        }

        $fullPath = public_path($this->inquiry->attachment_path);
        if (! is_file($fullPath)) {
            return [];
        }

        return [
            Attachment::fromPath($fullPath)
                ->as($this->inquiry->attachment_original_name ?: basename($fullPath)),
        ];
    }
}
