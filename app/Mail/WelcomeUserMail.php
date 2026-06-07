<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeUserMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The newly registered user.
     * Public = automatically available in the Blade template as $user.
     */
    public User $user;

    /**
     * Receives the User model at the moment of registration.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * The email subject line shown in the recipient's inbox.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenue sur Safari ! ✈️',
        );
    }

    /**
     * Points to the Blade template and explicitly passes $user to it.
     * Even though public properties are auto-passed, using with: makes
     * it explicit and safe across all Laravel versions.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
            with: [
                'user' => $this->user,
            ],
        );
    }

    /**
     * No file attachments for the welcome email.
     */
    public function attachments(): array
    {
        return [];
    }
}