<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class MagicInviteNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $firstName, public string $link) {}

    public function via($notifiable) { return ['mail']; }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('You\'re invited – Join the platform')
            ->greeting('Hi ' . $this->firstName . ',')
            ->line('You have been invited to join our platform.')
            ->action('Join via Magic Link', $this->link)
            ->line('This link will expire in 30 minutes.');
    }
}
