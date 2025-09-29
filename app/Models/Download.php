<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Download extends Model
{
    protected $fillable = [
        'purchase_id',
        'user_id',
        'work_id',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];

    protected $casts = [
        'downloaded_at' => 'datetime',
    ];

    // Relations
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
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

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('downloaded_at', '>=', now()->subDays($days));
    }

    // Methods
    public function getFormattedDate(): string
    {
        return $this->downloaded_at->format('d/m/Y H:i');
    }

    public function getDeviceInfo(): string
    {
        // Simple device detection based on user agent
        $userAgent = strtolower($this->user_agent);

        if (strpos($userAgent, 'mobile') !== false || strpos($userAgent, 'android') !== false) {
            return 'Mobile';
        }

        if (strpos($userAgent, 'tablet') !== false || strpos($userAgent, 'ipad') !== false) {
            return 'Tablet';
        }

        return 'Desktop';
    }

    public function getBrowserInfo(): string
    {
        $userAgent = strtolower($this->user_agent);

        if (strpos($userAgent, 'chrome') !== false) {
            return 'Chrome';
        }

        if (strpos($userAgent, 'firefox') !== false) {
            return 'Firefox';
        }

        if (strpos($userAgent, 'safari') !== false) {
            return 'Safari';
        }

        if (strpos($userAgent, 'edge') !== false) {
            return 'Edge';
        }

        return 'Autre';
    }
}