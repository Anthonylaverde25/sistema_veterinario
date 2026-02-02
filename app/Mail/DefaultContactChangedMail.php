<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DefaultContactChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $companyId;
    public $contactId;

    /**
     * Create a new message instance.
     */
    public function __construct($companyId, $contactId)
    {
        $this->companyId = $companyId;
        $this->contactId = $contactId;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Default Contact Changed',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            htmlString: 'The default contact for company ID ' . $this->companyId . ' has been changed to contact ID ' . $this->contactId,
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
