<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TechnicianPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $technician;

    /**
     * Create a new message instance.
     */
    public function __construct($data, $technician)
    {
        $this->data = $data;
        $this->technician = $technician;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password Akun Teknisi Anda',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.technician_reset_password',
            with: [
                'reset_link' => $this->data['reset_link'],
                'expires_at' => $this->data['expires_at'],
                'technician_name' => $this->technician['nama'],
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