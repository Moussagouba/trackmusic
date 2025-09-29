<?php

namespace App\Notifications;

use App\Models\ArtistProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArtistRejected extends Notification implements ShouldQueue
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
            ->subject('ℹ️ Mise à jour de votre demande artiste')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line('Nous avons examiné votre demande de statut artiste.')
            ->line('**Statut de la demande : Rejetée**')
            ->when($artist->rejection_reason, function ($mail) use ($artist) {
                return $mail->line('**Raison du rejet :**')
                           ->line($artist->rejection_reason);
            })
            ->line('**Que faire maintenant ?**')
            ->line('• Vous pouvez modifier votre profil et soumettre une nouvelle demande')
            ->line('• Assurez-vous que votre bio présente bien votre parcours artistique')
            ->line('• Ajoutez des liens vers vos réseaux sociaux ou votre site web')
            ->line('• Soulignez vos expériences musicales pertinentes')
            ->action('Modifier mon profil', route('profile.edit'))
            ->line('**Conseils pour réussir votre nouvelle demande :**')
            ->line('• Présentez clairement votre parcours musical')
            ->line('• Montrez des exemples de votre travail')
            ->line('• Soyez honnête sur vos compétences')
            ->line('• Respectez les règles de la communauté')
            ->line('Pour toute question, contactez notre équipe : support@trackmusic.com')
            ->salutation('L\'équipe TrackMusic');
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
            'status' => 'rejected',
            'rejection_reason' => $this->artistProfile->rejection_reason,
            'rejected_at' => now()->toISOString(),
        ];
    }
}