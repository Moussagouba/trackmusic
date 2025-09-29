<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration des uploads pour TrackMusic
    |--------------------------------------------------------------------------
    |
    | Configuration des contraintes d'upload pour chaque type de contenu
    |
    */

    'music' => [
        'max_size' => 104857600, // 100MB
        'mime_types' => [
            'audio/mpeg',
            'audio/wav',
            'audio/flac',
            'audio/x-flac',
        ],
        'extensions' => ['mp3', 'wav', 'flac'],
        'preview_duration' => 30, // seconds
    ],

    'video' => [
        'max_size' => 524288000, // 500MB
        'mime_types' => [
            'video/mp4',
            'video/quicktime',
            'video/x-msvideo',
        ],
        'extensions' => ['mp4', 'mov', 'avi'],
        'preview_duration' => 60, // seconds
    ],

    'ebook' => [
        'max_size' => 52428800, // 50MB
        'mime_types' => [
            'application/pdf',
            'application/epub+zip',
        ],
        'extensions' => ['pdf', 'epub'],
        'preview_pages' => 5, // first 5 pages
    ],

    'image' => [
        'max_size' => 5242880, // 5MB
        'mime_types' => [
            'image/jpeg',
            'image/png',
            'image/webp',
        ],
        'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
        'dimensions' => [
            'cover' => ['width' => 1200, 'height' => 1200],
            'avatar' => ['width' => 500, 'height' => 500],
        ],
    ],
];