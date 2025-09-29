<?php

namespace App\Services\Payment\Providers;

use App\Contracts\PaymentProviderInterface;
use App\Models\Transaction;
use App\Services\Payment\PaymentResponse;
use App\Services\Payment\PaymentStatus;
use App\Services\Payment\RefundResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WaveProvider implements PaymentProviderInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $apiSecret;
    protected string $webhookSecret;

    public function __construct()
    {
        $this->baseUrl = config('payment.wave.base_url');
        $this->apiKey = config('payment.wave.api_key');
        $this->apiSecret = config('payment.wave.api_secret');
        $this->webhookSecret = config('payment.wave.webhook_secret');
    }

    public function initiate(Transaction $transaction): PaymentResponse
    {
        try {
            $payload = [
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'phone_number' => $transaction->phone,
                'reference' => $transaction->reference,
                'callback_url' => config('payment.wave.callback_url'),
                'description' => 'Achat TrackMusic - ' . $transaction->reference,
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/payments/initiate', $payload);

            if ($response->successful()) {
                $data = $response->json();

                return PaymentResponse::success(
                    $data['transaction_id'],
                    $data['payment_url'] ?? null,
                    $data
                );
            }

            Log::error('Wave payment initiation failed', [
                'transaction_id' => $transaction->id,
                'response' => $response->body(),
            ]);

            return PaymentResponse::error('Échec de l\'initiation du paiement Wave');

        } catch (\Exception $e) {
            Log::error('Wave payment initiation exception', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);

            return PaymentResponse::error('Erreur lors de l\'initiation du paiement');
        }
    }

    public function verify(string $reference): PaymentStatus
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->get($this->baseUrl . '/payments/' . $reference . '/status');

            if ($response->successful()) {
                $data = $response->json();

                if ($data['status'] === 'completed') {
                    return PaymentStatus::success($data['transaction_id'], $data);
                } elseif ($data['status'] === 'pending') {
                    return PaymentStatus::pending($data['transaction_id'], $data);
                } else {
                    return PaymentStatus::failed('Paiement échoué ou annulé');
                }
            }

            return PaymentStatus::failed('Impossible de vérifier le paiement');

        } catch (\Exception $e) {
            Log::error('Wave payment verification exception', [
                'reference' => $reference,
                'error' => $e->getMessage(),
            ]);

            return PaymentStatus::failed('Erreur lors de la vérification du paiement');
        }
    }

    public function refund(Transaction $transaction): RefundResponse
    {
        try {
            $payload = [
                'transaction_id' => $transaction->provider_transaction_id,
                'amount' => $transaction->amount,
                'reason' => 'Remboursement demandé par l\'utilisateur',
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/refunds', $payload);

            if ($response->successful()) {
                $data = $response->json();

                return RefundResponse::success(
                    $data['refund_id'],
                    $data
                );
            }

            Log::error('Wave refund failed', [
                'transaction_id' => $transaction->id,
                'response' => $response->body(),
            ]);

            return RefundResponse::error('Échec du remboursement');

        } catch (\Exception $e) {
            Log::error('Wave refund exception', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);

            return RefundResponse::error('Erreur lors du remboursement');
        }
    }

    public function getPaymentUrl(Transaction $transaction): string
    {
        // Wave utilise généralement des URLs de redirection
        // Cette méthode pourrait retourner l'URL de l'application mobile Wave
        return "wave://pay?amount={$transaction->amount}&currency={$transaction->currency}&reference={$transaction->reference}";
    }

    public function validateWebhook(array $data, string $signature): bool
    {
        // Implémenter la validation de signature HMAC
        $expectedSignature = hash_hmac('sha256', json_encode($data), $this->webhookSecret);

        return hash_equals($expectedSignature, $signature);
    }
}