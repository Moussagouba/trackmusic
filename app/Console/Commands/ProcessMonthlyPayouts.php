<?php

namespace App\Console\Commands;

use App\Services\PayoutService;
use Illuminate\Console\Command;

class ProcessMonthlyPayouts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payouts:process-monthly {--dry-run : Simuler sans créer de vrais payouts}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Traiter les payouts mensuels pour tous les artistes éligibles';

    /**
     * Execute the console command.
     */
    public function handle(PayoutService $payoutService)
    {
        $this->info('🚀 Démarrage du traitement des payouts mensuels...');

        $isDryRun = $this->option('dry-run');

        if ($isDryRun) {
            $this->warn('🔍 Mode simulation activé - Aucun payout ne sera créé');
        }

        // Traiter les payouts
        $results = $payoutService->processMonthlyPayouts();

        // Afficher les résultats
        $this->newLine();
        $this->info('📊 Résultats du traitement :');
        $this->line('   • Artistes traités : ' . $results['processed']);
        $this->line('   • Artistes ignorés : ' . $results['skipped']);
        $this->line('   • Erreurs : ' . $results['errors']);
        $this->line('   • Montant total : ' . number_format($results['total_amount'], 0, ',', ' ') . ' FCFA');

        if ($results['processed'] > 0) {
            $this->newLine();
            $this->success('✅ ' . $results['processed'] . ' payouts créés avec succès !');

            if (!$isDryRun) {
                $this->info('📧 Les artistes recevront une notification par email.');
            }
        } else {
            $this->newLine();
            $this->warn('⚠️ Aucun payout créé. Vérifiez que les artistes ont des ventes suffisantes.');
        }

        $this->newLine();
        $this->info('🎯 Traitement terminé !');
    }
}
