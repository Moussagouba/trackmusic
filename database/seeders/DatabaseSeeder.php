<?php

namespace Database\Seeders;

use App\Models\ArtistProfile;
use App\Models\Category;
use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder les métadonnées et tags
        $this->call(MetadataSeeder::class);

        // Créer l'administrateur
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@trackmusic.com',
            'phone' => '+221770000000',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        // Créer un artiste approuvé
        $artistUser = User::create([
            'name' => 'Artiste Test',
            'email' => 'artist@trackmusic.com',
            'phone' => '+221771111111',
            'password' => Hash::make('password'),
            'role' => 'artist',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'bio' => 'Artiste passionné de musique africaine',
        ]);

        $artistProfile = ArtistProfile::create([
            'user_id' => $artistUser->id,
            'stage_name' => 'Afro Beat Master',
            'bio' => 'Producteur et artiste spécialisé dans la musique afrobeat et les rythmes traditionnels africains.',
            'website' => 'https://afrobeatmusic.com',
            'social_links' => [
                'instagram' => '@afrobeatmaster',
                'youtube' => 'AfroBeatMasterOfficial',
            ],
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $admin->id,
            'commission_rate' => 15.00,
        ]);

        // Créer un artiste en attente
        $pendingArtistUser = User::create([
            'name' => 'Artiste En Attente',
            'email' => 'pending@trackmusic.com',
            'phone' => '+221772222222',
            'password' => Hash::make('password'),
            'role' => 'artist',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        ArtistProfile::create([
            'user_id' => $pendingArtistUser->id,
            'stage_name' => 'Future Star',
            'bio' => 'Jeune artiste en devenir, passionné par la musique urbaine.',
            'status' => 'pending',
            'commission_rate' => 15.00,
        ]);

        // Créer un utilisateur régulier
        User::create([
            'name' => 'Utilisateur Test',
            'email' => 'user@trackmusic.com',
            'phone' => '+221773333333',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'bio' => 'Amateur de musique africaine et mondiale',
        ]);

        // Créer les catégories
        $categories = [
            // Musique
            ['name' => 'Afrobeat', 'type' => 'music', 'slug' => 'afrobeat', 'description' => 'Rythmes afrobeat traditionnels'],
            ['name' => 'Hip-Hop', 'type' => 'music', 'slug' => 'hip-hop', 'description' => 'Musique hip-hop et rap'],
            ['name' => 'Jazz', 'type' => 'music', 'slug' => 'jazz', 'description' => 'Jazz moderne et traditionnel'],
            ['name' => 'Reggae', 'type' => 'music', 'slug' => 'reggae', 'description' => 'Musique reggae et dancehall'],

            // Vidéo
            ['name' => 'Clips musicaux', 'type' => 'video', 'slug' => 'clips-musicaux', 'description' => 'Vidéos de clips musicaux'],
            ['name' => 'Documentaires', 'type' => 'video', 'slug' => 'documentaires', 'description' => 'Documentaires musicaux'],
            ['name' => 'Tutorials', 'type' => 'video', 'slug' => 'tutorials', 'description' => 'Tutoriels et formations'],

            // Ebooks
            ['name' => 'Partitions', 'type' => 'ebook', 'slug' => 'partitions', 'description' => 'Partitions musicales'],
            ['name' => 'Livres audio', 'type' => 'ebook', 'slug' => 'livres-audio', 'description' => 'Livres audio et guides'],
            ['name' => 'Méthodes', 'type' => 'ebook', 'slug' => 'methodes', 'description' => 'Méthodes d\'apprentissage'],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Créer des œuvres d'exemple pour l'artiste approuvé
        $works = [
            [
                'title' => 'Rhythmes d\'Afrique',
                'description' => 'Un voyage musical à travers les rythmes traditionnels africains. Une fusion unique de percussions ancestrales et de mélodies modernes.',
                'type' => 'music',
                'price' => 2500.00, // 2500 FCFA
                'metadata' => [
                    'duration' => 245, // 4:05
                    'bpm' => 120,
                    'genre' => 'Afrobeat',
                    'instruments' => ['Djembe', 'Kora', 'Balafon'],
                    'mood' => 'Énergique',
                ],
                'categories' => ['afrobeat'],
            ],
            [
                'title' => 'Nuit Sénégalaise',
                'description' => 'Une ballade nocturne inspirée des nuits chaudes de Dakar. Mélange de rythmes sabar et de mélodies mélancoliques.',
                'type' => 'music',
                'price' => 2000.00,
                'metadata' => [
                    'duration' => 198, // 3:18
                    'bpm' => 90,
                    'genre' => 'Afrobeat',
                    'instruments' => ['Guitare acoustique', 'Percussions', 'Voix'],
                    'mood' => 'Mélancolique',
                ],
                'categories' => ['afrobeat', 'jazz'],
            ],
            [
                'title' => 'Clip - Danse Traditionnelle',
                'description' => 'Vidéo capturant l\'essence de la danse traditionnelle sénégalaise. Un hommage aux racines culturelles africaines.',
                'type' => 'video',
                'price' => 5000.00,
                'metadata' => [
                    'duration' => 420, // 7:00
                    'resolution' => '1080p',
                    'format' => 'MP4',
                    'location' => 'Dakar, Sénégal',
                    'year' => 2024,
                ],
                'categories' => ['clips-musicaux'],
            ],
            [
                'title' => 'Guide du Djembé',
                'description' => 'Guide complet pour apprendre à jouer du djembé. Inclut partitions, techniques et exercices pratiques.',
                'type' => 'ebook',
                'price' => 15000.00,
                'metadata' => [
                    'pages' => 85,
                    'language' => 'Français',
                    'format' => 'PDF',
                    'level' => 'Débutant à Intermédiaire',
                    'includes_audio' => true,
                ],
                'categories' => ['partitions', 'methodes'],
            ],
        ];

        foreach ($works as $workData) {
            $categories = $workData['categories'];
            unset($workData['categories']);

            $work = Work::create(array_merge($workData, [
                'artist_id' => $artistProfile->id,
                'slug' => \Str::slug($workData['title']),
                'status' => 'published',
                'published_at' => now()->subDays(rand(1, 30)),
            ]));

            // Attacher les catégories
            $categoryIds = Category::whereIn('slug', $categories)->pluck('id');
            $work->categories()->attach($categoryIds);

            // Simuler des achats pour les statistiques
            $work->update([
                'purchases_count' => rand(5, 50),
                'downloads_count' => rand(3, 45),
            ]);
        }

        $this->command->info('Base de données remplie avec succès !');
        $this->command->info('Comptes de test créés :');
        $this->command->info('- Admin: admin@trackmusic.com / password');
        $this->command->info('- Artiste: artist@trackmusic.com / password');
        $this->command->info('- Utilisateur: user@trackmusic.com / password');
        $this->command->info('- Artiste en attente: pending@trackmusic.com / password');
    }
}
