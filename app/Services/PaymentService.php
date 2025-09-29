<?php

namespace App\Services;

use App\Contracts\PaymentProviderInterface;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Payment\PaymentStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected array $providers = [];

    public function __construct()
    {
        // Enregistrer les providers disponibles
        $this->registerProviders();
    }

    public function initiatePayment(User $user, array $items, string $provider = 'wave'): Transaction
    {
        // Calculer le montant total
        $total = $this->calculateTotal($items);

        // Créer la transaction
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'reference' => $this->generateReference(),
            'amount' => $total,
            'currency' => config('payment.default_currency'),
            'payment_provider' => $provider,
            'phone' => $user->phone,
            'status' => 'pending',
        ]);

        // Obtenir le provider
        $paymentProvider = $this->getProvider($provider);

        try {
            // Initier le paiement
            $response = $paymentProvider->initiate($transaction);

            if (!$response->success) {
                $transaction->update(['status' => 'failed']);
                throw new \Exception($response->error ?? 'Échec de l\'initiation du paiement');
            }

            // Mettre à jour la transaction avec les données du provider
            $transaction->update([
                'provider_transaction_id' => $response->transactionId,
                'payment_data' => $response->data,
            ]);

            return $transaction;

        } catch (\Exception $e) {
            $transaction->update(['status' => 'failed']);
            Log::error('Payment initiation failed', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function verifyPayment(Transaction $transaction): bool
    {
        $provider = $this->getProvider($transaction->payment_provider);
        $status = $provider->verify($transaction->reference);

        if ($status->isCompleted()) {
            DB::transaction(function () use ($transaction) {
                $transaction->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);

                // Créer les purchases
                $this->createPurchases($transaction);

                // Envoyer les notifications
                $this->sendPurchaseNotifications($transaction);
            });

            return true;
        }

        return false;
    }

    public function processRefund(Transaction $transaction): bool
    {
        if (!$transaction->canBeRefunded()) {
            return false;
        }

        $provider = $this->getProvider($transaction->payment_provider);
        $refundResponse = $provider->refund($transaction);

        if ($refundResponse->success) {
            $transaction->update(['status' => 'refunded']);
            return true;
        }

        return false;
    }

    protected function createPurchases(Transaction $transaction): void
    {
        // Récupérer les items du panier depuis les données de paiement
        $items = $transaction->payment_data['items'] ?? [];

        foreach ($items as $item) {
            $purchase = Purchase::create([
                'user_id' => $transaction->user_id,
                'work_id' => $item['work_id'],
                'transaction_id' => $transaction->id,
                'price_paid' => $item['price'],
                'currency' => $transaction->currency,
                'purchased_at' => now(),
            ]);

            // Incrémenter le compteur de ventes
            $work = \App\Models\Work::find($item['work_id']);
            if ($work) {
                $work->increment('purchases_count');
            }
        }
    }

    protected function sendPurchaseNotifications(Transaction $transaction): void
    {
        $notificationService = app(\App\Services\NotificationService::class);

        // Récupérer toutes les purchases de cette transaction
        $purchases = $transaction->purchases;

        foreach ($purchases as $purchase) {
            // Notifier l'acheteur
            $notificationService->notifyPurchaseConfirmed($purchase);

            // Notifier l'artiste
            $notificationService->notifyArtistSale($purchase);
        }
    }

    protected function calculateTotal(array $items): float
    {
        return collect($items)->sum('price');
    }

    protected function generateReference(): string
    {
        return 'TRX-' . date('Y') . '-' . strtoupper(uniqid());
    }

    protected function registerProviders(): void
    {
        // Enregistrer les providers disponibles
        $this->providers['wave'] = app(\App\Services\Payment\Providers\WaveProvider::class);
    }

    protected function getProvider(string $slug): PaymentProviderInterface
    {
        if (!isset($this->providers[$slug])) {
            throw new \Exception("Provider {$slug} not found");
        }

        return $this->providers[$slug];
    }
}