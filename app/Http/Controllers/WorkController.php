<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkController extends Controller
{
    /**
     * Afficher la liste des œuvres (catalogue)
     */
    public function index(Request $request)
    {
        $query = Work::published()
            ->with(['artist.user', 'categories']);

        // Filtre par type (music, video, ebook)
        if ($request->filled('type') && in_array($request->type, ['music', 'video', 'ebook'])) {
            $query->where('type', $request->type);
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filtre par artiste
        if ($request->filled('artist')) {
            $query->whereHas('artist.user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->artist}%")
                  ->orWhere('stage_name', 'like', "%{$request->artist}%");
            });
        }

        // Filtre par prix (plage)
        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->price_max);
        }

        // Filtre par date de publication
        if ($request->filled('date_from')) {
            $query->where('published_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('published_at', '<=', $request->date_to . ' 23:59:59');
        }

        // Recherche full-text avancée
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                // Recherche dans le titre (priorité haute)
                $q->where('title', 'like', "%{$search}%")
                  // Recherche dans la description
                  ->orWhere('description', 'like', "%{$search}%")
                  // Recherche dans les métadonnées JSON
                  ->orWhere('metadata->tags', 'like', "%{$search}%")
                  ->orWhere('metadata->genre', 'like', "%{$search}%")
                  // Recherche dans le nom de l'artiste
                  ->orWhereHas('artist.user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('stage_name', 'like', "%{$search}%");
                  });
            });
        }

        // Tri avancé
        $sortBy = $request->get('sort', 'relevance');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('purchases_count', 'desc')
                      ->orderBy('downloads_count', 'desc');
                break;
            case 'rating':
                // Tri par note moyenne (si système de notation implémenté)
                $query->orderBy('published_at', 'desc');
                break;
            case 'newest':
                $query->orderBy('published_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'relevance':
            default:
                // Pour la recherche, trier par pertinence (popularité + date récente)
                if ($request->filled('search')) {
                    $query->orderByRaw('
                        (purchases_count * 0.4 +
                         downloads_count * 0.3 +
                         CASE WHEN published_at > DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 0.3 ELSE 0 END) DESC
                    ');
                } else {
                    $query->orderBy('published_at', 'desc');
                }
                break;
        }

        // Pagination avec conservation des paramètres
        $perPage = $request->get('per_page', 20);
        $perPage = in_array($perPage, [12, 20, 36, 60]) ? $perPage : 20;

        $works = $query->paginate($perPage)->withQueryString();

        // Récupérer les données pour les filtres
        $categories = Category::select('id', 'name', 'slug', 'type')
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->get()
            ->groupBy('type');

        // Statistiques pour les filtres
        $stats = [
            'total_works' => $query->count(),
            'price_range' => [
                'min' => Work::published()->min('price') ?? 0,
                'max' => Work::published()->max('price') ?? 100000,
            ],
            'artists_count' => Work::published()
                ->distinct('artist_id')
                ->count('artist_id'),
        ];

        return view('catalog.index', compact('works', 'categories', 'stats'));
    }

    /**
     * Afficher le détail d'une œuvre
     */
    public function show(string $slug)
    {
        $work = Work::published()
            ->with(['artist.user', 'categories', 'files'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Vérifier si l'utilisateur a acheté cette œuvre
        $userOwns = auth()->check() && auth()->user()->hasPurchased($work);

        // Œuvres similaires (même artiste ou même catégorie)
        $similarWorks = Work::published()
            ->with(['artist.user', 'categories'])
            ->where('id', '!=', $work->id)
            ->where(function ($query) use ($work) {
                $query->where('artist_id', $work->artist_id)
                      ->orWhereHas('categories', function ($q) use ($work) {
                          $q->whereIn('categories.id', $work->categories->pluck('id'));
                      });
            })
            ->limit(6)
            ->get();

        return view('catalog.show', compact('work', 'userOwns', 'similarWorks'));
    }

    /**
     * Streaming d'aperçu (extrait audio/vidéo)
     */
    public function preview(string $slug)
    {
        $work = Work::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $previewFile = $work->previewFile;

        if (!$previewFile) {
            abort(404, 'Aperçu non disponible');
        }

        // Pour les fichiers audio, limiter à 30 secondes
        // Pour les fichiers vidéo, limiter à 60 secondes
        $maxDuration = $work->type === 'music' ? 30 : 60;

        return response()->file(
            \Storage::disk('private')->path($previewFile->file_path),
            [
                'Content-Type' => $previewFile->mime_type,
                'Accept-Ranges' => 'bytes',
                'Cache-Control' => 'public, max-age=3600',
                'Content-Disposition' => 'inline; filename="' . $previewFile->file_name . '"',
            ]
        );
    }

    /**
     * API pour la recherche en temps réel avec filtres avancés
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $type = $request->get('type');
        $category = $request->get('category');
        $limit = min($request->get('limit', 10), 50); // Max 50 résultats

        if (strlen($query) < 2 && !$type && !$category) {
            return response()->json(['results' => []]);
        }

        $worksQuery = Work::published()
            ->with(['artist.user', 'categories']);

        // Recherche textuelle
        if (strlen($query) >= 2) {
            $worksQuery->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('metadata->tags', 'like', "%{$query}%")
                  ->orWhereHas('artist.user', function ($q) use ($query) {
                      $q->where('name', 'like', "%{$query}%")
                        ->orWhere('stage_name', 'like', "%{$query}%");
                  });
            });
        }

        // Filtres
        if ($type && in_array($type, ['music', 'video', 'ebook'])) {
            $worksQuery->where('type', $type);
        }

        if ($category) {
            $worksQuery->whereHas('categories', function ($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        // Tri par pertinence pour la recherche
        if (strlen($query) >= 2) {
            $worksQuery->orderByRaw('
                CASE
                    WHEN title LIKE ? THEN 100
                    WHEN description LIKE ? THEN 50
                    WHEN metadata->"$.tags" LIKE ? THEN 30
                    ELSE 10
                END DESC,
                purchases_count DESC,
                published_at DESC
            ', ["%{$query}%", "%{$query}%", "%{$query}%"]);
        } else {
            $worksQuery->orderBy('purchases_count', 'desc')
                       ->orderBy('published_at', 'desc');
        }

        $works = $worksQuery->limit($limit)
            ->get()
            ->map(function ($work) {
                return [
                    'id' => $work->id,
                    'title' => $work->title,
                    'slug' => $work->slug,
                    'description' => Str::limit($work->description, 100),
                    'artist' => [
                        'name' => $work->artist->stage_name ?? $work->artist->user->name,
                        'slug' => $work->artist->user->slug ?? null,
                    ],
                    'price' => $work->price,
                    'currency' => 'XOF',
                    'type' => $work->type,
                    'categories' => $work->categories->map(function ($cat) {
                        return [
                            'name' => $cat->name,
                            'slug' => $cat->slug,
                        ];
                    }),
                    'cover_url' => $work->cover_image ? \Storage::url($work->cover_image) : null,
                    'published_at' => $work->published_at->format('d/m/Y'),
                    'purchases_count' => $work->purchases_count,
                    'downloads_count' => $work->downloads_count,
                ];
            });

        // Statistiques de recherche
        $stats = [
            'total_results' => $works->count(),
            'query' => $query,
            'filters' => array_filter([
                'type' => $type,
                'category' => $category,
            ]),
        ];

        return response()->json([
            'results' => $works,
            'stats' => $stats,
        ]);
    }

    /**
     * API pour les suggestions de recherche
     */
    public function suggestions(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['suggestions' => []]);
        }

        // Suggestions d'artistes
        $artists = \App\Models\ArtistProfile::where('status', 'approved')
            ->whereHas('user', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('stage_name', 'like', "%{$query}%");
            })
            ->with('user')
            ->limit(3)
            ->get()
            ->map(function ($artist) {
                return [
                    'type' => 'artist',
                    'text' => $artist->stage_name ?? $artist->user->name,
                    'url' => route('artists.show', $artist->user->slug ?? $artist->user->id),
                ];
            });

        // Suggestions de catégories
        $categories = Category::where('name', 'like', "%{$query}%")
            ->limit(3)
            ->get()
            ->map(function ($category) {
                return [
                    'type' => 'category',
                    'text' => $category->name,
                    'url' => route('catalog.index', ['category' => $category->slug]),
                ];
            });

        // Suggestions d'œuvres populaires
        $works = Work::published()
            ->where('title', 'like', "%{$query}%")
            ->orderBy('purchases_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($work) {
                return [
                    'type' => 'work',
                    'text' => $work->title,
                    'subtitle' => $work->artist->stage_name ?? $work->artist->user->name,
                    'url' => route('works.show', $work->slug),
                ];
            });

        return response()->json([
            'suggestions' => $artists->concat($categories)->concat($works),
        ]);
    }
}