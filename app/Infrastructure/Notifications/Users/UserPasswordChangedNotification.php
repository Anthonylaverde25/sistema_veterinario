<?php

namespace App\Infrastructure\Notifications\Users;

use App\Domain\Entities\Users\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserPasswordChangedNotification extends Notification implements ShouldQueue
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
            ->subject('Password Changed Successfully')
            ->greeting("Hello {$this->user->getName()}!")
            ->line('Your password has been changed successfully.')
            ->line('If you did not make this change, please contact support immediately.')
            ->action('Login', url('/login'))
            ->line('Thank you for using our application!');
    }
}
