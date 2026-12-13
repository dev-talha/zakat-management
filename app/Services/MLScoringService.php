<?php

namespace App\Services;

use App\Models\Beneficiary;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MLScoringService
{
    /**
     * Build the Compact 12 Engineered Indicators Feature Vector (v2.0.0).
     * Eliminates multicollinearity by replacing raw counts and amounts with normalized domain ratios.
     *
     * @param Beneficiary|array $beneficiary
     * @param array $calculatedRatios
     * @return array
     */
    public function extractCompactFeatureVector(mixed $beneficiary, array $calculatedRatios = []): array
    {
        $b = $beneficiary instanceof Beneficiary ? $beneficiary->toArray() : (array) $beneficiary;
        
        if (empty($calculatedRatios)) {
            $calculatedRatios = ZakatScoringFeatures::calculate($b, $b['category_scoring_answers_json'] ?? []);
        }

        return [
            'Income_Coverage_Ratio'           => (float) ($calculatedRatios['income_coverage_ratio'] ?? 0.0),
            'Monthly_Deficit_BDT'             => (float) ($calculatedRatios['monthly_deficit_bdt'] ?? 0.0),
            'Per_Capita_Income_BDT'           => (float) ($calculatedRatios['per_capita_income_bdt'] ?? 0.0),
            'Dependency_Ratio'                => (float) ($calculatedRatios['dependency_ratio'] ?? 0.0),
            'Medical_Cost_Burden_Ratio'       => (float) ($calculatedRatios['medical_cost_burden_ratio'] ?? 0.0),
            'Unpayable_Debt_Ratio'            => (float) ($calculatedRatios['unpayable_debt_ratio'] ?? 0.0),
            'Accessible_Asset_Per_Person_BDT' => (float) ($calculatedRatios['asset_per_person_bdt'] ?? 0.0),
            'Food_Security_Status'            => (string) ($b['food_security_status'] ?? 'enough'),
            'Living_Arrangement'              => (string) ($b['living_arrangement'] ?? 'own_house'),
            'Has_Disability'                  => (string) ($b['has_disability_flag'] ?? 'no'),
            'Has_Serious_Illness'             => (string) ($b['has_serious_illness_flag'] ?? 'no'),
            'Debt_Repayment_Capacity'         => (string) ($b['category_eligibility_answers_json']['gharimin']['repayment_capacity'] ?? 'unknown'),
        ];
    }

    /**
     * Build the PII-free 28 base feature vector (Retained for research ablation studies).
     *
     * @param Beneficiary|array $beneficiary
     * @param array $calculatedRatios
     * @return array
     */
    public function extractFeatureVector(mixed $beneficiary, array $calculatedRatios = []): array
    {
        $b = $beneficiary instanceof Beneficiary ? $beneficiary->toArray() : (array) $beneficiary;
        
        if (empty($calculatedRatios)) {
            $calculatedRatios = ZakatScoringFeatures::calculate($b, $b['category_scoring_answers_json'] ?? []);
        }

        return [
            'Net_Assessable_Asset_BDT'             => (float) ($calculatedRatios['net_assessable_asset_bdt'] ?? 0.0),
            'Net_Unpayable_Debt_BDT'               => (float) ($calculatedRatios['total_outstanding_debt_bdt'] ?? 0.0),
            'Total_Family_Members'                 => (int) ($b['total_family_members'] ?? 1),
            'Number_of_Earning_Members'            => (int) ($b['number_of_earning_members'] ?? 0),
            'Number_of_Dependent_Members'          => (int) ($b['number_of_dependent_members'] ?? 0),
            'Family_Monthly_Income_BDT'            => (float) ($b['family_monthly_income_bdt'] ?? $b['monthly_income'] ?? 0.0),
            'Family_Monthly_Essential_Expense_BDT' => (float) ($calculatedRatios['adjusted_monthly_need_bdt'] ?? 0.0),
            'Monthly_Assistance_Amount_BDT'        => (float) ($b['monthly_assistance_amount_bdt'] ?? 0.0),
            'Food_Security_Status'                 => (string) ($b['food_security_status'] ?? 'enough'),
            'Living_Arrangement'                   => (string) ($b['living_arrangement'] ?? 'own_house'),
            'Monthly_Rent_BDT'                     => (float) ($b['monthly_rent_bdt'] ?? 0.0),
            'Has_Disability'                       => (string) ($b['has_disability_flag'] ?? 'no'),
            'Monthly_Medical_Cost_BDT'             => (float) ($b['monthly_medical_cost_bdt'] ?? 0.0),
            'Has_Serious_Illness'                  => (string) ($b['has_serious_illness_flag'] ?? 'no'),
            'Total_Outstanding_Debt_BDT'           => (float) ($calculatedRatios['total_outstanding_debt_bdt'] ?? 0.0),
            'Debt_Repayment_Capacity'              => (string) ($b['category_eligibility_answers_json']['gharimin']['repayment_capacity'] ?? 'unknown'),
            'Is_Essential_Need_Debt'               => (string) ($b['category_eligibility_answers_json']['gharimin']['debt_for_essential_need'] ?? 'no'),
            'Is_Disaster_Affected'                 => ($b['living_arrangement'] ?? '') === 'disaster_shelter' ? 'yes' : 'no',
            'Is_Stranded_Traveler'                 => (string) ($b['category_eligibility_answers_json']['ibn_us_sabil']['is_stranded'] ?? 'no'),
            'Has_Access_To_Travel_Funds'           => (string) ($b['category_eligibility_answers_json']['ibn_us_sabil']['has_money_in_hand'] ?? 'unknown'),
            'Monthly_Deficit_BDT'                  => (float) ($calculatedRatios['monthly_deficit_bdt'] ?? 0.0),
            'Per_Capita_Income_BDT'                => (float) ($calculatedRatios['per_capita_income_bdt'] ?? 0.0),
            'Income_Coverage_Ratio'                => $calculatedRatios['income_coverage_ratio'] ?? 0.0,
            'Dependency_Ratio'                     => (float) ($calculatedRatios['dependency_ratio'] ?? 0.0),
            'Members_Per_Earner'                   => (float) ($calculatedRatios['members_per_earner'] ?? 1.0),
            'Medical_Cost_Burden_Ratio'            => (float) ($calculatedRatios['medical_cost_burden_ratio'] ?? 0.0),
            'Unpayable_Debt_Ratio'                 => $calculatedRatios['unpayable_debt_ratio'] ?? 0.0,
            'Accessible_Asset_Per_Person_BDT'      => (float) ($calculatedRatios['asset_per_person_bdt'] ?? 0.0),
        ];
    }

    /**
     * Compute ML predicted priority score (0-100).
     * Connects to external ML Model API if enabled, otherwise falls back to Heuristic Rules.
     *
     * @param Beneficiary|array $beneficiary
     * @param string $category Primary category key
     * @return array ['score' => float, 'version' => string, 'driver' => string, 'feature_vector' => array]
     */
    public function predictPriorityScore(mixed $beneficiary, string $category = 'fakir'): array
    {
        $calculatedRatios = ZakatScoringFeatures::calculate(
            $beneficiary instanceof Beneficiary ? $beneficiary->toArray() : (array) $beneficiary,
            $beneficiary['category_scoring_answers_json'] ?? []
        );

        // Extract Compact 12-Feature Vector for inference
        $compactVector = $this->extractCompactFeatureVector($beneficiary, $calculatedRatios);

        $driver = config('services.zakat_ml.driver', 'heuristic');
        $endpoint = config('services.zakat_ml.endpoint', 'http://127.0.0.1:8000/predict');
        $modelVersion = config('services.zakat_ml.model_version', 'v2.0.0-compact12');

        if ($driver === 'http_api' && !empty($endpoint)) {
            try {
                $response = Http::timeout(3)->post($endpoint, [
                    'category'       => ZakatCategoriesRegistry::normalizeKey($category),
                    'feature_vector' => $compactVector,
                ]);

                if ($response->successful()) {
                    $json = $response->json();
                    return [
                        'score'          => round((float) ($json['priority_score'] ?? 50.0), 2),
                        'version'        => (string) ($json['model_version'] ?? 'v2.0.0-compact12'),
                        'driver'         => 'http_api',
                        'feature_vector' => $compactVector,
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Zakat ML Model API call failed, falling back to heuristic scoring: ' . $e->getMessage());
            }
        }

        // Fallback: Transparent Heuristic Scoring Algorithm (0-100)
        $score = $this->calculateHeuristicScore($compactVector, $calculatedRatios);

        return [
            'score'          => $score,
            'version'        => $modelVersion,
            'driver'         => 'heuristic_fallback',
            'feature_vector' => $compactVector,
        ];
    }

    /**
     * Transparent rule-weighted heuristic scoring (0 to 100).
     */
    private function calculateHeuristicScore(array $features, array $ratios): float
    {
        $score = 50.0; // Baseline

        // 1. Income Coverage Burden (max +25)
        $coverage = $features['Income_Coverage_Ratio'] ?? 1.0;
        if ($coverage <= 0.20) {
            $score += 25.0;
        } elseif ($coverage <= 0.50) {
            $score += 18.0;
        } elseif ($coverage <= 0.80) {
            $score += 10.0;
        } elseif ($coverage >= 1.0) {
            $score -= 15.0;
        }

        // 2. Food Security Signal (max +15)
        $foodStatus = $features['Food_Security_Status'] ?? 'enough';
        if ($foodStatus === 'no_reliable_food' || $foodStatus === 'regularly_skips_meals') {
            $score += 15.0;
        } elseif ($foodStatus === 'sometimes_insufficient' || $foodStatus === 'frequently_insufficient') {
            $score += 8.0;
        }

        // 3. Dependency Burden (max +15)
        $dependency = $features['Dependency_Ratio'] ?? 1.0;
        if ($dependency >= 4.0) {
            $score += 15.0;
        } elseif ($dependency >= 2.5) {
            $score += 10.0;
        } elseif ($dependency >= 1.5) {
            $score += 5.0;
        }

        // 4. Medical / Disability Burden (max +10)
        if (($features['Has_Disability'] ?? 'no') === 'yes' || ($features['Has_Serious_Illness'] ?? 'no') === 'yes') {
            $score += 5.0;
        }
        if (($features['Medical_Cost_Burden_Ratio'] ?? 0.0) >= 0.30) {
            $score += 5.0;
        }

        // 5. Debt Burden Signal (max +10)
        if (($features['Debt_Repayment_Capacity'] ?? 'unknown') === 'no') {
            $score += 5.0;
        }
        if (($features['Unpayable_Debt_Ratio'] ?? 0.0) > 0.5) {
            $score += 5.0;
        }

        // 6. Asset Counterweight (-20 to 0)
        $assetPerPerson = $features['Accessible_Asset_Per_Person_BDT'] ?? 0.0;
        if ($assetPerPerson > 50000) {
            $score -= 20.0;
        } elseif ($assetPerPerson > 20000) {
            $score -= 10.0;
        }

        return max(0.0, min(100.0, round($score, 2)));
    }
}
