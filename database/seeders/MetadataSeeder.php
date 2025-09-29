<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Services\MetadataService;
use Illuminate\Database\Seeder;

class MetadataSeeder extends Seeder
{
    protected $metadataService;

    public function __construct(MetadataService $metadataService)
    {
        $this->metadataService = $metadataService;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding metadata and tags...');

        // Genres musicaux
        $genres = [
            ['name' => 'Rock', 'color' => '#DC2626'],
            ['name' => 'Pop', 'color' => '#EC4899'],
            ['name' => 'Hip-Hop', 'color' => '#7C3AED'],
            ['name' => 'Rap', 'color' => '#8B5CF6'],
            ['name' => 'R&B', 'color' => '#059669'],
            ['name' => 'Soul', 'color' => '#0D9488'],
            ['name' => 'Jazz', 'color' => '#EA580C'],
            ['name' => 'Blues', 'color' => '#2563EB'],
            ['name' => 'Reggae', 'color' => '#16A34A'],
            ['name' => 'Afrobeat', 'color' => '#CA8A04'],
            ['name' => 'Highlife', 'color' => '#C2410C'],
            ['name' => 'Funk', 'color' => '#7C2D12'],
            ['name' => 'Disco', 'color' => '#BE185D'],
            ['name' => 'Electronic', 'color' => '#6B21A8'],
            ['name' => 'House', 'color' => '#3730A3'],
            ['name' => 'Techno', 'color' => '#1E40AF'],
            ['name' => 'Ambient', 'color' => '#0369A1'],
            ['name' => 'Classical', 'color' => '#92400E'],
            ['name' => 'Folk', 'color' => '#166534'],
            ['name' => 'Country', 'color' => '#9A3412'],
            ['name' => 'Gospel', 'color' => '#B91C1C'],
            ['name' => 'Traditional', 'color' => '#7C2D12'],
            ['name' => 'World Music', 'color' => '#15803D'],
            ['name' => 'Fusion', 'color' => '#7C3AED'],
        ];

        foreach ($genres as $genre) {
            Tag::firstOrCreate(
                ['slug' => \Str::slug($genre['name'])],
                [
                    'name' => $genre['name'],
                    'type' => 'genre',
                    'color' => $genre['color'],
                    'usage_count' => 0,
                    'is_featured' => true,
                ]
            );
        }

        // Atmosphères/humeurs
        $moods = [
            ['name' => 'Happy', 'color' => '#F59E0B'],
            ['name' => 'Sad', 'color' => '#3B82F6'],
            ['name' => 'Energetic', 'color' => '#EF4444'],
            ['name' => 'Calm', 'color' => '#10B981'],
            ['name' => 'Romantic', 'color' => '#EC4899'],
            ['name' => 'Angry', 'color' => '#DC2626'],
            ['name' => 'Peaceful', 'color' => '#06B6D4'],
            ['name' => 'Excited', 'color' => '#F97316'],
            ['name' => 'Melancholic', 'color' => '#6366F1'],
            ['name' => 'Uplifting', 'color' => '#84CC16'],
            ['name' => 'Dark', 'color' => '#1F2937'],
            ['name' => 'Bright', 'color' => '#FACC15'],
            ['name' => 'Intense', 'color' => '#B91C1C'],
            ['name' => 'Relaxed', 'color' => '#34D399'],
            ['name' => 'Dramatic', 'color' => '#7C3AED'],
            ['name' => 'Playful', 'color' => '#F59E0B'],
        ];

        foreach ($moods as $mood) {
            Tag::firstOrCreate(
                ['slug' => \Str::slug($mood['name'])],
                [
                    'name' => $mood['name'],
                    'type' => 'mood',
                    'color' => $mood['color'],
                    'usage_count' => 0,
                    'is_featured' => true,
                ]
            );
        }

        // Instruments
        $instruments = [
            ['name' => 'Guitar', 'color' => '#92400E'],
            ['name' => 'Piano', 'color' => '#1F2937'],
            ['name' => 'Drums', 'color' => '#DC2626'],
            ['name' => 'Bass', 'color' => '#7C2D12'],
            ['name' => 'Violin', 'color' => '#92400E'],
            ['name' => 'Saxophone', 'color' => '#EA580C'],
            ['name' => 'Trumpet', 'color' => '#D97706'],
            ['name' => 'Flute', 'color' => '#65A30D'],
            ['name' => 'Voice', 'color' => '#EC4899'],
            ['name' => 'Synth', 'color' => '#8B5CF6'],
            ['name' => 'Percussion', 'color' => '#C2410C'],
            ['name' => 'Strings', 'color' => '#92400E'],
            ['name' => 'Brass', 'color' => '#D97706'],
            ['name' => 'Woodwind', 'color' => '#059669'],
            ['name' => 'Electronic', 'color' => '#7C3AED'],
            ['name' => 'Acoustic', 'color' => '#92400E'],
            ['name' => 'Electric', 'color' => '#2563EB'],
        ];

        foreach ($instruments as $instrument) {
            Tag::firstOrCreate(
                ['slug' => \Str::slug($instrument['name'])],
                [
                    'name' => $instrument['name'],
                    'type' => 'instrument',
                    'color' => $instrument['color'],
                    'usage_count' => 0,
                    'is_featured' => true,
                ]
            );
        }

        // Tags musicaux populaires
        $musicTags = [
            'Vocal', 'Instrumental', 'Live', 'Studio', 'Remix', 'Original',
            'Cover', 'Acoustic', 'Electric', 'Slow', 'Fast', 'Dance',
            'Chill', 'Party', 'Workout', 'Meditation', 'Background',
            'Lyrics', 'No Lyrics', 'English', 'French', 'Local Language',
            'African', 'Western', 'Traditional', 'Modern', 'Vintage',
        ];

        foreach ($musicTags as $tagName) {
            Tag::firstOrCreate(
                ['slug' => \Str::slug($tagName)],
                [
                    'name' => $tagName,
                    'type' => 'music',
                    'usage_count' => 0,
                    'is_featured' => false,
                ]
            );
        }

        $this->command->info('Metadata seeded successfully!');
        $this->command->info('Created ' . Tag::count() . ' tags');
    }
}