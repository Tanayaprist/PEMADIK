<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $resetLinks,
        public int $expiresIn,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Kata Sandi Akun PEMADIK',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset',
            with: [
                'resetLinks' => $this->resetLinks,
                'expiresIn' => $this->expiresIn,
            ],
        );
    }
}
