<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function generateInvoice(Purchase $purchase): string
    {
        $transaction = $purchase->transaction;
        $user = $purchase->user;
        $work = $purchase->work;
        $artist = $work->artist;

        // Calculs
        $subtotal = $purchase->price_paid;
        $platformFee = $subtotal * ($artist->commission_rate / 100);
        $artistAmount = $subtotal - $platformFee;

        // Données pour le template
        $data = [
            'invoice_number' => $this->generateInvoiceNumber($purchase),
            'invoice_date' => $purchase->purchased_at->format('d/m/Y'),
            'due_date' => $purchase->purchased_at->format('d/m/Y'),

            // Informations acheteur
            'customer' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],

            // Informations vendeur
            'seller' => [
                'name' => 'TrackMusic',
                'email' => 'contact@trackmusic.com',
                'phone' => '+221 XX XXX XX XX',
                'address' => 'Dakar, Sénégal',
            ],

            // Détails de la transaction
            'transaction' => [
                'reference' => $transaction->reference,
                'payment_method' => 'Wave Mobile Money',
                'payment_date' => $transaction->paid_at?->format('d/m/Y H:i'),
            ],

            // Articles
            'items' => [
                [
                    'description' => $work->title,
                    'artist' => $artist->stage_name ?? $artist->user->name,
                    'type' => ucfirst($work->type),
                    'quantity' => 1,
                    'unit_price' => $purchase->price_paid,
                    'total' => $purchase->price_paid,
                ]
            ],

            // Totaux
            'subtotal' => $subtotal,
            'platform_fee' => $platformFee,
            'artist_amount' => $artistAmount,
            'total' => $subtotal,

            // Informations légales
            'legal' => [
                'company_name' => 'TrackMusic SARL',
                'tax_id' => 'SN123456789',
                'registration' => 'RCCM: SN-DKR-2024-B-12345',
            ],
        ];

        // Générer le PDF
        $pdf = Pdf::loadView('invoices.template', $data);

        // Nom du fichier
        $filename = 'invoice_' . $purchase->id . '_' . $transaction->reference . '.pdf';
        $path = 'invoices/' . $filename;

        // Sauvegarder le PDF
        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    public function getInvoiceUrl(Purchase $purchase): string
    {
        $path = $this->getInvoicePath($purchase);

        // Si la facture n'existe pas, la générer
        if (!Storage::disk('public')->exists($path)) {
            $path = $this->generateInvoice($purchase);
        }

        return asset('storage/' . $path);
    }

    public function getInvoicePath(Purchase $purchase): string
    {
        return 'invoices/invoice_' . $purchase->id . '_' . $purchase->transaction->reference . '.pdf';
    }

    public function generateReceipt(Transaction $transaction): string
    {
        $user = $transaction->user;
        $purchases = $transaction->purchases;

        $data = [
            'receipt_number' => 'RCP-' . $transaction->id . '-' . date('Y'),
            'receipt_date' => $transaction->paid_at?->format('d/m/Y H:i') ?? now()->format('d/m/Y H:i'),

            // Informations acheteur
            'customer' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],

            // Transaction
            'transaction' => [
                'reference' => $transaction->reference,
                'payment_method' => 'Wave Mobile Money',
                'total_amount' => $transaction->amount,
                'currency' => $transaction->currency,
            ],

            // Articles achetés
            'items' => $purchases->map(function ($purchase) {
                return [
                    'title' => $purchase->work->title,
                    'artist' => $purchase->work->artist->stage_name ?? $purchase->work->artist->user->name,
                    'type' => ucfirst($purchase->work->type),
                    'price' => $purchase->price_paid,
                ];
            }),

            // Informations légales
            'legal' => [
                'company_name' => 'TrackMusic SARL',
                'message' => 'Merci pour votre achat ! Vos œuvres sont maintenant disponibles dans votre bibliothèque.',
            ],
        ];

        // Générer le PDF
        $pdf = Pdf::loadView('invoices.receipt', $data);

        // Nom du fichier
        $filename = 'receipt_' . $transaction->id . '_' . $transaction->reference . '.pdf';
        $path = 'receipts/' . $filename;

        // Sauvegarder le PDF
        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    public function getReceiptUrl(Transaction $transaction): string
    {
        $path = $this->getReceiptPath($transaction);

        // Si le reçu n'existe pas, le générer
        if (!Storage::disk('public')->exists($path)) {
            $path = $this->generateReceipt($transaction);
        }

        return asset('storage/' . $path);
    }

    public function getReceiptPath(Transaction $transaction): string
    {
        return 'receipts/receipt_' . $transaction->id . '_' . $transaction->reference . '.pdf';
    }

    private function generateInvoiceNumber(Purchase $purchase): string
    {
        return 'INV-' . date('Y') . '-' . str_pad($purchase->id, 6, '0', STR_PAD_LEFT);
    }
}