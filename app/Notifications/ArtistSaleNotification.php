<?php

namespace App\Notifications;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArtistSaleNotification extends Notification implements ShouldQueue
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
        $buyer = $purchase->user;
        $transaction = $purchase->transaction;

        // Calcul des revenus
        $commission = config('payment.commission_rate', 15);
        $artistAmount = $purchase->price_paid * (1 - $commission / 100);
        $platformFee = $purchase->price_paid * ($commission / 100);

        return (new MailMessage)
            ->subject('💰 Nouvelle vente réalisée - ' . $work->title)
            ->greeting('Félicitations ' . $notifiable->name . ' !')
            ->line('Une de vos œuvres vient d\'être vendue !')
            ->line('**Détails de la vente :**')
            ->line('• **Œuvre :** ' . $work->title)
            ->line('• **Acheteur :** ' . $buyer->name)
            ->line('• **Prix de vente :** ' . number_format($purchase->price_paid, 0, ',', ' ') . ' ' . $transaction->currency)
            ->line('• **Commission plateforme (' . $commission . '%) :** ' . number_format($platformFee, 0, ',', ' ') . ' ' . $transaction->currency)
            ->line('• **Votre revenu :** ' . number_format($artistAmount, 0, ',', ' ') . ' ' . $transaction->currency)
            ->line('• **Date :** ' . $purchase->purchased_at->format('d/m/Y à H:i'))
            ->action('Voir mes statistiques', route('artist.dashboard'))
            ->line('Les fonds seront versés selon le calendrier de paiement (généralement le 15 du mois suivant).')
            ->line('Continuez à créer du contenu de qualité !')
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
            'buyer_name' => $this->purchase->user->name,
            'amount' => $this->purchase->price_paid,
            'currency' => $this->purchase->currency,
            'sold_at' => $this->purchase->purchased_at->toISOString(),
        ];
    }
}