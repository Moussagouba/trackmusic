<?php

namespace App\Notifications;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PurchaseConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Purchase $purchase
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
        $purchase = $this->purchase;
        $work = $purchase->work;
        $artist = $work->artist->user;
        $transaction = $purchase->transaction;

        return (new MailMessage)
            ->subject('🎵 Confirmation d\'achat - ' . $work->title)
            ->greeting('Bonjour ' . $notifiable->name . ' !')
            ->line('Votre achat a été confirmé avec succès !')
            ->line('**Détails de votre achat :**')
            ->line('• **Œuvre :** ' . $work->title)
            ->line('• **Artiste :** ' . $artist->name)
            ->line('• **Prix :** ' . number_format($purchase->price_paid, 0, ',', ' ') . ' ' . $transaction->currency)
            ->line('• **Référence :** ' . $transaction->reference)
            ->line('• **Date :** ' . $purchase->purchased_at->format('d/m/Y à H:i'))
            ->action('Télécharger maintenant', route('library.download', $purchase))
            ->line('Vous pouvez également accéder à votre bibliothèque à tout moment pour télécharger vos achats.')
            ->line('**Important :** Les liens de téléchargement sont valides pendant 24 heures.')
            ->line('Pour toute question, contactez notre support : support@trackmusic.com')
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
            'purchase_id' => $this->purchase->id,
            'work_title' => $this->purchase->work->title,
            'amount' => $this->purchase->price_paid,
            'currency' => $this->purchase->currency,
        ];
    }
}