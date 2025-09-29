<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $fillable = [
        'user_id',
        'work_id',
        'transaction_id',
        'price_paid',
        'currency',
        'purchased_at',
    ];

    protected $casts = [
        'price_paid' => 'decimal:2',
        'purchased_at' => 'datetime',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByWork($query, $workId)
    {
        return $query->where('work_id', $workId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('purchased_at', '>=', now()->subDays($days));
    }

    // Methods
    public function getFormattedPrice(): string
    {
        return number_format($this->price_paid, 2) . ' ' . $this->currency;
    }

    public function canDownload(): bool
    {
        return $this->transaction->isCompleted();
    }

    public function getDownloadCount(): int
    {
        return $this->downloads()->count();
    }

    public function hasBeenDownloaded(): bool
    {
        return $this->downloads()->exists();
    }

    public function getLastDownload()
    {
        return $this->downloads()->latest('downloaded_at')->first();
    }

    public function getArtistRevenue(): float
    {
        $commission = $this->work->artist->commission_rate / 100;
        return $this->price_paid * (1 - $commission);
    }

    public function getPlatformRevenue(): float
    {
        $commission = $this->work->artist->commission_rate / 100;
        return $this->price_paid * $commission;
    }

    public function isRefundable(): bool
    {
        return $this->transaction->canBeRefunded() &&
               $this->purchased_at->diffInDays(now()) <= 30 &&
               !$this->hasBeenDownloaded();
    }
}