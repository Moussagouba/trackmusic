<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;

class TestPurchasesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer des utilisateurs et œuvres existants
        $users = User::where('role', 'user')->take(3)->get();
        $works = Work::published()->take(3)->get();

        if ($users->isEmpty() || $works->isEmpty()) {
            $this->command->info('Pas d\'utilisateur ou d\'œuvre disponible pour créer des achats de test');
            return;
        }

        // Créer quelques achats sur les derniers jours
        $purchases = [
            ['days_ago' => 0, 'amount' => 5000],  // Aujourd'hui
            ['days_ago' => 1, 'amount' => 7500],  // Hier
            ['days_ago' => 2, 'amount' => 3000],  // 2 jours
            ['days_ago' => 3, 'amount' => 10000], // 3 jours
            ['days_ago' => 4, 'amount' => 2500],  // 4 jours
            ['days_ago' => 5, 'amount' => 8000],  // 5 jours
            ['days_ago' => 6, 'amount' => 4500],  // 6 jours
        ];

        foreach ($purchases as $index => $purchase) {
            // Utiliser différents utilisateurs et œuvres pour chaque achat
            $userIndex = $index % $users->count();
            $workIndex = $index % $works->count();

            $user = $users[$userIndex];
            $work = $works[$workIndex];

            // Vérifier si cet achat existe déjà
            $existingPurchase = Purchase::where('user_id', $user->id)
                ->where('work_id', $work->id)
                ->first();

            if ($existingPurchase) {
                $this->command->info("Achat déjà existant pour user {$user->id} et work {$work->id}, ignoré");
                continue;
            }

            // Créer la transaction
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'reference' => 'TEST-' . now()->subDays($purchase['days_ago'])->format('Ymd') . '-' . $index . rand(100, 999),
                'amount' => $purchase['amount'],
                'currency' => 'XOF',
                'payment_provider' => 'wave',
                'status' => 'completed',
                'phone' => $user->phone ?? '771234567',
                'paid_at' => now()->subDays($purchase['days_ago']),
                'created_at' => now()->subDays($purchase['days_ago']),
                'updated_at' => now()->subDays($purchase['days_ago']),
            ]);

            // Créer l'achat
            Purchase::create([
                'user_id' => $user->id,
                'work_id' => $work->id,
                'transaction_id' => $transaction->id,
                'price_paid' => $purchase['amount'],
                'currency' => 'XOF',
                'purchased_at' => now()->subDays($purchase['days_ago']),
                'created_at' => now()->subDays($purchase['days_ago']),
                'updated_at' => now()->subDays($purchase['days_ago']),
            ]);

            // Incrémenter le compteur de ventes
            $work->increment('purchases_count');

            $this->command->info("Achat créé: {$purchase['amount']} FCFA pour {$user->name} - {$work->title}");
        }

        $this->command->info('Achats de test créés pour les 7 derniers jours');
    }
}
