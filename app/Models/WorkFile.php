<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkFile extends Model
{
    protected $fillable = [
        'work_id',
        'file_type',
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
        'duration',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'duration' => 'integer',
    ];

    // Relations
    public function work(): BelongsTo
    {
        return $this->belongsTo(Work::class);
    }

    // Scopes
    public function scopeOfType($query, $type)
    {
        return $query->where('file_type', $type);
    }

    // Methods
    public function isMainFile(): bool
    {
        return $this->file_type === 'main';
    }

    public function isPreviewFile(): bool
    {
        return $this->file_type === 'preview';
    }

    public function isCoverFile(): bool
    {
        return $this->file_type === 'cover';
    }

    public function getFileUrl(): string
    {
        return \Storage::disk('private')->url($this->file_path);
    }

    public function getSignedUrl(int $minutes = 60): string
    {
        return \Storage::disk('private')->temporaryUrl(
            $this->file_path,
            now()->addMinutes($minutes)
        );
    }

    public function getFormattedSize(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getFormattedDuration(): string
    {
        if (!$this->duration) {
            return '';
        }

        $hours = floor($this->duration / 3600);
        $minutes = floor(($this->duration % 3600) / 60);
        $seconds = $this->duration % 60;

        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}