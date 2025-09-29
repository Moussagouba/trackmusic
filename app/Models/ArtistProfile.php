<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class ArtistProfile extends Model
{
    protected $fillable = [
        'user_id',
        'stage_name',
        'bio',
        'full_bio',
        'website',
        'country',
        'city',
        'birth_date',
        'genres',
        'influences',
        'awards',
        'social_links',
        'spotify_url',
        'soundcloud_url',
        'youtube_url',
        'instagram_handle',
        'twitter_handle',
        'facebook_url',
        'status',
        'approved_at',
        'approved_by',
        'rejection_reason',
        'commission_rate',
        'metadata',
    ];

    protected $casts = [
        'social_links' => 'array',
        'genres' => 'array',
        'influences' => 'array',
        'awards' => 'array',
        'metadata' => 'array',
        'approved_at' => 'datetime',
        'birth_date' => 'date',
        'commission_rate' => 'decimal:2',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class, 'artist_id');
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class, 'artist_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Methods
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function calculatePendingPayout(): float
    {
        // Calcul des revenus en attente de paiement
        $totalRevenue = $this->works()
            ->withCount('purchases')
            ->get()
            ->sum(function ($work) {
                return $work->purchases_count * $work->price * (1 - $this->commission_rate / 100);
            });

        $paidPayouts = $this->payouts()
            ->where('status', 'completed')
            ->sum('amount');

        return max(0, $totalRevenue - $paidPayouts);
    }

    public function getTotalRevenue(): float
    {
        return $this->works()
            ->withCount('purchases')
            ->get()
            ->sum(function ($work) {
                return $work->purchases_count * $work->price;
            });
    }

    public function getTotalSales(): int
    {
        return $this->works()->sum('purchases_count');
    }

    public function getTopWorks(int $limit = 5)
    {
        return $this->works()
            ->withCount('purchases')
            ->orderBy('purchases_count', 'desc')
            ->take($limit)
            ->get();
    }
}