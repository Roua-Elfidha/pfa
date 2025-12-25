<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        return (new MailMessage)
                    ->subject('Réinitialisation de votre mot de passe')
                    ->greeting('Bonjour ' . $notifiable->nom)
                    ->line('Vous recevez cet email car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.')
                    ->action('Réinitialiser le mot de passe', $url)
                    ->line('Ce lien expirera dans 60 minutes.')
                    ->line('Si vous n’avez pas demandé cette réinitialisation, aucune action n’est requise.')
                    ->salutation('Cordialement, L’équipe Draexlmaier');
    }

    public function toArray($notifiable)
    {
        return [
            'token' => $this->token,
        ];
    }
}
