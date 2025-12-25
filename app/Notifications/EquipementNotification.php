<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class EquipementNotification extends Notification
{
    use Queueable;

    protected $message;

    /**
     * Crée une nouvelle notification.
     *
     * @param string $message
     */
    public function __construct(string $message)
    {
        $this->message = $message;
    }

    /**
     * Canaux utilisés pour la notification
     */
    public function via($notifiable)
    {
        return ['database']; // notifications stockées en BDD
    }

    /**
     * Structure des données stockées
     */
    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
        ];
    }
}
