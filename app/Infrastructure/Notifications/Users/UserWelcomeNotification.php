<?php

namespace App\Infrastructure\Notifications\Users;

use App\Domain\Entities\Users\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserWelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly User $user
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to ' . config('app.name'))
            ->greeting("Hello {$this->user->getName()}!")
            ->line('Your account has been created successfully.')
            ->line('Please change your password on first login.')
            ->action('Login', url('/login'))
            ->line('Thank you for using our application!');
    }
}
