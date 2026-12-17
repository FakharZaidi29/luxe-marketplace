<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OtpVerificationNotification extends Notification
{
    use Queueable;

    public function __construct(public string $code)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Luxe Marketplace verification code')
            ->greeting('Verify your email')
            ->line('Use the code below to verify your email address. It expires in 10 minutes.')
            ->line(new \Illuminate\Support\HtmlString(
                '<div style="font-size:32px; letter-spacing:8px; font-weight:bold; text-align:center; margin:20px 0;">'.$this->code.'</div>'
            ))
            ->line('If you did not create an account, no further action is required.');
    }
}
