<?php

namespace App\Console\Commands;

use App\Models\Beneficiary;
use App\Services\MLScoringService;
use App\Services\ZakatScoringFeatures;
use Illuminate\Console\Command;

class RescoreBeneficiariesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zakat:rescore-all {--force : Force rescoring even if already scored with current model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rescore all beneficiaries using the active 12-feature XGBoost priority model (v2.0.0-compact12)';

    /**
     * Execute the console command.
     */
    public function handle(MLScoringService $mlService): int
    {
        $this->info("===================================================================");
        $this->info("   ZAKAT ML ENGINE: BENEFICIARY BATCH RE-SCORING (v2.0.0-compact12) ");
        $this->info("===================================================================");

        $force = $this->option('force');
        $currentVersion = config('services.zakat_ml.model_version', 'v2.0.0-compact12');

        $query = Beneficiary::query();
        if (! $force) {
            $query->where(function ($q) use ($currentVersion) {
                $q->whereNull('ml_priority_score')
                  ->orWhere('ml_model_version', '!=', $currentVersion);
            });
        }

        $totalCount = $query->count();
        if ($totalCount === 0) {
            $this->info("All beneficiaries are already up to date with model version: {$currentVersion}");
            $this->line("Use --force to re-score all records.");
            return self::SUCCESS;
        }

        $this->line("Found {$totalCount} beneficiaries to re-score using live ML API / fallback engine.");

        $bar = $this->output->createProgressBar($totalCount);
        $bar->start();

        $scoredCount = 0;
        $highPriority = 0;   // >= 70
        $mediumPriority = 0; // 45 - 69
        $lowPriority = 0;    // < 45
        $totalPoints = 0.0;
        $totalLatencyMs = 0.0;

        $beneficiaries = $query->get();

        foreach ($beneficiaries as $beneficiary) {
            $start = microtime(true);

            $cat = $beneficiary->zakat_category ?? 'fakir';
            $result = $mlService->predictPriorityScore($beneficiary, $cat);

            $durationMs = (microtime(true) - $start) * 1000;
            $totalLatencyMs += $durationMs;

            $score = (float) $result['score'];
            $totalPoints += $score;

            if ($score >= 70.0) {
                $highPriority++;
            } elseif ($score >= 45.0) {
                $mediumPriority++;
            } else {
                $lowPriority++;
            }

            $beneficiary->update([
                'ml_priority_score'      => $score,
                'ml_model_version'       => $result['version'],
                'ml_feature_vector_json' => $result['feature_vector'],
                'vulnerability_score'    => (int) round($score),
                'ai_score'               => (int) round($score),
            ]);

            $scoredCount++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $avgScore = $scoredCount > 0 ? round($totalPoints / $scoredCount, 2) : 0;
        $avgLatency = $scoredCount > 0 ? round($totalLatencyMs / $scoredCount, 2) : 0;

        $this->info("✓ Successfully re-scored {$scoredCount} beneficiaries!");
        $this->table(
            ['Metric', 'Value'],
            [
                ['Model Version Active', $currentVersion],
                ['Total Records Scored', $scoredCount],
                ['Average Hardship Score', "{$avgScore} / 100"],
                ['High Priority (>= 70)', "{$highPriority} households (First-round aid)"],
                ['Moderate Priority (45-69)', "{$mediumPriority} households (Second-round aid)"],
                ['Low Priority (< 45)', "{$lowPriority} households (Surplus consideration)"],
                ['Average Latency per Record', "{$avgLatency} ms"],
            ]
        );

        return self::SUCCESS;
    }
}
