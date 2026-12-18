<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminLoginOtpNotification extends Notification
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
            ->subject('Your Luxe Marketplace admin login code')
            ->greeting('Admin sign-in verification')
            ->line('Someone is signing in to the admin panel on your account. Use the code below to continue. It expires in 10 minutes.')
            ->line(new \Illuminate\Support\HtmlString(
                '<div style="font-size:32px; letter-spacing:8px; font-weight:bold; text-align:center; margin:20px 0;">'.$this->code.'</div>'
            ))
            ->line('If this wasn\'t you, change your password immediately and contact a super admin.');
    }
}
