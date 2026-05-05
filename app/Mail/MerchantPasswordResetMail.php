<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MerchantPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resetData;
    public $merchantData;

    /**
     * Create a new message instance.
     */
    public function __construct($resetData, $merchantData)
    {
        $this->resetData = $resetData;
        $this->merchantData = $merchantData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password - MONIEDC',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.merchant_reset_password',
            with: [
                'resetData' => $this->resetData,
                'merchantData' => $this->merchantData,
            ],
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
