<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Services\PayoutService;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function __construct(
        protected PayoutService $payoutService
    ) {}

    /**
     * Afficher le tableau de bord des revenus
     */
    public function index()
    {
        $artist = auth()->user()->artistProfile;

        // Statistiques générales
        $stats = $this->payoutService->getArtistRevenueStats($artist);

        // Payouts récents
        $recentPayouts = Payout::where('artist_id', $artist->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Revenus du mois en cours (ventes quotidiennes)
        $currentMonthSales = $this->getCurrentMonthDailySales($artist);

        return view('artist.revenue.index', compact(
            'stats',
            'recentPayouts',
            'currentMonthSales'
        ));
    }

    /**
     * Afficher les détails d'un payout
     */
    public function show(Payout $payout)
    {
        // Vérifier que le payout appartient à l'artiste connecté
        if ($payout->artist_id !== auth()->user()->artistProfile->id) {
            abort(403);
        }

        // Récupérer les ventes de cette période
        $sales = $this->payoutService->calculateArtistRevenue(
            $payout->artist,
            $payout->period_start,
            $payout->period_end
        );

        return view('artist.revenue.show', compact('payout', 'sales'));
    }

    /**
     * Télécharger un reçu de paiement
     */
    public function downloadReceipt(Payout $payout)
    {
        // Vérifier que le payout appartient à l'artiste connecté
        if ($payout->artist_id !== auth()->user()->artistProfile->id) {
            abort(403);
        }

        // Générer le PDF du reçu
        $pdf = app(\App\Services\InvoiceService::class)->generatePayoutReceipt($payout);

        $filename = 'reçu-paiement-' . $payout->id . '.pdf';

        return response($pdf->output())
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Obtenir les ventes quotidiennes du mois en cours
     */
    protected function getCurrentMonthDailySales($artist)
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $sales = \App\Models\Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })
        ->whereBetween('purchased_at', [$startOfMonth, $endOfMonth])
        ->selectRaw('DATE(purchased_at) as date, COUNT(*) as count, SUM(price_paid) as revenue')
        ->groupBy('date')
        ->orderBy('date')
        ->get()
        ->keyBy('date');

        // Remplir les jours manquants avec des zéros
        $dailySales = [];
        $currentDate = $startOfMonth->copy();

        while ($currentDate <= $endOfMonth) {
            $dateKey = $currentDate->format('Y-m-d');
            $dailySales[] = [
                'date' => $dateKey,
                'count' => $sales->get($dateKey)->count ?? 0,
                'revenue' => $sales->get($dateKey)->revenue ?? 0,
            ];
            $currentDate->addDay();
        }

        return $dailySales;
    }
}