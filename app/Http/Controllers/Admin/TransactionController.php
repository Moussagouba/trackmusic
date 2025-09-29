<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {
        // Middleware défini dans les routes
    }

    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $provider = $request->get('provider', 'all');

        $transactions = Transaction::with(['user', 'purchases.work'])
            ->when($status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($provider !== 'all', function ($query) use ($provider) {
                return $query->where('payment_provider', $provider);
            })
            ->when($request->search, function ($query, $search) {
                return $query->where('reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => Transaction::count(),
            'completed' => Transaction::where('status', 'completed')->count(),
            'pending' => Transaction::where('status', 'pending')->count(),
            'failed' => Transaction::where('status', 'failed')->count(),
            'refunded' => Transaction::where('status', 'refunded')->count(),
            'total_amount' => Transaction::where('status', 'completed')->sum('amount'),
        ];

        return view('admin.transactions.index', compact('transactions', 'stats', 'status', 'provider'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'purchases.work.artist.user']);

        // Statistiques de la transaction
        $stats = [
            'total_items' => $transaction->purchases->count(),
            'total_amount' => $transaction->amount,
            'platform_fee' => $this->calculatePlatformFee($transaction),
            'artist_earnings' => $transaction->amount - $this->calculatePlatformFee($transaction),
        ];

        return view('admin.transactions.show', compact('transaction', 'stats'));
    }

    public function refund(Request $request, Transaction $transaction)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'amount' => 'nullable|numeric|min:0|max:' . $transaction->amount,
        ]);

        if ($transaction->status !== 'completed') {
            return back()->with('error', 'Seules les transactions complétées peuvent être remboursées.');
        }

        if ($transaction->refunds()->exists()) {
            return back()->with('error', 'Cette transaction a déjà été remboursée.');
        }

        $refundAmount = $request->amount ?? $transaction->amount;

        try {
            // Tenter le remboursement via Wave
            $refund = $this->paymentService->refund($transaction, $refundAmount, $request->reason);

            if ($refund->isSuccessful()) {
                $transaction->update(['status' => 'refunded']);

                // TODO: Créer un enregistrement de remboursement
                // TODO: Notifier l'utilisateur
                // TODO: Ajuster les compteurs des œuvres

                return back()->with('success', 'Remboursement effectué avec succès.');
            } else {
                return back()->with('error', 'Échec du remboursement : ' . $refund->getMessage());
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du remboursement : ' . $e->getMessage());
        }
    }

    public function markAsCompleted(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Cette transaction n\'est pas en attente.');
        }

        $transaction->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        // Créer les achats manuellement si nécessaire
        // TODO: Logique de création des purchases

        return back()->with('success', 'Transaction marquée comme complétée.');
    }

    public function markAsFailed(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Cette transaction n\'est pas en attente.');
        }

        $transaction->update(['status' => 'failed']);

        return back()->with('success', 'Transaction marquée comme échouée.');
    }

    public function retryPayment(Transaction $transaction)
    {
        if ($transaction->status !== 'failed') {
            return back()->with('error', 'Seules les transactions échouées peuvent être retentées.');
        }

        try {
            // Générer une nouvelle référence
            $newReference = 'TRX-' . date('Y') . '-' . strtoupper(uniqid());

            // Créer une nouvelle transaction
            $newTransaction = Transaction::create([
                'user_id' => $transaction->user_id,
                'reference' => $newReference,
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'payment_provider' => $transaction->payment_provider,
                'status' => 'pending',
                'phone' => $transaction->phone,
            ]);

            // Copier les achats vers la nouvelle transaction
            foreach ($transaction->purchases as $purchase) {
                $purchase->update(['transaction_id' => $newTransaction->id]);
            }

            return redirect()->route('admin.transactions.show', $newTransaction)
                ->with('success', 'Nouvelle transaction créée pour le paiement.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création de la nouvelle transaction.');
        }
    }

    private function calculatePlatformFee(Transaction $transaction): float
    {
        $total = 0;

        foreach ($transaction->purchases as $purchase) {
            $artist = $purchase->work->artist;
            $commission = $artist->commission_rate / 100;
            $total += $purchase->price_paid * $commission;
        }

        return $total;
    }
}