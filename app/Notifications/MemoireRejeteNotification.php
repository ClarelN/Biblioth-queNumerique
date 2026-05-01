<?php

namespace App\Notifications;

use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class MemoireRejeteNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Memoire $memoire,
        private string  $commentaire
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('❌ Votre mémoire a été rejeté')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Votre mémoire **"' . $this->memoire->titre . '"** a été rejeté.')
            ->line('**Motif :** ' . $this->commentaire)
            ->line('Vous pouvez corriger votre travail et soumettre une nouvelle version.')
            ->action('Corriger mon mémoire', route('etudiant.memoires.show', $this->memoire))
            ->line('Courage !');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'        => 'rejete',
            'memoire_id'  => $this->memoire->id,
            'titre'       => $this->memoire->titre,
            'message'     => 'Votre mémoire a été rejeté. Motif : ' . $this->commentaire,
        ];
    }
}
