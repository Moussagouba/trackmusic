<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Work;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    /**
     * Liste des artistes approuvés
     */
    public function index(Request $request)
    {
        $artists = ArtistProfile::approved()
            ->with(['user', 'works' => function ($query) {
                $query->published()->latest('published_at');
            }])
            ->withCount(['works' => function ($query) {
                $query->published();
            }])
            ->when($request->search, function ($query, $search) {
                $query->where('stage_name', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Statistiques globales
        $totalWorks = Work::published()->count();
        $totalRevenue = Work::published()->get()->sum(function ($work) {
            return $work->purchases_count * $work->price;
        });

        return view('artists.index', compact('artists', 'totalWorks', 'totalRevenue'));
    }

    /**
     * Profil public d'un artiste
     */
    public function show(string $slug)
    {
        $artist = ArtistProfile::approved()
            ->whereHas('user', function ($query) use ($slug) {
                $query->where('name', $slug); // Ou utiliser un slug dédié si ajouté plus tard
            })
            ->with(['user', 'works' => function ($query) {
                $query->published()->with(['categories']);
            }])
            ->firstOrFail();

        // Statistiques de l'artiste
        $stats = [
            'total_works' => $artist->works()->published()->count(),
            'total_sales' => $artist->works()->sum('purchases_count'),
            'total_revenue' => $artist->works()->get()->sum(function ($work) {
                return $work->purchases_count * $work->price;
            }),
        ];

        // Œuvres groupées par type
        $worksByType = $artist->works->groupBy('type');

        return view('artists.show', compact('artist', 'stats', 'worksByType'));
    }

    /**
     * API pour les statistiques publiques d'un artiste
     */
    public function stats(string $slug)
    {
        $artist = ArtistProfile::approved()
            ->whereHas('user', function ($query) use ($slug) {
                $query->where('name', $slug);
            })
            ->firstOrFail();

        $monthlyStats = Work::where('artist_id', $artist->id)
            ->selectRaw('DATE_FORMAT(published_at, "%Y-%m") as month, COUNT(*) as works_count')
            ->whereNotNull('published_at')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return response()->json([
            'total_works' => $artist->works()->published()->count(),
            'total_sales' => $artist->works()->sum('purchases_count'),
            'monthly_stats' => $monthlyStats,
        ]);
    }
}