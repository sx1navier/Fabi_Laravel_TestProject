<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserRegistered extends Notification
{
    use Queueable;

    public $user;

    // pass user data
    public function __construct($user)
    {
        $this->user = $user;
    }

    // where to send (email)
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    // email content
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New User Registered')
            ->greeting('Hello Admin!')
            ->line('A new user has registered.')
            ->line('Name: ' . $this->user->name)
            ->line('Email: ' . $this->user->email)
            ->line('Thank you!');
    }
}