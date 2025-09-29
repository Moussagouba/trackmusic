<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'icon',
        'description',
    ];

    // Relations
    public function works(): BelongsToMany
    {
        return $this->belongsToMany(Work::class, 'work_categories');
    }

    // Scopes
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Methods
    public function getWorksCount(): int
    {
        return $this->works()->count();
    }

    public function getPublishedWorksCount(): int
    {
        return $this->works()->where('status', 'published')->count();
    }
}