<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SocialAccountLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $url,
        public string $provider,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('auth.social_link_subject', [
                'provider' => $this->providerLabel(),
                'app' => config('app.name'),
            ]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.social-account-link',
            with: [
                'userName' => $this->user->name,
                'url' => $this->url,
                'provider' => $this->providerLabel(),
                'expiresInMinutes' => 60,
            ],
        );
    }

    private function providerLabel(): string
    {
        return ucfirst($this->provider);
    }
}
