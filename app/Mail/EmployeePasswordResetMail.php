<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployeePasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $resetUrl;
    public string $employeeName;

    public function __construct(string $resetUrl, string $employeeName)
    {
        $this->resetUrl    = $resetUrl;
        $this->employeeName = $employeeName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password - Archipelago',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.employee-password-reset',
        );
    }
}
