<?php

namespace App\Notifications;

use App\Models\ArtistProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArtistApproved extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ArtistProfile $artistProfile
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $artist = $this->artistProfile;

        return (new MailMessage)
            ->subject('🎉 Félicitations ! Votre compte artiste est validé')
            ->greeting('Félicitations ' . $notifiable->name . ' !')
            ->line('Votre demande de statut artiste a été approuvée !')
            ->line('Vous pouvez maintenant :')
            ->line('• **Publier vos œuvres** sur la plateforme')
            ->line('• **Fixer vos propres prix**')
            ->line('• **Accéder à votre backoffice artiste**')
            ->line('• **Suivre vos ventes et revenus**')
            ->action('Commencer à publier', route('artist.dashboard'))
            ->line('**Quelques conseils pour bien débuter :**')
            ->line('1. Complétez votre profil artiste avec une belle bio')
            ->line('2. Publiez vos meilleures œuvres en premier')
            ->line('3. Fixez des prix attractifs pour commencer')
            ->line('4. Partagez vos œuvres sur les réseaux sociaux')
            ->line('**Rappel :** La plateforme prélève une commission de 15% sur chaque vente.')
            ->line('Pour toute question, notre équipe est là pour vous aider !')
            ->salutation('Bienvenue dans la communauté TrackMusic ! 🎵');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'artist_profile_id' => $this->artistProfile->id,
            'stage_name' => $this->artistProfile->stage_name,
            'approved_at' => $this->artistProfile->approved_at?->toISOString(),
        ];
    }
}