<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PersonnelNotification extends Notification
{
    use Queueable;

    protected $messageText;

    public function __construct($messageText)
    {
        $this->messageText = $messageText;
    }

    public function via($notifiable)
    {
        return ['database', 'mail']; // stocke en DB et envoie email
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Notification Personnel IT')
                    ->line($this->messageText);
    }

    public function toArray($notifiable)
    {
        return [
            'message' => $this->messageText
        ];
    }
}
