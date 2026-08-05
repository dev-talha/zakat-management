<?php

namespace App\Services;

class ZakatScoringFeatures
{
    /**
     * Compute all derived features and financial ratios for a given application dataset.
     *
     * @param array $data Core application / beneficiary data array
     * @param array $categoryScoring Category-specific scoring answers (keyed by category)
     * @return array Calculated derived features
     */
    public static function calculate(array $data, array $categoryScoring = []): array
    {
        $income = self::num($data['family_monthly_income_bdt'] ?? $data['monthly_income'] ?? 0);
        $otherAssistance = self::num($data['monthly_assistance_amount_bdt'] ?? 0);
        $effectiveIncome = $income + $otherAssistance;

        $essentialNeed = self::num($data['monthly_essential_need_bdt'] ?? 0);
        $rent = self::num($data['monthly_rent_bdt'] ?? 0);
        $medical = self::num($data['monthly_medical_cost_bdt'] ?? 0);
        
        // Essential need calculation (itemised prevention of double-counting)
        $adjustedNeed = max($essentialNeed, $rent + $medical);

        $monthlyDeficit = max(0.0, $adjustedNeed - $effectiveIncome);
        
        $incomeCoverageRatio = $adjustedNeed > 0 
            ? round($effectiveIncome / $adjustedNeed, 4) 
            : null;

        $totalMembers = max(1, (int) ($data['total_family_members'] ?? 1));
        $earningMembers = (int) ($data['number_of_earning_members'] ?? 0);
        $dependentMembers = (int) ($data['number_of_dependent_members'] ?? max(0, $totalMembers - $earningMembers));

        $perCapitaIncome = round($effectiveIncome / $totalMembers, 2);
        
        $dependencyRatio = $earningMembers > 0 
            ? round($dependentMembers / $earningMembers, 2) 
            : round((float) $dependentMembers, 2);

        $membersPerEarner = $earningMembers > 0 
            ? round($totalMembers / $earningMembers, 2) 
            : (float) $totalMembers;

        $medicalCostBurdenRatio = $adjustedNeed > 0 
            ? round($medical / $adjustedNeed, 4) 
            : 0.0;

        $totalAsset = self::num($data['total_asset_value_bdt'] ?? $data['total_assets_value'] ?? 0);
        $productiveAsset = self::num($data['productive_asset_value_bdt'] ?? 0);
        $netAssessableAsset = max(0.0, $totalAsset - $productiveAsset);
        $assetPerPerson = round($netAssessableAsset / $totalMembers, 2);

        // Debt analytics (for gharimin category)
        $ghariminData = $categoryScoring['gharimin'] ?? [];
        $totalOutstandingDebt = self::num($data['total_outstanding_debt_bdt'] ?? $ghariminData['essential_debt_bdt'] ?? $data['total_liabilities'] ?? 0);
        $monthlyInstallment = self::num($ghariminData['monthly_installment_bdt'] ?? 0);
        
        $unpayableDebtRatio = $netAssessableAsset > 0 
            ? round($totalOutstandingDebt / $netAssessableAsset, 4) 
            : null;

        $installmentToIncomeRatio = $effectiveIncome > 0 
            ? round($monthlyInstallment / $effectiveIncome, 4) 
            : null;

        // Fi-Sabilillah funding gap analytics
        $fiSabilillahData = $categoryScoring['fi_sabilillah'] ?? [];
        $reqSupport = self::num($fiSabilillahData['required_support_bdt'] ?? 0);
        $otherFunding = self::num($fiSabilillahData['other_funding_bdt'] ?? 0);
        $fundingGapRatio = $reqSupport > 0 
            ? round(max(0.0, $reqSupport - $otherFunding) / $reqSupport, 4) 
            : 0.0;

        return [
            'effective_monthly_income_bdt' => $effectiveIncome,
            'adjusted_monthly_need_bdt'    => $adjustedNeed,
            'monthly_deficit_bdt'          => $monthlyDeficit,
            'income_coverage_ratio'        => $incomeCoverageRatio,
            'per_capita_income_bdt'        => $perCapitaIncome,
            'dependency_ratio'             => $dependencyRatio,
            'members_per_earner'           => $membersPerEarner,
            'medical_cost_burden_ratio'    => $medicalCostBurdenRatio,
            'total_asset_value_bdt'        => $totalAsset,
            'net_assessable_asset_bdt'     => $netAssessableAsset,
            'asset_per_person_bdt'         => $assetPerPerson,
            'total_outstanding_debt_bdt'   => $totalOutstandingDebt,
            'unpayable_debt_ratio'         => $unpayableDebtRatio,
            'installment_to_income_ratio'  => $installmentToIncomeRatio,
            'funding_gap_ratio'            => $fundingGapRatio,
        ];
    }

    private static function num(mixed $val): float
    {
        return is_numeric($val) ? (float) $val : 0.0;
    }
}
