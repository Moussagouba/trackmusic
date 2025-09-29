<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Work extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'artist_id',
        'title',
        'slug',
        'description',
        'type',
        'price',
        'preview_url',
        'cover_image',
        'metadata',
        'status',
        'published_at',
        'downloads_count',
        'purchases_count',
    ];

    protected $casts = [
        'metadata' => 'array',
        'tags' => 'array',
        'technical_info' => 'array',
        'price' => 'decimal:2',
        'published_at' => 'datetime',
        'bpm' => 'integer',
    ];

    // Relations
    public function artist(): BelongsTo
    {
        return $this->belongsTo(ArtistProfile::class, 'artist_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(WorkFile::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'work_categories');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    // Accessors
    public function getMainFileAttribute()
    {
        return $this->files()->where('file_type', 'main')->first();
    }

    public function getPreviewFileAttribute()
    {
        return $this->files()->where('file_type', 'preview')->first();
    }

    public function getCoverFileAttribute()
    {
        return $this->files()->where('file_type', 'cover')->first();
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByArtist($query, $artistId)
    {
        return $query->where('artist_id', $artistId);
    }

    // Methods
    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at && $this->published_at->isPast();
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function publish(): bool
    {
        if (!$this->mainFile) {
            return false;
        }

        $this->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return true;
    }

    public function suspend(): void
    {
        $this->update(['status' => 'suspended']);
    }

    public function getRevenue(): float
    {
        return $this->purchases_count * $this->price;
    }

    public function getArtistRevenue(): float
    {
        $commission = $this->artist->commission_rate / 100;
        return $this->getRevenue() * (1 - $commission);
    }

    public function getPlatformRevenue(): float
    {
        $commission = $this->artist->commission_rate / 100;
        return $this->getRevenue() * $commission;
    }

    public function incrementPurchases(): void
    {
        $this->increment('purchases_count');
    }

    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    public function getCategoryNames(): array
    {
        return $this->categories->pluck('name')->toArray();
    }

    public function hasCategory($categoryId): bool
    {
        return $this->categories()->where('category_id', $categoryId)->exists();
    }
}