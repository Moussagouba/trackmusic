<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'color',
        'description',
        'usage_count',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'usage_count' => 'integer',
    ];

    /**
     * Relations polymorphiques avec les entités taggables
     */
    public function works(): MorphToMany
    {
        return $this->morphedByMany(Work::class, 'taggable');
    }

    public function artists(): MorphToMany
    {
        return $this->morphedByMany(ArtistProfile::class, 'taggable');
    }

    /**
     * Scope pour les tags populaires
     */
    public function scopePopular($query, $limit = 20)
    {
        return $query->orderBy('usage_count', 'desc')
                    ->orderBy('name')
                    ->limit($limit);
    }

    /**
     * Scope pour les tags en vedette
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Recherche par nom
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }

    /**
     * Incrémenter le compteur d'usage
     */
    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    /**
     * Décrémenter le compteur d'usage
     */
    public function decrementUsage(): void
    {
        $this->decrement('usage_count');
    }

    /**
     * Obtenir la couleur par défaut selon le type
     */
    public function getDefaultColorAttribute(): string
    {
        return match($this->type) {
            'genre' => '#3B82F6',      // Blue
            'mood' => '#8B5CF6',       // Purple
            'instrument' => '#10B981', // Green
            'artist' => '#F59E0B',     // Yellow
            'music' => '#EF4444',      // Red
            default => '#6B7280',      // Gray
        };
    }

    /**
     * Obtenir la couleur d'affichage
     */
    public function getDisplayColorAttribute(): string
    {
        return $this->color ?? $this->default_color;
    }

    /**
     * Vérifier si le tag est utilisé
     */
    public function isUsed(): bool
    {
        return $this->usage_count > 0;
    }

    /**
     * Obtenir les statistiques d'usage
     */
    public function getUsageStatsAttribute(): array
    {
        return [
            'works_count' => $this->works()->count(),
            'artists_count' => $this->artists()->count(),
            'total_usage' => $this->usage_count,
        ];
    }
}