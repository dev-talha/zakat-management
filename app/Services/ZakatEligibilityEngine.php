<?php

namespace App\Services;

class ZakatEligibilityEngine
{
    /**
     * Evaluate provisional eligibility for selected categories.
     *
     * @param array $application Core application data
     * @param array $categoryAnswers Step 2 eligibility answers keyed by category
     * @param array $settings Global settings (nisab, coverage ratios, etc.)
     * @return array Category key => ['eligible' => bool, 'reasons' => array, 'shariah_review' => bool]
     */
    public static function evaluate(array $application, array $categoryAnswers, array $settings = []): array
    {
        $settings = array_merge([
            'nisab_asset_threshold_bdt' => \App\Models\Setting::getValue('zakat', 'nisab_asset_threshold_bdt', '650000'),
            'fakir_coverage_ratio'      => \App\Models\Setting::getValue('zakat', 'fakir_coverage_ratio', '0.50'),
            'miskin_coverage_ratio'     => \App\Models\Setting::getValue('zakat', 'miskin_coverage_ratio', '1.00'),
            'muslim_only_policy'        => \App\Models\Setting::getValue('zakat', 'muslim_only_policy', '1'),
            'exclude_syed_family'       => \App\Models\Setting::getValue('zakat', 'exclude_syed_family', '0'),
        ], $settings);

        $calculated = ZakatScoringFeatures::calculate($application, []);
        $blockedReason = self::globalPolicyGate($application, $settings);

        $results = [];
        foreach ($categoryAnswers as $catKey => $answers) {
            $key = ZakatCategoriesRegistry::normalizeKey($catKey);
            $catSpec = ZakatCategoriesRegistry::get($key);
            
            if (!$catSpec) {
                continue;
            }

            if ($blockedReason !== null) {
                $results[$key] = [
                    'eligible' => false,
                    'reasons' => [$blockedReason],
                    'shariah_review' => (bool) ($catSpec['shariah_review'] ?? false),
                ];
                continue;
            }

            $verdict = self::evaluateCategory($key, $application, $calculated, $answers, $settings);
            $verdict['shariah_review'] = (bool) ($catSpec['shariah_review'] ?? false);
            $results[$key] = $verdict;
        }

        return $results;
    }

    private static function globalPolicyGate(array $application, array $settings): ?string
    {
        $muslimPolicy = $settings['muslim_only_policy'] ?? '1';
        $isMuslim = $application['is_muslim'] ?? 'unknown';
        if ($muslimPolicy === '1' && $isMuslim === 'no') {
            return 'RELIGION_POLICY_NOT_MET';
        }

        $syedPolicy = $settings['exclude_syed_family'] ?? '0';
        $isSyed = $application['is_syed_family'] ?? 'unknown';
        if ($syedPolicy === '1' && $isSyed === 'yes') {
            return 'SYED_FAMILY_REQUIRES_REVIEW';
        }

        return null;
    }

    private static function evaluateCategory(
        string $category,
        array $app,
        array $calculated,
        array $a,
        array $settings
    ): array {
        $reasons = [];

        switch ($category) {
            case 'fakir':
            case 'miskin':
                $assetCheck = self::nisabAssetCheck($calculated, $app, $settings);
                if ($assetCheck !== null) {
                    return ['eligible' => false, 'reasons' => [$assetCheck]];
                }

                $coverage = $calculated['income_coverage_ratio'];
                if ($coverage === null) {
                    return ['eligible' => false, 'reasons' => ['ESSENTIAL_NEED_NOT_PROVIDED']];
                }

                $fakirRatio = (float) ($settings['fakir_coverage_ratio'] ?? 0.50);
                $miskinRatio = (float) ($settings['miskin_coverage_ratio'] ?? 1.00);

                if ($category === 'fakir') {
                    if ($coverage > $fakirRatio) {
                        return ['eligible' => false, 'reasons' => ['INCOME_ABOVE_FAKIR_THRESHOLD']];
                    }
                    $reasons[] = 'SEVERE_INCOME_SHORTFALL';
                    if (($a['has_any_income_source'] ?? 'unknown') === 'no') {
                        $reasons[] = 'NO_INCOME_SOURCE';
                    }
                    if ((int) ($a['days_without_full_meal_last_30'] ?? 0) >= 7) {
                        $reasons[] = 'SUSTAINED_FOOD_DEPRIVATION';
                    }
                    return ['eligible' => true, 'reasons' => $reasons];
                }

                // Miskin category evaluation
                if ($coverage >= $miskinRatio) {
                    return ['eligible' => false, 'reasons' => ['INCOME_MEETS_ESSENTIAL_NEED']];
                }
                $reasons[] = 'INCOME_BELOW_ESSENTIAL_NEED';
                if ($coverage <= $fakirRatio) {
                    $reasons[] = 'ALSO_MEETS_FAKIR_THRESHOLD';
                }
                if (($a['income_shortfall_frequency'] ?? '') === 'every_month') {
                    $reasons[] = 'PERSISTENT_MONTHLY_SHORTFALL';
                }
                return ['eligible' => true, 'reasons' => $reasons];

            case 'gharimin':
                if (($a['has_outstanding_debt'] ?? 'no') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['NO_OUTSTANDING_DEBT']];
                }
                if ((float) ($a['total_outstanding_debt_bdt'] ?? 0) <= 0) {
                    return ['eligible' => false, 'reasons' => ['DEBT_AMOUNT_NOT_PROVIDED']];
                }
                if (($a['debt_from_haram_or_luxury'] ?? 'unknown') === 'yes') {
                    return ['eligible' => false, 'reasons' => ['DEBT_NOT_SHARIAH_ELIGIBLE']];
                }
                if (($a['debt_for_essential_need'] ?? 'unknown') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['DEBT_NOT_FOR_ESSENTIAL_NEED']];
                }
                if (in_array($a['repayment_capacity'] ?? 'unknown', ['yes'], true)) {
                    return ['eligible' => false, 'reasons' => ['CAN_REPAY_OWN_DEBT']];
                }
                $reasons[] = 'UNPAYABLE_ESSENTIAL_DEBT';
                if (($a['repayment_capacity'] ?? '') === 'no') {
                    $reasons[] = 'NO_REPAYMENT_CAPACITY';
                }
                return ['eligible' => true, 'reasons' => $reasons];

            case 'ibn_us_sabil':
                if (($a['is_currently_away_from_home'] ?? 'no') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['NOT_AWAY_FROM_HOME']];
                }
                if (($a['is_stranded'] ?? 'no') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['NOT_STRANDED']];
                }
                if (($a['has_money_in_hand'] ?? 'unknown') === 'yes') {
                    return ['eligible' => false, 'reasons' => ['HAS_FUNDS_IN_HAND']];
                }
                if (($a['can_receive_money_from_home'] ?? 'unknown') === 'yes') {
                    return ['eligible' => false, 'reasons' => ['CAN_ACCESS_FUNDS_FROM_HOME']];
                }
                if ((float) ($a['required_travel_amount_bdt'] ?? 0) <= 0) {
                    return ['eligible' => false, 'reasons' => ['TRAVEL_NEED_AMOUNT_NOT_PROVIDED']];
                }
                return ['eligible' => true, 'reasons' => ['STRANDED_WITHOUT_ACCESSIBLE_FUNDS']];

            case 'muallafat_ul_qulub':
                if (($a['accepted_islam'] ?? 'no') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['NOT_APPLICABLE_TO_CATEGORY']];
                }
                $hardships = [
                    'lost_family_support' => 'LOST_FAMILY_SUPPORT',
                    'lost_livelihood' => 'LOST_LIVELIHOOD',
                    'facing_social_threat' => 'FACING_SOCIAL_THREAT',
                ];
                foreach ($hardships as $field => $code) {
                    if (($a[$field] ?? 'unknown') === 'yes') {
                        $reasons[] = $code;
                    }
                }
                if (empty($reasons)) {
                    return ['eligible' => false, 'reasons' => ['NO_CONVERSION_RELATED_HARDSHIP']];
                }
                $reasons[] = 'SHARIAH_APPROVAL_REQUIRED';
                return ['eligible' => true, 'reasons' => $reasons];

            case 'fi_sabilillah':
                if (($a['is_full_time'] ?? 'no') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['NOT_FULL_TIME_ENGAGEMENT']];
                }
                if (($a['has_institutional_endorsement'] ?? 'unknown') !== 'yes') {
                    return ['eligible' => false, 'reasons' => ['NO_INSTITUTIONAL_ENDORSEMENT']];
                }
                $req = (float) ($a['required_support_bdt'] ?? 0);
                $other = (float) ($a['other_funding_bdt'] ?? 0);
                if ($req <= 0) {
                    return ['eligible' => false, 'reasons' => ['SUPPORT_NEED_NOT_PROVIDED']];
                }
                if ($other >= $req) {
                    return ['eligible' => false, 'reasons' => ['NEED_ALREADY_FUNDED']];
                }
                return ['eligible' => true, 'reasons' => ['APPROVED_PROGRAMME_FUNDING_GAP', 'SHARIAH_APPROVAL_REQUIRED']];
        }

        return ['eligible' => false, 'reasons' => ['UNKNOWN_CATEGORY']];
    }

    private static function nisabAssetCheck(array $calculated, array $app, array $settings): ?string
    {
        $threshold = trim((string) ($settings['nisab_asset_threshold_bdt'] ?? '650000'));
        
        if (($app['owns_nisab_gold_silver'] ?? 'unknown') === 'yes') {
            return 'OWNS_NISAB_LEVEL_WEALTH';
        }

        if ($threshold !== '' && is_numeric($threshold)) {
            if ((float) $calculated['net_assessable_asset_bdt'] >= (float) $threshold) {
                return 'ASSETS_ABOVE_NISAB';
            }
        }

        return null;
    }
}
