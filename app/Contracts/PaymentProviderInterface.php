<?php

namespace App\Contracts;

use App\Models\Transaction;
use App\Services\Payment\PaymentResponse;
use App\Services\Payment\PaymentStatus;
use App\Services\Payment\RefundResponse;

interface PaymentProviderInterface
{
    /**
     * Initier un paiement
     *
     * @param Transaction $transaction
     * @return PaymentResponse
     */
    public function initiate(Transaction $transaction): PaymentResponse;

    /**
     * Vérifier le statut d'un paiement
     *
     * @param string $reference
     * @return PaymentStatus
     */
    public function verify(string $reference): PaymentStatus;

    /**
     * Traiter un remboursement
     *
     * @param Transaction $transaction
     * @return RefundResponse
     */
    public function refund(Transaction $transaction): RefundResponse;

    /**
     * Obtenir l'URL de redirection pour le paiement
     *
     * @param Transaction $transaction
     * @return string
     */
    public function getPaymentUrl(Transaction $transaction): string;

    /**
     * Valider les données du webhook
     *
     * @param array $data
     * @param string $signature
     * @return bool
     */
    public function validateWebhook(array $data, string $signature): bool;
}