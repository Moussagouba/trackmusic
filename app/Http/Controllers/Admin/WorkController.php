<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Work;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function __construct()
    {
        // Middleware défini dans les routes
    }

    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $type = $request->get('type', 'all');

        $works = Work::with(['artist.user', 'categories'])
            ->when($status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($type !== 'all', function ($query) use ($type) {
                return $query->where('type', $type);
            })
            ->when($request->search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhereHas('artist.user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest('created_at')
            ->paginate(20);

        $stats = [
            'total' => Work::count(),
            'published' => Work::where('status', 'published')->count(),
            'draft' => Work::where('status', 'draft')->count(),
            'suspended' => Work::where('status', 'suspended')->count(),
        ];

        return view('admin.works.index', compact('works', 'stats', 'status', 'type'));
    }

    public function show(Work $work)
    {
        $work->load(['artist.user', 'categories', 'files', 'purchases.user']);

        // Statistiques de l'œuvre
        $stats = [
            'total_purchases' => $work->purchases_count,
            'total_downloads' => $work->downloads_count,
            'total_revenue' => $work->purchases()->sum('price_paid'),
            'unique_buyers' => $work->purchases()->distinct('user_id')->count(),
            'average_rating' => 0, // TODO: système de notation
        ];

        // Achats récents
        $recentPurchases = $work->purchases()
            ->with('user')
            ->latest('purchased_at')
            ->limit(10)
            ->get();

        return view('admin.works.show', compact('work', 'stats', 'recentPurchases'));
    }

    public function publish(Request $request, Work $work)
    {
        if ($work->status !== 'draft') {
            return back()->with('error', 'Cette œuvre n\'est pas en brouillon.');
        }

        $work->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'L\'œuvre a été publiée.');
    }

    public function suspend(Request $request, Work $work)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if ($work->status !== 'published') {
            return back()->with('error', 'Cette œuvre n\'est pas publiée.');
        }

        $work->update([
            'status' => 'suspended',
        ]);

        // TODO: Créer un enregistrement de modération avec la raison

        // TODO: Notifier l'artiste

        return back()->with('success', 'L\'œuvre a été suspendue.');
    }

    public function reactivate(Request $request, Work $work)
    {
        if ($work->status !== 'suspended') {
            return back()->with('error', 'Cette œuvre n\'est pas suspendue.');
        }

        $work->update([
            'status' => 'published',
        ]);

        return back()->with('success', 'L\'œuvre a été réactivée.');
    }

    public function updatePrice(Request $request, Work $work)
    {
        $request->validate([
            'price' => 'required|numeric|min:0|max:100000',
        ]);

        $oldPrice = $work->price;
        $work->update([
            'price' => $request->price,
        ]);

        // TODO: Logger le changement de prix

        return back()->with('success', "Prix mis à jour de {$oldPrice} FCFA à {$request->price} FCFA.");
    }

    public function delete(Request $request, Work $work)
    {
        // Vérifier s'il y a des achats
        if ($work->purchases()->exists()) {
            return back()->with('error', 'Impossible de supprimer une œuvre qui a été achetée.');
        }

        // Supprimer les fichiers associés
        foreach ($work->files as $file) {
            // TODO: Supprimer les fichiers du stockage
            $file->delete();
        }

        $work->delete();

        return redirect()->route('admin.works.index')->with('success', 'L\'œuvre a été supprimée.');
    }
}