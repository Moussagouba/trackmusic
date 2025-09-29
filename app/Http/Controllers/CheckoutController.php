<?php

namespace App\Http\Controllers;

use App\Models\Work;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        // Vérifier que toutes les œuvres existent et sont disponibles
        $cartItems = [];
        $total = 0;

        foreach ($cart as $workId => $item) {
            $work = Work::find($workId);
            if (!$work || $work->status !== 'published') {
                // Retirer l'œuvre invalide du panier
                unset($cart[$workId]);
                continue;
            }

            // Vérifier que l'utilisateur n'a pas déjà acheté cette œuvre
            if (auth()->check() && auth()->user()->hasPurchased($work)) {
                unset($cart[$workId]);
                continue;
            }

            $cartItems[] = [
                'work' => $work,
                'quantity' => 1,
                'price' => $work->price,
            ];
            $total += $work->price;
        }

        // Mettre à jour le panier nettoyé
        session(['cart' => $cart]);

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Aucune œuvre valide dans votre panier.');
        }

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|regex:/^\+?[0-9\s\-\(\)]+$/',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        // Préparer les items pour le paiement
        $items = [];
        foreach ($cart as $workId => $item) {
            $work = Work::find($workId);
            if ($work && $work->status === 'published') {
                $items[] = [
                    'work_id' => $workId,
                    'title' => $work->title,
                    'price' => $work->price,
                ];
            }
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Aucune œuvre valide à acheter.');
        }

        try {
            // Créer la transaction avec Wave
            $transaction = $this->paymentService->initiate(
                auth()->user(),
                $items,
                'wave' // Provider Wave
            );

            // Stocker le numéro de téléphone dans la transaction
            $transaction->update(['phone' => $request->phone]);

            // Rediriger vers la page d'attente de paiement
            return redirect()->route('checkout.wait', $transaction);

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'initialisation du paiement : ' . $e->getMessage());
        }
    }

    public function wait(\App\Models\Transaction $transaction)
    {
        // Vérifier que la transaction appartient à l'utilisateur
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        // Si la transaction est déjà complétée, rediriger vers le succès
        if ($transaction->status === 'completed') {
            return redirect()->route('checkout.success', $transaction);
        }

        // Si la transaction a échoué, rediriger avec erreur
        if ($transaction->status === 'failed') {
            return redirect()->route('checkout.failed', $transaction);
        }

        return view('checkout.wait', compact('transaction'));
    }

    public function success(\App\Models\Transaction $transaction)
    {
        // Vérifier que la transaction appartient à l'utilisateur
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        // Récupérer les achats associés
        $purchases = $transaction->purchases()->with('work.artist.user')->get();

        return view('checkout.success', compact('transaction', 'purchases'));
    }

    public function failed(\App\Models\Transaction $transaction)
    {
        // Vérifier que la transaction appartient à l'utilisateur
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.failed', compact('transaction'));
    }

    public function checkStatus(\App\Models\Transaction $transaction)
    {
        // Vérifier que la transaction appartient à l'utilisateur
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        // Vérifier le statut auprès de Wave
        $isCompleted = $this->paymentService->verify($transaction);

        return response()->json([
            'status' => $transaction->fresh()->status,
            'completed' => $isCompleted,
        ]);
    }
}