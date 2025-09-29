<?php

namespace App\Services;

use App\Models\ArtistProfile;
use App\Models\Payout;
use App\Models\Purchase;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayoutService
{
    /**
     * Calculer les revenus d'un artiste pour une période donnée
     */
    public function calculateArtistRevenue(ArtistProfile $artist, Carbon $startDate, Carbon $endDate): array
    {
        $purchases = Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })
        ->whereBetween('purchased_at', [$startDate, $endDate])
        ->with('work')
        ->get();

        $totalSales = $purchases->sum('price_paid');
        $commission = config('payment.commission_rate', 15);
        $platformFees = $totalSales * ($commission / 100);
        $artistRevenue = $totalSales - $platformFees;

        return [
            'total_sales' => $totalSales,
            'platform_fees' => $platformFees,
            'artist_revenue' => $artistRevenue,
            'commission_rate' => $commission,
            'sales_count' => $purchases->count(),
            'purchases' => $purchases,
        ];
    }

    /**
     * Créer un payout pour un artiste
     */
    public function createPayout(ArtistProfile $artist, Carbon $startDate, Carbon $endDate): ?Payout
    {
        // Vérifier s'il y a déjà un payout pour cette période
        $existingPayout = Payout::where('artist_id', $artist->id)
            ->where('period_start', $startDate)
            ->where('period_end', $endDate)
            ->first();

        if ($existingPayout) {
            return null; // Déjà traité
        }

        $revenue = $this->calculateArtistRevenue($artist, $startDate, $endDate);

        // Ne créer un payout que s'il y a des revenus
        if ($revenue['artist_revenue'] < 1000) { // Seuil minimum de 1000 FCFA
            return null;
        }

        return Payout::create([
            'artist_id' => $artist->id,
            'amount' => $revenue['artist_revenue'],
            'currency' => 'XOF',
            'period_start' => $startDate,
            'period_end' => $endDate,
            'status' => 'pending',
            'payment_details' => [
                'total_sales' => $revenue['total_sales'],
                'platform_fees' => $revenue['platform_fees'],
                'commission_rate' => $revenue['commission_rate'],
                'sales_count' => $revenue['sales_count'],
            ],
        ]);
    }

    /**
     * Traiter les payouts mensuels pour tous les artistes
     */
    public function processMonthlyPayouts(): array
    {
        $results = [
            'processed' => 0,
            'skipped' => 0,
            'errors' => 0,
            'total_amount' => 0,
        ];

        // Période du mois dernier
        $endDate = Carbon::now()->startOfMonth();
        $startDate = $endDate->copy()->subMonth();

        $artists = ArtistProfile::where('status', 'approved')->get();

        foreach ($artists as $artist) {
            try {
                $payout = $this->createPayout($artist, $startDate, $endDate);

                if ($payout) {
                    $results['processed']++;
                    $results['total_amount'] += $payout->amount;
                } else {
                    $results['skipped']++;
                }
            } catch (\Exception $e) {
                $results['errors']++;
                \Log::error('Erreur lors du traitement du payout pour l\'artiste ' . $artist->id, [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $results;
    }

    /**
     * Marquer un payout comme payé
     */
    public function markAsPaid(Payout $payout): bool
    {
        if ($payout->status !== 'pending') {
            return false;
        }

        $payout->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        return true;
    }

    /**
     * Obtenir les statistiques de revenus d'un artiste
     */
    public function getArtistRevenueStats(ArtistProfile $artist): array
    {
        $totalRevenue = Payout::where('artist_id', $artist->id)
            ->where('status', 'completed')
            ->sum('amount');

        $pendingPayouts = Payout::where('artist_id', $artist->id)
            ->where('status', 'pending')
            ->sum('amount');

        $currentMonthRevenue = $this->calculateArtistRevenue(
            $artist,
            Carbon::now()->startOfMonth(),
            Carbon::now()
        );

        $lastMonthRevenue = $this->calculateArtistRevenue(
            $artist,
            Carbon::now()->subMonth()->startOfMonth(),
            Carbon::now()->subMonth()->endOfMonth()
        );

        return [
            'total_revenue' => $totalRevenue,
            'pending_payouts' => $pendingPayouts,
            'current_month' => $currentMonthRevenue,
            'last_month' => $lastMonthRevenue,
            'growth_percentage' => $lastMonthRevenue['artist_revenue'] > 0
                ? (($currentMonthRevenue['artist_revenue'] - $lastMonthRevenue['artist_revenue']) / $lastMonthRevenue['artist_revenue']) * 100
                : 0,
        ];
    }

    /**
     * Calculer les commissions dues à la plateforme
     */
    public function getPlatformRevenue(Carbon $startDate, Carbon $endDate): array
    {
        $purchases = Purchase::whereBetween('purchased_at', [$startDate, $endDate])->get();

        $totalSales = $purchases->sum('price_paid');
        $commission = config('payment.commission_rate', 15);
        $platformRevenue = $totalSales * ($commission / 100);

        return [
            'total_sales' => $totalSales,
            'platform_revenue' => $platformRevenue,
            'commission_rate' => $commission,
            'sales_count' => $purchases->count(),
        ];
    }
}