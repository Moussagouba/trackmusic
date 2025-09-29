<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\User;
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
        // Statistiques générales
        $stats = [
            'total_users' => User::count(),
            'total_artists' => ArtistProfile::where('status', 'approved')->count(),
            'pending_artists' => ArtistProfile::where('status', 'pending')->count(),
            'total_works' => Work::published()->count(),
            'total_sales' => Purchase::count(),
            'total_revenue' => Purchase::sum('price_paid'),
            'this_month_sales' => $this->getThisMonthSales(),
            'this_month_revenue' => $this->getThisMonthRevenue(),
        ];

        // Artistes en attente de validation
        $pendingArtists = ArtistProfile::with('user')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        // Transactions récentes
        $recentTransactions = Transaction::with(['user', 'purchases.work'])
            ->latest()
            ->limit(10)
            ->get();

        // Top artistes par revenus
        $topArtists = ArtistProfile::with('user')
            ->select('artist_profiles.*', DB::raw('SUM(purchases.price_paid) as total_revenue'))
            ->join('works', 'artist_profiles.id', '=', 'works.artist_id')
            ->join('purchases', 'works.id', '=', 'purchases.work_id')
            ->where('artist_profiles.status', 'approved')
            ->groupBy('artist_profiles.id')
            ->orderBy('total_revenue', 'desc')
            ->limit(5)
            ->get();

        // Top œuvres
        $topWorks = Work::with('artist.user')
            ->published()
            ->orderBy('purchases_count', 'desc')
            ->limit(5)
            ->get();

        // Ventes par jour (7 derniers jours)
        $salesByDay = $this->getSalesByDay();

        return view('admin.dashboard', compact(
            'stats',
            'pendingArtists',
            'recentTransactions',
            'topArtists',
            'topWorks',
            'salesByDay'
        ));
    }

    private function getThisMonthSales(): int
    {
        return Purchase::whereMonth('purchased_at', now()->month)
            ->whereYear('purchased_at', now()->year)
            ->count();
    }

    private function getThisMonthRevenue(): float
    {
        return Purchase::whereMonth('purchased_at', now()->month)
            ->whereYear('purchased_at', now()->year)
            ->sum('price_paid');
    }

    private function getSalesByDay(): array
    {
        $sales = Purchase::where('purchased_at', '>=', now()->subDays(7))
            ->select(
                DB::raw('DATE(purchased_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(price_paid) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayData = $sales->firstWhere('date', $date);

            $result[] = [
                'date' => now()->subDays($i)->format('d/m'),
                'count' => $dayData ? $dayData->count : 0,
                'revenue' => $dayData ? $dayData->revenue : 0,
            ];
        }

        return $result;
    }
}