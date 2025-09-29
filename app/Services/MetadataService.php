<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\Work;
use App\Models\ArtistProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MetadataService
{
    /**
     * Tags musicaux populaires
     */
    protected $musicGenres = [
        'Rock', 'Pop', 'Hip-Hop', 'Rap', 'R&B', 'Soul', 'Jazz', 'Blues',
        'Reggae', 'Afrobeat', 'Highlife', 'Funk', 'Disco', 'Electronic',
        'House', 'Techno', 'Ambient', 'Classical', 'Folk', 'Country',
        'Gospel', 'Traditional', 'World Music', 'Fusion'
    ];

    /**
     * Atmosphères/humeurs
     */
    protected $moods = [
        'Happy', 'Sad', 'Energetic', 'Calm', 'Romantic', 'Angry',
        'Peaceful', 'Excited', 'Melancholic', 'Uplifting', 'Dark',
        'Bright', 'Intense', 'Relaxed', 'Dramatic', 'Playful'
    ];

    /**
     * Instruments
     */
    protected $instruments = [
        'Guitar', 'Piano', 'Drums', 'Bass', 'Violin', 'Saxophone',
        'Trumpet', 'Flute', 'Voice', 'Synth', 'Percussion', 'Strings',
        'Brass', 'Woodwind', 'Electronic', 'Acoustic', 'Electric'
    ];

    /**
     * Créer ou récupérer un tag
     */
    public function findOrCreateTag(string $name, string $type = 'general'): Tag
    {
        $slug = Str::slug($name);

        return Tag::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'type' => $type,
                'usage_count' => 0,
            ]
        );
    }

    /**
     * Attacher des tags à une entité
     */
    public function attachTags($model, array $tagNames, string $type = 'general'): void
    {
        $tagIds = [];

        foreach ($tagNames as $tagName) {
            $tag = $this->findOrCreateTag(trim($tagName), $type);
            $tagIds[] = $tag->id;

            // Incrémenter le compteur d'usage
            $tag->increment('usage_count');
        }

        // Attacher les tags au modèle
        $model->tags()->sync($tagIds);
    }

    /**
     * Mettre à jour les métadonnées d'une œuvre
     */
    public function updateWorkMetadata(Work $work, array $metadata): void
    {
        $work->update([
            'metadata' => array_merge($work->metadata ?? [], $metadata)
        ]);
    }

    /**
     * Mettre à jour les informations techniques d'une œuvre
     */
    public function updateWorkTechnicalInfo(Work $work, array $technicalInfo): void
    {
        $work->update([
            'technical_info' => array_merge($work->technical_info ?? [], $technicalInfo)
        ]);
    }

    /**
     * Mettre à jour le profil artiste avec métadonnées enrichies
     */
    public function updateArtistProfile(ArtistProfile $artist, array $data): void
    {
        $artist->update($data);

        // Attacher les genres musicaux si fournis
        if (isset($data['genres']) && is_array($data['genres'])) {
            $this->attachTags($artist, $data['genres'], 'genre');
        }

        // Attacher les influences si fournies
        if (isset($data['influences']) && is_array($data['influences'])) {
            $this->attachTags($artist, $data['influences'], 'influence');
        }
    }

    /**
     * Obtenir les suggestions de tags pour l'autocomplétion
     */
    public function getTagSuggestions(string $query, string $type = null, int $limit = 10): Collection
    {
        $queryBuilder = Tag::where('name', 'like', "%{$query}%")
            ->orderBy('usage_count', 'desc')
            ->orderBy('name')
            ->limit($limit);

        if ($type) {
            $queryBuilder->where('type', $type);
        }

        return $queryBuilder->get(['id', 'name', 'type', 'usage_count']);
    }

    /**
     * Obtenir les tags populaires par type
     */
    public function getPopularTags(string $type = null, int $limit = 20): Collection
    {
        $query = Tag::orderBy('usage_count', 'desc')
            ->orderBy('name')
            ->limit($limit);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->get();
    }

    /**
     * Analyser automatiquement les métadonnées d'une œuvre
     */
    public function analyzeWorkMetadata(Work $work): array
    {
        $metadata = [];

        // Analyser le titre pour des indices
        $title = strtolower($work->title);

        // Détecter des mots-clés dans le titre
        $detectedTags = [];

        // Recherche de genres dans le titre
        foreach ($this->musicGenres as $genre) {
            if (str_contains($title, strtolower($genre))) {
                $detectedTags[] = $genre;
            }
        }

        // Recherche d'instruments dans le titre
        foreach ($this->instruments as $instrument) {
            if (str_contains($title, strtolower($instrument))) {
                $detectedTags[] = $instrument;
            }
        }

        // Recherche d'humeurs dans le titre
        foreach ($this->moods as $mood) {
            if (str_contains($title, strtolower($mood))) {
                $detectedTags[] = $mood;
            }
        }

        $metadata['auto_detected_tags'] = array_unique($detectedTags);
        $metadata['analysis_date'] = now()->toISOString();

        return $metadata;
    }

    /**
     * Nettoyer les tags non utilisés
     */
    public function cleanupUnusedTags(): int
    {
        return Tag::where('usage_count', 0)
            ->where('created_at', '<', now()->subDays(30))
            ->delete();
    }

    /**
     * Recalculer les compteurs d'usage des tags
     */
    public function recalculateTagUsage(): void
    {
        Tag::withCount('taggables')->get()->each(function ($tag) {
            $tag->update(['usage_count' => $tag->taggables_count]);
        });
    }

    /**
     * Obtenir les statistiques des métadonnées
     */
    public function getMetadataStats(): array
    {
        return [
            'total_tags' => Tag::count(),
            'tags_by_type' => Tag::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray(),
            'most_used_tags' => Tag::orderBy('usage_count', 'desc')
                ->limit(10)
                ->get(['name', 'type', 'usage_count']),
            'works_with_metadata' => Work::whereNotNull('metadata')->count(),
            'artists_with_enhanced_profile' => ArtistProfile::whereNotNull('genres')->count(),
        ];
    }

    /**
     * Exporter les métadonnées pour analyse
     */
    public function exportMetadata(): array
    {
        return [
            'tags' => Tag::all(),
            'work_metadata' => Work::whereNotNull('metadata')
                ->select('id', 'title', 'metadata', 'tags')
                ->get(),
            'artist_metadata' => ArtistProfile::with('user')
                ->whereNotNull('genres')
                ->select('id', 'stage_name', 'genres', 'influences', 'country', 'city')
                ->get(),
        ];
    }
}