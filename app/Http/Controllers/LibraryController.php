<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Download;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    /**
     * Afficher la bibliothèque de l'utilisateur
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Récupérer les achats avec les œuvres
        $purchases = Purchase::where('user_id', $user->id)
            ->with(['work.artist.user', 'transaction'])
            ->orderBy('purchased_at', 'desc')
            ->paginate(20);

        // Statistiques de la bibliothèque
        $stats = [
            'total_purchases' => $user->purchases()->count(),
            'total_spent' => $user->purchases()->sum('price_paid'),
            'total_downloads' => Download::where('user_id', $user->id)->count(),
            'recent_downloads' => Download::where('user_id', $user->id)
                ->with('work')
                ->orderBy('downloaded_at', 'desc')
                ->take(5)
                ->get(),
        ];

        // Grouper par type pour faciliter la navigation
        $purchasesByType = $purchases->groupBy(function ($purchase) {
            return $purchase->work->type;
        });

        return view('library.index', compact('purchases', 'stats', 'purchasesByType'));
    }

    /**
     * Télécharger une œuvre achetée
     */
    public function download(Purchase $purchase)
    {
        // Vérifier que l'achat appartient à l'utilisateur connecté
        if ($purchase->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que l'œuvre est toujours disponible
        if (!$purchase->work || $purchase->work->status !== 'published') {
            return redirect()->back()->with('error', 'Cette œuvre n\'est plus disponible.');
        }

        try {
            // Générer l'URL de téléchargement sécurisé
            $downloadUrl = app(\App\Services\FileService::class)->getSecureDownloadUrl($purchase);

            // Logger le téléchargement
            Download::create([
                'purchase_id' => $purchase->id,
                'user_id' => auth()->id(),
                'work_id' => $purchase->work_id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'downloaded_at' => now(),
            ]);

            // Incrémenter le compteur de téléchargements
            $purchase->work->increment('downloads_count');

            return redirect($downloadUrl);

        } catch (\Exception $e) {
            \Log::error('Erreur lors du téléchargement', [
                'purchase_id' => $purchase->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Erreur lors du téléchargement. Veuillez réessayer.');
        }
    }

    /**
     * Afficher les détails d'un achat
     */
    public function show(Purchase $purchase)
    {
        // Vérifier que l'achat appartient à l'utilisateur connecté
        if ($purchase->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $purchase->load(['work.artist.user', 'transaction', 'downloads']);

        return view('library.show', compact('purchase'));
    }

    /**
     * Afficher l'historique des téléchargements
     */
    public function downloads(Request $request)
    {
        $downloads = Download::where('user_id', auth()->id())
            ->with(['work.artist.user', 'purchase'])
            ->orderBy('downloaded_at', 'desc')
            ->paginate(20);

        return view('library.downloads', compact('downloads'));
    }

    /**
     * Re-télécharger une œuvre (si toujours disponible)
     */
    public function redownload(Download $download)
    {
        // Vérifier que le téléchargement appartient à l'utilisateur
        if ($download->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        // Vérifier que l'œuvre est toujours disponible
        if (!$download->work || $download->work->status !== 'published') {
            return redirect()->back()->with('error', 'Cette œuvre n\'est plus disponible.');
        }

        try {
            // Générer une nouvelle URL de téléchargement
            $downloadUrl = app(\App\Services\FileService::class)->getSecureDownloadUrl($download->purchase);

            // Logger le nouveau téléchargement
            Download::create([
                'purchase_id' => $download->purchase_id,
                'user_id' => auth()->id(),
                'work_id' => $download->work_id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'downloaded_at' => now(),
            ]);

            return redirect($downloadUrl)->with('success', 'Téléchargement initié.');

        } catch (\Exception $e) {
            \Log::error('Erreur lors du re-téléchargement', [
                'download_id' => $download->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Erreur lors du téléchargement. Veuillez réessayer.');
        }
    }
}