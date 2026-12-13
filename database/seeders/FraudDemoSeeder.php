<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Beneficiary;
use App\Models\BeneficiaryHousehold;
use App\Models\FraudRiskScore;
use App\Models\FraudAlert;
use App\Models\DuplicateCandidate;
use App\Models\Blacklist;

class FraudDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Fetch or Create Sample Beneficiaries for Fraud Demo
        $b1 = Beneficiary::firstOrCreate(
            ['application_no' => 'ZKT-2026-0891'],
            [
                'primary_person_name' => 'মো: কবীর হোসেন',
                'mobile' => '01711223344',
                'identity_type' => 'nid',
                'identity_no' => '19922691234567890',
                'zakat_category' => 'fakir',
                'mobile_banking_provider' => 'bkash',
                'mobile_banking_account' => '01711223344',
                'total_family_members' => 5,
                'family_monthly_income_bdt' => 4500,
                'status' => 'pending',
            ]
        );

        $b2 = Beneficiary::firstOrCreate(
            ['application_no' => 'ZKT-2026-0421'],
            [
                'primary_person_name' => 'মো: কবির হোসেন', // Fuzzy name match
                'mobile' => '01711223344', // Duplicate mobile
                'identity_type' => 'nid',
                'identity_no' => '19922691234567890', // Duplicate NID
                'zakat_category' => 'fakir',
                'mobile_banking_provider' => 'bkash',
                'mobile_banking_account' => '01711223344',
                'total_family_members' => 4,
                'family_monthly_income_bdt' => 5000,
                'status' => 'pending',
            ]
        );

        $b3 = Beneficiary::firstOrCreate(
            ['application_no' => 'ZKT-2026-0552'],
            [
                'primary_person_name' => 'মো: আশফাকুল হক',
                'mobile' => '01822334455',
                'identity_type' => 'nid',
                'identity_no' => '19882699876543210',
                'zakat_category' => 'miskin',
                'mobile_banking_provider' => 'nagad',
                'mobile_banking_account' => '01822334455',
                'total_family_members' => 6,
                'family_monthly_income_bdt' => 8500,
                'status' => 'pending',
            ]
        );

        $b4 = Beneficiary::firstOrCreate(
            ['application_no' => 'ZKT-2026-0712'],
            [
                'primary_person_name' => 'আশফাকুল হক', // Fuzzy Soundex match
                'mobile' => '01933445566',
                'identity_type' => 'nid',
                'identity_no' => '19902695544332211',
                'zakat_category' => 'miskin',
                'mobile_banking_provider' => 'bkash',
                'mobile_banking_account' => '01933445566',
                'total_family_members' => 3,
                'family_monthly_income_bdt' => 7000,
                'status' => 'pending',
            ]
        );

        $b5 = Beneficiary::firstOrCreate(
            ['application_no' => 'ZKT-2026-0901'],
            [
                'primary_person_name' => 'রহেলা বেগম',
                'mobile' => '01555667788',
                'identity_type' => 'nid',
                'identity_no' => '19852691122334455',
                'zakat_category' => 'gharimin',
                'mobile_banking_provider' => 'bkash',
                'mobile_banking_account' => '01555667788',
                'total_family_members' => 4,
                'family_monthly_income_bdt' => 6000,
                'status' => 'pending',
            ]
        );

        // 2. Create Beneficiary Household Geo Locations for Geo-Clustering
        BeneficiaryHousehold::firstOrCreate(
            ['beneficiary_id' => $b1->id],
            ['division' => 'Rajshahi', 'district' => 'Bogura', 'upazila' => 'Bogura Sadar', 'union_name' => 'Fultala', 'geo_lat' => 24.8467, 'geo_lng' => 89.3730]
        );
        BeneficiaryHousehold::firstOrCreate(
            ['beneficiary_id' => $b2->id],
            ['division' => 'Rajshahi', 'district' => 'Bogura', 'upazila' => 'Bogura Sadar', 'union_name' => 'Fultala', 'geo_lat' => 24.8468, 'geo_lng' => 89.3731] // ~15 meters away
        );
        BeneficiaryHousehold::firstOrCreate(
            ['beneficiary_id' => $b5->id],
            ['division' => 'Rajshahi', 'district' => 'Bogura', 'upazila' => 'Bogura Sadar', 'union_name' => 'Fultala', 'geo_lat' => 24.8469, 'geo_lng' => 89.3732] // ~25 meters away
        );

        // 3. Create FraudRiskScores Demo Data
        FraudRiskScore::updateOrCreate(
            ['subject_type' => Beneficiary::class, 'subject_id' => $b2->id],
            [
                'score' => 85,
                'risk_level' => 'critical',
                'factors' => [
                    [
                        'factor' => 'duplicate_nid',
                        'weight' => 50,
                        'detail_bn' => 'একই NID নম্বর (19922691234567890) দিয়ে পূর্বে আবেদন #ZKT-2026-0891 বিদ্যমান।',
                        'match_no' => 'ZKT-2026-0891'
                    ],
                    [
                        'factor' => 'duplicate_mobile',
                        'weight' => 30,
                        'detail_bn' => 'একই বিকাশ/মোবাইল নম্বর (01711223344) দিয়ে পূর্বে আবেদন বিদ্যমান।',
                        'match_no' => 'ZKT-2026-0891'
                    ],
                    [
                        'factor' => 'fuzzy_name_match',
                        'weight' => 15,
                        'detail_bn' => 'অনুরূপ নাম (মো: কবির হোসেন vs মো: কবীর হোসেন) পাওয়া গেছে।'
                    ]
                ],
                'explanation' => 'একই NID ও মোবাইল নম্বর ব্যবহার করে ২য় বার আবেদন জমা দেওয়া হয়েছে (Duplicate Fraud Detected)।',
                'review_status' => 'pending'
            ]
        );

        FraudRiskScore::updateOrCreate(
            ['subject_type' => Beneficiary::class, 'subject_id' => $b4->id],
            [
                'score' => 65,
                'risk_level' => 'high',
                'factors' => [
                    [
                        'factor' => 'fuzzy_name_match',
                        'weight' => 15,
                        'detail_bn' => 'অনুরূপ নাম (আশফাকুল হক vs মো: আশফাকুল হক) পাওয়া গেছে আবেদন #ZKT-2026-0552 এ।'
                    ],
                    [
                        'factor' => 'geo_cluster',
                        'weight' => 20,
                        'detail_bn' => 'একই এলাকায় (৫০ মিটারের মধ্যে) ৪টি পরিবারের আবেদন রয়েছে।'
                    ]
                ],
                'explanation' => 'নামের ফাজি সাউন্ডেক্স মিল এবং জিপিএস ক্লাস্টারিং এর কারণে সিস্টেম হাই রিস্ক ফ্লাগ করেছে।',
                'review_status' => 'pending'
            ]
        );

        FraudRiskScore::updateOrCreate(
            ['subject_type' => Beneficiary::class, 'subject_id' => $b5->id],
            [
                'score' => 70,
                'risk_level' => 'high',
                'factors' => [
                    [
                        'factor' => 'geo_cluster',
                        'weight' => 20,
                        'detail_bn' => 'একই জিপিএস ব্যাসার্ধের (৩৫ মিটার) মধ্যে একাধিক আবেদন জমা পড়েছে।'
                    ]
                ],
                'explanation' => 'একই বাড়ির ৩ জন সদস্য পৃথকভাবে ঋণগ্রস্ততার জন্য আবেদন করেছে।',
                'review_status' => 'pending'
            ]
        );

        // 4. Create FraudAlerts Demo Data
        FraudAlert::firstOrCreate(
            ['alert_code' => 'DUPLICATE_NID_DETECTED', 'subject_id' => $b2->id],
            [
                'severity' => 'critical',
                'subject_type' => Beneficiary::class,
                'description_bn' => 'আবেদন #ZKT-2026-0421: NID নম্বর 19922691234567890 দিয়ে দ্বৈত আবেদন চিহ্নিত (রিস্ক স্কোর: ৮৫/১০০)।',
                'description_en' => 'Duplicate NID application detected for NID 19922691234567890.',
                'evidence' => [
                    'matched_app_no' => 'ZKT-2026-0891',
                    'matched_name' => 'মো: কবীর হোসেন',
                    'matched_nid' => '19922691234567890'
                ],
                'is_resolved' => false
            ]
        );

        FraudAlert::firstOrCreate(
            ['alert_code' => 'GEO_CLUSTER_WARNING', 'subject_id' => $b5->id],
            [
                'severity' => 'warning',
                'subject_type' => Beneficiary::class,
                'description_bn' => 'আবেদন #ZKT-2026-0901: বগুড়া সদরের একই ভবনের জিপিএস ব্যাসার্ধে ৪টি আবেদন শনাক্ত (রিস্ক স্কোর: ৭০/১০০)।',
                'description_en' => 'Geo-cluster warning: 4 applications within 35 meters in Bogura Sadar.',
                'evidence' => [
                    'nearby_count' => 4,
                    'radius_meters' => 35
                ],
                'is_resolved' => false
            ]
        );

        // 5. Create DuplicateCandidate Demo Data
        DuplicateCandidate::firstOrCreate(
            ['primary_beneficiary_id' => $b1->id, 'duplicate_beneficiary_id' => $b2->id],
            [
                'match_types' => ['duplicate_nid', 'duplicate_mobile', 'fuzzy_name_match'],
                'confidence_score' => 95,
                'match_details' => [
                    'primary_app' => 'ZKT-2026-0891',
                    'duplicate_app' => 'ZKT-2026-0421',
                    'reasons' => ['NID Exact Match', 'Mobile Exact Match', 'Soundex Name Similarity 92%']
                ]
            ]
        );

        // 6. Create Blacklist Demo Data
        Blacklist::firstOrCreate(
            ['identity_no' => '19802690000001111'],
            [
                'identity_type' => 'nid',
                'mobile' => '01700000000',
                'name' => 'আবুল কালাম (সিন্ডিকেটর)',
                'reason' => 'পূর্বের জাকাত বিতরণে ভুয়া আবেদনপত্র ও ভুয়া এনআইডি সাবমিট করে অর্থ আত্মসাতের চেষ্টা।',
                'is_active' => true
            ]
        );

        Blacklist::firstOrCreate(
            ['identity_no' => '19752690000002222'],
            [
                'identity_type' => 'nid',
                'mobile' => '01800000000',
                'name' => 'রফিকুল ইসলাম (জালিয়াত)',
                'reason' => 'একাধিক এনআইডি কার্ড জাল বানিয়ে বিভিন্ন এনজিও ও জাকাত ফান্ড থেকে প্রতারণামূলক সাহায্য গ্রহণ।',
                'is_active' => true
            ]
        );
    }
}
