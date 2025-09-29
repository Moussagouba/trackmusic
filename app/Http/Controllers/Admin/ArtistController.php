<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function __construct()
    {
        // Middleware défini dans les routes
    }

    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $artists = ArtistProfile::with('user')
            ->when($status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($request->search, function ($query, $search) {
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('stage_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => ArtistProfile::count(),
            'pending' => ArtistProfile::where('status', 'pending')->count(),
            'approved' => ArtistProfile::where('status', 'approved')->count(),
            'rejected' => ArtistProfile::where('status', 'rejected')->count(),
        ];

        return view('admin.artists.index', compact('artists', 'stats', 'status'));
    }

    public function show(ArtistProfile $artist)
    {
        $artist->load(['user', 'works' => function ($query) {
            $query->withCount('purchases')->latest()->limit(10);
        }]);

        // Statistiques de l'artiste
        $stats = [
            'total_works' => $artist->works()->count(),
            'published_works' => $artist->works()->published()->count(),
            'total_sales' => $artist->works()->sum('purchases_count'),
            'total_revenue' => $artist->getTotalRevenue(),
            'commission_rate' => $artist->commission_rate,
            'platform_fees' => $artist->getTotalRevenue() * ($artist->commission_rate / 100),
            'artist_earnings' => $artist->calculatePendingPayout(),
        ];

        return view('admin.artists.show', compact('artist', 'stats'));
    }

    public function approve(Request $request, ArtistProfile $artist)
    {
        if ($artist->status !== 'pending') {
            return back()->with('error', 'Cette demande d\'artiste n\'est pas en attente.');
        }

        $artist->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'rejection_reason' => null,
        ]);

        // TODO: Envoyer notification email à l'artiste

        return back()->with('success', 'L\'artiste a été approuvé avec succès.');
    }

    public function reject(Request $request, ArtistProfile $artist)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if ($artist->status !== 'pending') {
            return back()->with('error', 'Cette demande d\'artiste n\'est pas en attente.');
        }

        $artist->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        // TODO: Envoyer notification email à l'artiste avec la raison du rejet

        return back()->with('success', 'La demande d\'artiste a été rejetée.');
    }

    public function suspend(Request $request, ArtistProfile $artist)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $artist->update([
            'status' => 'suspended',
            'rejection_reason' => $request->reason,
        ]);

        // Suspendre toutes les œuvres publiées
        $artist->works()->where('status', 'published')->update(['status' => 'suspended']);

        // TODO: Envoyer notification email à l'artiste

        return back()->with('success', 'L\'artiste a été suspendu.');
    }

    public function reactivate(Request $request, ArtistProfile $artist)
    {
        if (!in_array($artist->status, ['suspended', 'rejected'])) {
            return back()->with('error', 'Cet artiste n\'est pas suspendu.');
        }

        $artist->update([
            'status' => 'approved',
            'rejection_reason' => null,
        ]);

        // Réactiver les œuvres suspendues
        $artist->works()->where('status', 'suspended')->update(['status' => 'published']);

        return back()->with('success', 'L\'artiste a été réactivé.');
    }

    public function updateCommission(Request $request, ArtistProfile $artist)
    {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:50',
        ]);

        $artist->update([
            'commission_rate' => $request->commission_rate,
        ]);

        return back()->with('success', 'Le taux de commission a été mis à jour.');
    }
}