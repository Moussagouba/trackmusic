<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Category;
use App\Models\Work;

class HomeController extends Controller
{
    /**
     * Page d'accueil
     */
    public function index()
    {
        // Œuvres populaires (plus de ventes)
        $popularWorks = Work::published()
            ->with(['artist.user', 'categories'])
            ->orderBy('purchases_count', 'desc')
            ->limit(8)
            ->get();

        // Nouvelles œuvres
        $newWorks = Work::published()
            ->with(['artist.user', 'categories'])
            ->orderBy('published_at', 'desc')
            ->limit(8)
            ->get();

        // Artistes populaires
        $popularArtists = ArtistProfile::approved()
            ->with(['user', 'works'])
            ->withCount(['works as total_sales' => function ($query) {
                $query->published();
            }])
            ->orderBy('total_sales', 'desc')
            ->limit(6)
            ->get();

        // Statistiques générales
        $stats = [
            'total_works' => Work::published()->count(),
            'total_artists' => ArtistProfile::approved()->count(),
            'total_sales' => Work::sum('purchases_count'),
        ];

        // Catégories populaires (avec œuvres publiées)
        $popularCategories = Category::whereHas('works', function ($query) {
            $query->published();
        })
        ->withCount(['works' => function ($query) {
            $query->published();
        }])
        ->orderBy('works_count', 'desc')
        ->limit(8)
        ->get();

        return view('home', compact(
            'popularWorks',
            'newWorks',
            'popularArtists',
            'stats',
            'popularCategories'
        ));
    }
}