<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\ArtistProfile;
use App\Notifications\PurchaseConfirmed;
use App\Notifications\ArtistSaleNotification;
use App\Notifications\ArtistApproved;
use App\Notifications\ArtistRejected;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /**
     * Notifier l'acheteur de la confirmation d'achat
     */
    public function notifyPurchaseConfirmed(Purchase $purchase): void
    {
        $purchase->user->notify(new PurchaseConfirmed($purchase));
    }

    /**
     * Notifier l'artiste d'une nouvelle vente
     */
    public function notifyArtistSale(Purchase $purchase): void
    {
        $artist = $purchase->work->artist->user;
        $artist->notify(new ArtistSaleNotification($purchase));
    }

    /**
     * Notifier l'approbation d'un artiste
     */
    public function notifyArtistApproved(ArtistProfile $artistProfile): void
    {
        $artistProfile->user->notify(new ArtistApproved($artistProfile));
    }

    /**
     * Notifier le rejet d'un artiste
     */
    public function notifyArtistRejected(ArtistProfile $artistProfile): void
    {
        $artistProfile->user->notify(new ArtistRejected($artistProfile));
    }

    /**
     * Notifier tous les événements liés à un achat
     */
    public function notifyPurchaseEvents(Purchase $purchase): void
    {
        // Notifier l'acheteur
        $this->notifyPurchaseConfirmed($purchase);

        // Notifier l'artiste
        $this->notifyArtistSale($purchase);
    }

    /**
     * Notifier la validation/rejet d'un artiste
     */
    public function notifyArtistStatusChange(ArtistProfile $artistProfile): void
    {
        if ($artistProfile->status === 'approved') {
            $this->notifyArtistApproved($artistProfile);
        } elseif ($artistProfile->status === 'rejected') {
            $this->notifyArtistRejected($artistProfile);
        }
    }

    /**
     * Envoyer une notification personnalisée
     */
    public function sendCustomNotification($user, string $subject, string $message, ?string $actionUrl = null, ?string $actionText = null): void
    {
        Notification::send($user, new class($subject, $message, $actionUrl, $actionText) extends \Illuminate\Notifications\Notification {
            public function __construct(
                public string $subject,
                public string $message,
                public ?string $actionUrl,
                public ?string $actionText
            ) {}

            public function via($notifiable): array
            {
                return ['mail'];
            }

            public function toMail($notifiable)
            {
                $mail = (new \Illuminate\Notifications\Messages\MailMessage)
                    ->subject($this->subject)
                    ->greeting('Bonjour ' . $notifiable->name)
                    ->line($this->message);

                if ($this->actionUrl && $this->actionText) {
                    $mail->action($this->actionText, $this->actionUrl);
                }

                return $mail->salutation('L\'équipe TrackMusic');
            }
        });
    }

    /**
     * Notifier un administrateur d'un événement important
     */
    public function notifyAdmin(string $subject, string $message, array $context = []): void
    {
        $admins = \App\Models\User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $this->sendCustomNotification(
                $admin,
                $subject,
                $message . "\n\n" . json_encode($context, JSON_PRETTY_PRINT),
                route('admin.dashboard'),
                'Voir le panneau d\'administration'
            );
        }
    }
}