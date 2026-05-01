<?php

namespace App\Notifications;

use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class MemoireValideNotification extends Notification
{
    use Queueable;

    public function __construct(private Memoire $memoire) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('✅ Votre mémoire a été validé')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Votre mémoire **"' . $this->memoire->titre . '"** a été validé et publié avec succès.')
            ->line('Il est maintenant accessible dans la bibliothèque numérique.')
            ->action('Voir mon mémoire', route('etudiant.memoires.show', $this->memoire))
            ->line('Félicitations !');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'        => 'valide',
            'memoire_id'  => $this->memoire->id,
            'titre'       => $this->memoire->titre,
            'message'     => 'Votre mémoire a été validé et publié.',
        ];
    }
}
