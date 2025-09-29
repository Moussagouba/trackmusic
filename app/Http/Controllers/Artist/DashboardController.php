<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Work;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Middleware défini dans les routes
    }

    public function index()
    {
        $artist = auth()->user()->artistProfile;

        if (!$artist) {
            return redirect()->route('home')->with('error', 'Profil artiste non trouvé.');
        }

        // Statistiques générales
        $stats = [
            'total_works' => $artist->works()->published()->count(),
            'total_sales' => $artist->works()->sum('purchases_count'),
            'total_revenue' => $this->calculateTotalRevenue($artist),
            'pending_payout' => $this->calculatePendingPayout($artist),
            'this_month_sales' => $this->getThisMonthSales($artist),
            'this_month_revenue' => $this->getThisMonthRevenue($artist),
        ];

        // Top 5 œuvres
        $topWorks = $artist->works()
            ->withCount('purchases')
            ->orderBy('purchases_count', 'desc')
            ->limit(5)
            ->get();

        // Ventes par mois (12 derniers mois)
        $salesByMonth = $this->getSalesByMonth($artist);

        // Œuvres récentes
        $recentWorks = $artist->works()
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Ventes récentes
        $recentSales = Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })
        ->with(['work', 'user'])
        ->latest('purchased_at')
        ->limit(10)
        ->get();

        return view('artist.dashboard', compact(
            'artist',
            'stats',
            'topWorks',
            'salesByMonth',
            'recentWorks',
            'recentSales'
        ));
    }

    private function calculateTotalRevenue($artist): float
    {
        return Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })->sum('price_paid');
    }

    private function calculatePendingPayout($artist): float
    {
        $totalRevenue = $this->calculateTotalRevenue($artist);
        $commission = $artist->commission_rate / 100;
        return $totalRevenue * (1 - $commission);
    }

    private function getThisMonthSales($artist): int
    {
        return Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })
        ->whereMonth('purchased_at', now()->month)
        ->whereYear('purchased_at', now()->year)
        ->count();
    }

    private function getThisMonthRevenue($artist): float
    {
        return Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })
        ->whereMonth('purchased_at', now()->month)
        ->whereYear('purchased_at', now()->year)
        ->sum('price_paid');
    }

    private function getSalesByMonth($artist): array
    {
        $sales = Purchase::whereHas('work', function ($query) use ($artist) {
            $query->where('artist_id', $artist->id);
        })
        ->where('purchased_at', '>=', now()->subMonths(12))
        ->select(
            DB::raw('DATE_FORMAT(purchased_at, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(price_paid) as revenue')
        )
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Remplir les mois manquants avec des zéros
        $result = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->format('Y-m');

            $monthData = $sales->firstWhere('month', $monthKey);
            $result[] = [
                'month' => $date->format('M Y'),
                'count' => $monthData ? $monthData->count : 0,
                'revenue' => $monthData ? $monthData->revenue : 0,
            ];
        }

        return $result;
    }
}