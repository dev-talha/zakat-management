<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = app(App\Services\MLScoringService::class);

$sample = [
    'total_family_members' => 6,
    'number_of_earning_members' => 1,
    'number_of_dependent_members' => 5,
    'family_monthly_income_bdt' => 6500.0,
    'monthly_income' => 6500.0,
    'food_security_status' => 'no_reliable_food',
    'living_arrangement' => 'disaster_shelter',
    'has_disability_flag' => 'yes',
    'monthly_medical_cost_bdt' => 3000.0,
    'has_serious_illness_flag' => 'yes',
    'category_eligibility_answers_json' => [
        'gharimin' => ['repayment_capacity' => 'no', 'debt_for_essential_need' => 'yes'],
        'ibn_us_sabil' => ['is_stranded' => 'no', 'has_money_in_hand' => 'no']
    ]
];

$startTime = microtime(true);
$result = $service->predictPriorityScore($sample, 'fakir');
$durationMs = round((microtime(true) - $startTime) * 1000, 2);

echo "=================================================\n";
echo "   LARAVEL 13 LIVE ML SCORING ENGINE TEST        \n";
echo "=================================================\n";
echo "Driver              : " . $result['driver'] . "\n";
echo "Active Model        : " . $result['version'] . "\n";
echo "Predicted Score     : " . $result['score'] . " / 100\n";
echo "Extracted Features  : " . count($result['feature_vector']) . " indicators\n";
echo "Total Latency       : " . $durationMs . " ms\n";
echo "=================================================\n";
