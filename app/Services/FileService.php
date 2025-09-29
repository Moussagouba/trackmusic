<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\WorkFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    /**
     * Génère une URL de téléchargement sécurisé pour un achat
     */
    public function getSecureDownloadUrl(Purchase $purchase): string
    {
        // Vérifier que l'achat appartient bien à l'utilisateur
        if ($purchase->user_id !== auth()->id()) {
            throw new \Exception('Accès non autorisé à ce fichier');
        }

        // Vérifier que la transaction est complétée
        if ($purchase->transaction->status !== 'completed') {
            throw new \Exception('Transaction non validée');
        }

        // Récupérer le fichier principal de l'œuvre
        $workFile = $purchase->work->mainFile;

        if (!$workFile) {
            throw new \Exception('Fichier non disponible');
        }

        // Vérifier que le fichier existe physiquement
        if (!Storage::disk('private')->exists($workFile->file_path)) {
            throw new \Exception('Fichier introuvable sur le serveur');
        }

        // Générer l'URL signée avec expiration (1 heure)
        $url = Storage::disk('private')->temporaryUrl(
            $workFile->file_path,
            now()->addHour(),
            [
                'ResponseContentDisposition' => 'attachment; filename="' . $this->sanitizeFilename($workFile->file_name) . '"',
                'ResponseContentType' => $workFile->mime_type ?: 'application/octet-stream',
            ]
        );

        return $url;
    }

    /**
     * Génère une URL d'aperçu pour les extraits
     */
    public function getPreviewUrl(WorkFile $workFile): ?string
    {
        if (!$workFile || $workFile->file_type !== 'preview') {
            return null;
        }

        if (!Storage::disk('private')->exists($workFile->file_path)) {
            return null;
        }

        // URL signée valide 24h pour les previews
        return Storage::disk('private')->temporaryUrl(
            $workFile->file_path,
            now()->addDay(),
            [
                'ResponseContentType' => $workFile->mime_type ?: 'application/octet-stream',
                'ResponseCacheControl' => 'public, max-age=86400', // Cache 24h
            ]
        );
    }

    /**
     * Génère une URL pour l'image de couverture
     */
    public function getCoverUrl(string $coverPath): ?string
    {
        if (!$coverPath || !Storage::disk('public')->exists($coverPath)) {
            return null;
        }

        return Storage::disk('public')->url($coverPath);
    }

    /**
     * Nettoie le nom de fichier pour éviter les problèmes de sécurité
     */
    private function sanitizeFilename(string $filename): string
    {
        // Supprimer les caractères dangereux
        $filename = preg_replace('/[^a-zA-Z0-9\-_\.\s]/', '', $filename);

        // Limiter la longueur
        if (strlen($filename) > 255) {
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $basename = pathinfo($filename, PATHINFO_FILENAME);
            $basename = substr($basename, 0, 250 - strlen($extension));
            $filename = $basename . '.' . $extension;
        }

        return $filename;
    }

    /**
     * Vérifie si un utilisateur peut télécharger un fichier
     */
    public function canDownload(Purchase $purchase, int $userId): bool
    {
        return $purchase->user_id === $userId
            && $purchase->transaction->status === 'completed'
            && $purchase->work->mainFile !== null;
    }

    /**
     * Obtient les informations de fichier formatées
     */
    public function getFileInfo(WorkFile $workFile): array
    {
        return [
            'name' => $workFile->file_name,
            'size' => $this->formatFileSize($workFile->file_size),
            'type' => $workFile->mime_type,
            'duration' => $workFile->duration ? $this->formatDuration($workFile->duration) : null,
        ];
    }

    /**
     * Formate la taille du fichier
     */
    private function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Formate la durée en minutes:secondes
     */
    private function formatDuration(int $seconds): string
    {
        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        return sprintf('%d:%02d', $minutes, $remainingSeconds);
    }

    /**
     * Valide le type de fichier selon la configuration
     */
    public function validateFileType(string $mimeType, string $workType): bool
    {
        $allowedTypes = config("uploads.{$workType}.mime_types", []);

        return in_array($mimeType, $allowedTypes);
    }

    /**
     * Valide la taille du fichier selon la configuration
     */
    public function validateFileSize(int $size, string $workType): bool
    {
        $maxSize = config("uploads.{$workType}.max_size", 104857600); // 100MB par défaut

        return $size <= $maxSize;
    }
}