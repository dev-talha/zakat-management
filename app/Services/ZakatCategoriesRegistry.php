<?php

namespace App\Services;

class ZakatCategoriesRegistry
{
    /**
     * Standard category key aliases for seamless cross-system mapping.
     */
    public const ALIASES = [
        'faqir'        => 'fakir',
        'ibnussabil'   => 'ibn_us_sabil',
        'muallaf'      => 'muallafat_ul_qulub',
        'fisabilillah' => 'fi_sabilillah',
    ];

    public static function normalizeKey(string $key): string
    {
        return self::ALIASES[$key] ?? $key;
    }

    public static function all(): array
    {
        return [
            'fakir' => [
                'key' => 'fakir',
                'label' => 'ফকির',
                'label_en' => 'Fakir',
                'summary' => 'আয় ও সম্পদ প্রায় কিছুই নেই — খাবার, কাপড় ও বাসস্থানের মৌলিক খরচও চালানো যায় না।',
                'examples' => [
                    'নিয়মিত কোনো আয়ের উৎস নেই',
                    'নিসাব পরিমাণ সম্পদ বা সঞ্চয় নেই',
                    'প্রায়ই পেট ভরে খাওয়া হয় না',
                    'অন্যের সহায়তা ছাড়া সংসার চলে না',
                ],
                'shariah_review' => false,
                'eligibility' => [
                    'has_any_income_source' => [
                        'type' => 'yesno_unknown',
                        'label' => 'নিয়মিত কোনো আয়ের উৎস আছে কি?',
                    ],
                    'days_without_full_meal_last_30' => [
                        'type' => 'int',
                        'label' => 'গত ৩০ দিনে কত দিন পেট ভরে খেতে পারেননি?',
                        'min' => 0,
                        'max' => 30,
                    ],
                    'sold_assets_to_survive' => [
                        'type' => 'yesno_unknown',
                        'label' => 'সংসার চালাতে সম্পদ বা জিনিসপত্র বিক্রি করতে হয়েছে কি?',
                    ],
                    'depends_on_others_help' => [
                        'type' => 'yesno_unknown',
                        'label' => 'মৌলিক প্রয়োজন মেটাতে অন্যের সহায়তার উপর নির্ভর করতে হয় কি?',
                    ],
                ],
                'scoring' => [
                    'months_without_stable_income' => [
                        'type' => 'int',
                        'label' => 'কত মাস ধরে স্থিতিশীল আয় নেই?',
                        'min' => 0,
                        'max' => 600,
                    ],
                    'meals_skipped_last_7_days' => [
                        'type' => 'int',
                        'label' => 'গত ৭ দিনে কতবার বেলা বাদ দিতে হয়েছে?',
                        'min' => 0,
                        'max' => 21,
                    ],
                    'children_food_shortage' => [
                        'type' => 'select',
                        'label' => 'শিশুদের খাবারের ঘাটতি হয় কি?',
                        'options' => [
                            'not_applicable' => 'পরিবারে শিশু নেই',
                            'no' => 'না',
                            'sometimes' => 'মাঝে মাঝে',
                            'frequently' => 'প্রায়ই',
                        ],
                    ],
                    'immediate_food_support_needed' => [
                        'type' => 'yesno',
                        'label' => 'এখনই খাদ্য সহায়তা প্রয়োজন কি?',
                    ],
                    'days_can_survive_without_help' => [
                        'type' => 'int',
                        'label' => 'সহায়তা না পেলে আর কত দিন চলতে পারবেন?',
                        'min' => 0,
                        'max' => 365,
                    ],
                    'housing_is_safe' => [
                        'type' => 'yesno_unknown',
                        'label' => 'বর্তমান বাসস্থান বসবাসের উপযোগী ও নিরাপদ কি?',
                    ],
                    'eviction_risk' => [
                        'type' => 'yesno_unknown',
                        'label' => 'বাসস্থান থেকে উচ্ছেদের আশঙ্কা আছে কি?',
                    ],
                    'earning_member_lost_work_recently' => [
                        'type' => 'yesno_unknown',
                        'label' => 'সম্প্রতি পরিবারের উপার্জনকারী কাজ হারিয়েছেন কি?',
                    ],
                ],
            ],

            'miskin' => [
                'key' => 'miskin',
                'label' => 'মিসকিন',
                'label_en' => 'Miskin',
                'summary' => 'কিছু আয় বা কাজ আছে, কিন্তু তা দিয়ে পরিবারের মৌলিক প্রয়োজন পুরোপুরি মেটে না — প্রতি মাসেই ঘাটতি থাকে।',
                'examples' => [
                    'কাজ করেন, তবু মাস শেষে খরচ মেটে না',
                    'সন্তানের পড়াশোনা বা চিকিৎসার খরচ চালাতে পারেন না',
                    'প্রয়োজনীয় খরচ কাটছাঁট করে চলতে হয়',
                    'দৈনন্দিন খরচের জন্য প্রায়ই ধার করতে হয়',
                ],
                'shariah_review' => false,
                'eligibility' => [
                    'income_shortfall_frequency' => [
                        'type' => 'select',
                        'label' => 'মৌলিক খরচ মেটাতে ঘাটতি কত ঘন ঘন হয়?',
                        'options' => [
                            'every_month' => 'প্রতি মাসেই',
                            'most_months' => 'বেশিরভাগ মাসে',
                            'sometimes' => 'মাঝে মাঝে',
                            'rarely' => 'খুব কম',
                        ],
                    ],
                    'income_stability' => [
                        'type' => 'select',
                        'label' => 'আয় কেমন নিয়মিত?',
                        'options' => [
                            'stable' => 'নিয়মিত ও স্থিতিশীল',
                            'irregular' => 'অনিয়মিত',
                            'seasonal' => 'মৌসুমি',
                            'very_unstable' => 'খুবই অনিশ্চিত',
                        ],
                    ],
                    'cuts_essential_spending' => [
                        'type' => 'yesno_unknown',
                        'label' => 'প্রয়োজনীয় খরচ (খাবার, চিকিৎসা, শিক্ষা) কাটছাঁট করতে হয় কি?',
                    ],
                ],
                'scoring' => [
                    'monthly_shortfall_bdt' => [
                        'type' => 'money',
                        'label' => 'প্রতি মাসে গড়ে কত টাকা ঘাটতি থাকে?',
                    ],
                    'months_of_shortfall_last_year' => [
                        'type' => 'int',
                        'label' => 'গত ১২ মাসে কত মাস ঘাটতি ছিল?',
                        'min' => 0,
                        'max' => 12,
                    ],
                    'children_out_of_school_count' => [
                        'type' => 'int',
                        'label' => 'খরচের কারণে কতজন সন্তানের পড়াশোনা বন্ধ আছে?',
                        'min' => 0,
                        'max' => 20,
                    ],
                    'postponed_medical_treatment' => [
                        'type' => 'yesno_unknown',
                        'label' => 'টাকার অভাবে চিকিৎসা পিছিয়ে দিতে হয়েছে কি?',
                    ],
                    'borrows_for_daily_expense' => [
                        'type' => 'select',
                        'label' => 'দৈনন্দিন খরচের জন্য ধার করতে হয় কি?',
                        'options' => [
                            'never' => 'কখনও নয়',
                            'sometimes' => 'মাঝে মাঝে',
                            'often' => 'প্রায়ই',
                            'always' => 'প্রায় সবসময়',
                        ],
                    ],
                    'low_income_months_per_year' => [
                        'type' => 'int',
                        'label' => 'বছরে কত মাস আয় স্বাভাবিকের চেয়ে কম থাকে?',
                        'min' => 0,
                        'max' => 12,
                    ],
                    'has_any_savings' => [
                        'type' => 'yesno_unknown',
                        'label' => 'কোনো সঞ্চয় আছে কি?',
                    ],
                ],
            ],

            'gharimin' => [
                'key' => 'gharimin',
                'label' => 'গারিমীন (ঋণগ্রস্ত)',
                'label_en' => 'Gharimin',
                'summary' => 'মৌলিক ও বৈধ প্রয়োজনে ঋণ করেছেন, কিন্তু এখন সেই ঋণ পরিশোধ করার সামর্থ্য নেই।',
                'examples' => [
                    'চিকিৎসা, খাবার, বাসস্থান বা শিক্ষার প্রয়োজনে ঋণ নিয়েছেন',
                    'নিজের সামর্থ্যে ঋণ পরিশোধ সম্ভব নয়',
                    'পাওনাদারের চাপ বা আইনি ঝামেলার আশঙ্কা আছে',
                ],
                'note' => 'সুদি ব্যবসা, জুয়া বা বিলাসিতার ঋণ সাধারণত এই খাতে গণ্য হয় না।',
                'shariah_review' => false,
                'eligibility' => [
                    'has_outstanding_debt' => [
                        'type' => 'yesno',
                        'label' => 'বর্তমানে পরিশোধ করতে হবে এমন ঋণ আছে কি?',
                    ],
                    'total_outstanding_debt_bdt' => [
                        'type' => 'money',
                        'label' => 'বর্তমানে মোট বাকি ঋণের পরিমাণ (টাকা)',
                    ],
                    'debt_for_essential_need' => [
                        'type' => 'yesno_unknown',
                        'label' => 'ঋণটি মৌলিক ও বৈধ প্রয়োজনে নেওয়া হয়েছে কি?',
                        'help' => 'যেমন চিকিৎসা, খাবার, বাসস্থান, শিক্ষা',
                    ],
                    'debt_from_haram_or_luxury' => [
                        'type' => 'yesno_unknown',
                        'label' => 'ঋণটি কি সুদি ব্যবসা, জুয়া বা বিলাসিতার জন্য নেওয়া?',
                    ],
                    'repayment_capacity' => [
                        'type' => 'select',
                        'label' => 'নিজের সামর্থ্যে ঋণ পরিশোধ করতে পারবেন কি?',
                        'options' => [
                            'no' => 'না, পারব না',
                            'partially' => 'আংশিক পারব',
                            'yes' => 'হ্যাঁ, পারব',
                            'unknown' => 'জানি না',
                        ],
                    ],
                ],
                'scoring' => [
                    'essential_debt_bdt' => [
                        'type' => 'money',
                        'label' => 'মৌলিক প্রয়োজনে নেওয়া ঋণের পরিমাণ (টাকা)',
                    ],
                    'monthly_installment_bdt' => [
                        'type' => 'money',
                        'label' => 'মাসিক কিস্তির পরিমাণ (টাকা)',
                    ],
                    'months_overdue' => [
                        'type' => 'int',
                        'label' => 'কত মাস ধরে কিস্তি বাকি পড়ে আছে?',
                        'min' => 0,
                        'max' => 600,
                    ],
                    'number_of_creditors' => [
                        'type' => 'int',
                        'label' => 'কতজন পাওনাদার আছে?',
                        'min' => 0,
                        'max' => 100,
                    ],
                    'lender_pressure_level' => [
                        'type' => 'select',
                        'label' => 'পাওনাদারের চাপ কেমন?',
                        'options' => [
                            'none' => 'চাপ নেই',
                            'mild' => 'সামান্য',
                            'strong' => 'তীব্র',
                            'severe' => 'অত্যন্ত তীব্র',
                        ],
                    ],
                    'legal_action_risk' => [
                        'type' => 'yesno_unknown',
                        'label' => 'মামলা বা আইনি ব্যবস্থার আশঙ্কা আছে কি?',
                    ],
                    'collateral_at_risk' => [
                        'type' => 'yesno_unknown',
                        'label' => 'বন্ধক রাখা সম্পদ হারানোর ঝুঁকি আছে কি?',
                    ],
                    'debt_caused_by_medical_emergency' => [
                        'type' => 'yesno_unknown',
                        'label' => 'ঋণটি কি হঠাৎ চিকিৎসা প্রয়োজনে নিতে হয়েছে?',
                    ],
                ],
            ],

            'ibn_us_sabil' => [
                'key' => 'ibn_us_sabil',
                'label' => 'ইবনুস সাবীল (অসহায় মুসাফির)',
                'label_en' => 'Ibnus Sabil',
                'summary' => 'সফর অবস্থায় আটকে পড়েছেন — হাতে টাকা নেই এবং বাড়ি থেকেও টাকা আনার উপায় নেই।',
                'examples' => [
                    'নিজ এলাকা থেকে দূরে আটকে আছেন',
                    'ফেরার খরচ বা থাকা-খাওয়ার টাকা নেই',
                    'বাড়ি থেকে টাকা পাঠানোর সুযোগ নেই',
                ],
                'note' => 'বাড়িতে সম্পদ থাকলেও এখন হাতে না পাওয়ায় এই খাতে গণ্য হতে পারেন।',
                'shariah_review' => false,
                'eligibility' => [
                    'is_currently_away_from_home' => [
                        'type' => 'yesno',
                        'label' => 'এখন কি নিজ এলাকা বা বাড়ি থেকে দূরে আছেন?',
                    ],
                    'is_stranded' => [
                        'type' => 'yesno',
                        'label' => 'সফরে আটকে পড়েছেন কি (ফেরা বা এগোনো সম্ভব হচ্ছে না)?',
                    ],
                    'has_money_in_hand' => [
                        'type' => 'yesno_unknown',
                        'label' => 'এখন হাতে প্রয়োজনীয় টাকা আছে কি?',
                    ],
                    'can_receive_money_from_home' => [
                        'type' => 'yesno_unknown',
                        'label' => 'বাড়ি বা পরিচিতজন থেকে টাকা আনার সুযোগ আছে কি?',
                    ],
                    'required_travel_amount_bdt' => [
                        'type' => 'money',
                        'label' => 'ফেরা ও আপাতত চলার জন্য কত টাকা প্রয়োজন?',
                    ],
                    'current_location' => [
                        'type' => 'text',
                        'label' => 'বর্তমানে কোথায় আছেন?',
                    ],
                    'travel_destination' => [
                        'type' => 'text',
                        'label' => 'কোথায় যাওয়ার প্রয়োজন?',
                        'optional' => true,
                    ],
                ],
                'scoring' => [
                    'days_stranded' => [
                        'type' => 'int',
                        'label' => 'কত দিন ধরে আটকে আছেন?',
                        'min' => 0,
                        'max' => 3650,
                    ],
                    'distance_from_home_km' => [
                        'type' => 'int',
                        'label' => 'বাড়ি থেকে আনুমানিক কত কিলোমিটার দূরে?',
                        'min' => 0,
                        'max' => 20000,
                    ],
                    'has_shelter_now' => [
                        'type' => 'yesno_unknown',
                        'label' => 'এখন থাকার জায়গা আছে কি?',
                    ],
                    'has_food_now' => [
                        'type' => 'yesno_unknown',
                        'label' => 'এখন খাবারের ব্যবস্থা আছে কি?',
                    ],
                    'has_local_contact' => [
                        'type' => 'yesno_unknown',
                        'label' => 'স্থানীয়ভাবে পরিচিত কেউ বা সহায়তা আছে কি?',
                    ],
                    'has_medical_need_now' => [
                        'type' => 'yesno_unknown',
                        'label' => 'এখন কোনো চিকিৎসা প্রয়োজন আছে কি?',
                    ],
                    'travelling_with_dependents_count' => [
                        'type' => 'int',
                        'label' => 'সঙ্গে কতজন নির্ভরশীল ব্যক্তি আছে?',
                        'min' => 0,
                        'max' => 30,
                    ],
                    'safety_risk_level' => [
                        'type' => 'select',
                        'label' => 'নিরাপত্তার ঝুঁকি কেমন?',
                        'options' => [
                            'none' => 'ঝুঁকি নেই',
                            'low' => 'কম',
                            'moderate' => 'মধ্যম',
                            'high' => 'বেশি',
                        ],
                    ],
                ],
            ],

            'muallafat_ul_qulub' => [
                'key' => 'muallafat_ul_qulub',
                'label' => 'মুআল্লাফাতুল কুলুব (নব-মুসলিম)',
                'label_en' => 'Muallafat-ul-Qulub',
                'summary' => 'সম্প্রতি ইসলাম গ্রহণ করেছেন এবং এ কারণে পরিবার বা সমাজের সহায়তা হারিয়েছেন অথবা ঝুঁকিতে আছেন।',
                'examples' => [
                    'ইসলাম গ্রহণের পর পরিবার থেকে বিচ্ছিন্ন হয়েছেন',
                    'কাজ বা আয়ের উৎস হারিয়েছেন',
                    'থাকার জায়গা বা নিরাপত্তার সমস্যা হয়েছে',
                ],
                'note' => 'এই খাতে শরিয়াহ বোর্ডের অনুমোদন প্রয়োজন হবে।',
                'shariah_review' => true,
                'eligibility' => [
                    'accepted_islam' => [
                        'type' => 'yesno',
                        'label' => 'আপনি ইসলাম গ্রহণ করেছেন কি?',
                    ],
                    'months_since_conversion' => [
                        'type' => 'int',
                        'label' => 'ইসলাম গ্রহণের কত মাস হয়েছে?',
                        'min' => 0,
                        'max' => 900,
                    ],
                    'lost_family_support' => [
                        'type' => 'yesno_unknown',
                        'label' => 'ইসলাম গ্রহণের কারণে পরিবারের সহায়তা হারিয়েছেন কি?',
                    ],
                    'lost_livelihood' => [
                        'type' => 'yesno_unknown',
                        'label' => 'কাজ বা আয়ের উৎস হারিয়েছেন কি?',
                    ],
                    'facing_social_threat' => [
                        'type' => 'yesno_unknown',
                        'label' => 'নিরাপত্তা বা সামাজিক ঝুঁকিতে আছেন কি?',
                    ],
                    'verification_reference' => [
                        'type' => 'text',
                        'label' => 'রেফারেন্স (মসজিদ, প্রতিষ্ঠান বা দায়িত্বশীল ব্যক্তি)',
                        'optional' => true,
                    ],
                ],
                'scoring' => [
                    'family_rejection_level' => [
                        'type' => 'select',
                        'label' => 'পরিবারের পক্ষ থেকে বিচ্ছিন্নতা কেমন?',
                        'options' => [
                            'none' => 'নেই',
                            'partial' => 'আংশিক',
                            'complete' => 'সম্পূর্ণ বিচ্ছিন্ন',
                        ],
                    ],
                    'lost_income_amount_bdt' => [
                        'type' => 'money',
                        'label' => 'ইসলাম গ্রহণের কারণে হারানো মাসিক আয় (টাকা)',
                    ],
                    'needs_shelter' => [
                        'type' => 'yesno',
                        'label' => 'থাকার জায়গার ব্যবস্থা প্রয়োজন কি?',
                    ],
                    'social_threat_level' => [
                        'type' => 'select',
                        'label' => 'সামাজিক বা নিরাপত্তা ঝুঁকি কেমন?',
                        'options' => [
                            'none' => 'নেই',
                            'low' => 'কম',
                            'moderate' => 'মধ্যম',
                            'high' => 'বেশি',
                        ],
                    ],
                    'needs_deen_education_support' => [
                        'type' => 'yesno_unknown',
                        'label' => 'দ্বীনি শিক্ষা বা প্রশিক্ষণ সহায়তা প্রয়োজন কি?',
                    ],
                    'has_community_support' => [
                        'type' => 'yesno_unknown',
                        'label' => 'স্থানীয় মুসলিম সমাজের সহায়তা পাচ্ছেন কি?',
                    ],
                    'dependents_also_converted' => [
                        'type' => 'int',
                        'label' => 'সঙ্গে আর কতজন নির্ভরশীল ইসলাম গ্রহণ করেছেন?',
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
            ],

            'fi_sabilillah' => [
                'key' => 'fi_sabilillah',
                'label' => 'ফী সাবীলিল্লাহ',
                'label_en' => 'Fi Sabilillah',
                'summary' => 'প্রতিষ্ঠান-অনুমোদিত দ্বীনি শিক্ষা বা দাওয়াহ কাজে পূর্ণকালীন নিয়োজিত, কিন্তু প্রয়োজনীয় খরচ চালানোর সামর্থ্য নেই।',
                'examples' => [
                    'পূর্ণকালীন দ্বীনি শিক্ষার্থী',
                    'অনুমোদিত দাওয়াহ বা দ্বীনি খিদমতে নিয়োজিত',
                    'প্রতিষ্ঠানের সুপারিশ আছে কিন্তু খরচের ঘাটতি আছে',
                ],
                'note' => 'এই খাতে শরিয়াহ বোর্ডের অনুমোদন প্রয়োজন হবে।',
                'shariah_review' => true,
                'eligibility' => [
                    'programme_type' => [
                        'type' => 'select',
                        'label' => 'কার্যক্রমের ধরন',
                        'options' => [
                            'full_time_deen_study' => 'পূর্ণকালীন দ্বীনি শিক্ষা',
                            'dawah_service' => 'দাওয়াহ কার্যক্রম',
                            'islamic_teaching' => 'দ্বীনি শিক্ষাদান',
                            'other_approved' => 'অন্য অনুমোদিত খিদমত',
                        ],
                    ],
                    'programme_name' => [
                        'type' => 'text',
                        'label' => 'প্রতিষ্ঠান বা কার্যক্রমের নাম',
                    ],
                    'is_full_time' => [
                        'type' => 'yesno',
                        'label' => 'পূর্ণকালীনভাবে নিয়োজিত কি?',
                    ],
                    'has_institutional_endorsement' => [
                        'type' => 'yesno_unknown',
                        'label' => 'প্রতিষ্ঠানের সুপারিশ বা প্রত্যয়ন আছে কি?',
                    ],
                    'required_support_bdt' => [
                        'type' => 'money',
                        'label' => 'প্রয়োজনীয় মাসিক সহায়তা (টাকা)',
                    ],
                    'other_funding_bdt' => [
                        'type' => 'money',
                        'label' => 'অন্য উৎস থেকে প্রাপ্ত মাসিক সহায়তা (টাকা)',
                    ],
                ],
                'scoring' => [
                    'programme_duration_months' => [
                        'type' => 'int',
                        'label' => 'কার্যক্রম বা শিক্ষার মোট সময়কাল (মাস)',
                        'min' => 0,
                        'max' => 600,
                    ],
                    'months_completed' => [
                        'type' => 'int',
                        'label' => 'কত মাস সম্পন্ন হয়েছে?',
                        'min' => 0,
                        'max' => 600,
                    ],
                    'has_alternative_income' => [
                        'type' => 'yesno_unknown',
                        'label' => 'অন্য কোনো আয়ের উৎস আছে কি?',
                    ],
                    'family_depends_on_applicant' => [
                        'type' => 'yesno_unknown',
                        'label' => 'পরিবার আপনার উপর নির্ভরশীল কি?',
                    ],
                    'programme_at_risk_without_support' => [
                        'type' => 'yesno',
                        'label' => 'সহায়তা না পেলে কার্যক্রম বন্ধ হয়ে যাবে কি?',
                    ],
                    'endorsement_strength' => [
                        'type' => 'select',
                        'label' => 'প্রত্যয়নের ধরন',
                        'options' => [
                            'none' => 'নেই',
                            'verbal' => 'মৌখিক',
                            'written' => 'লিখিত',
                            'institutional_guarantee' => 'প্রাতিষ্ঠানিক নিশ্চয়তা',
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        $normalized = self::normalizeKey($key);
        return self::all()[$normalized] ?? null;
    }

    public static function label(string $key): string
    {
        $cat = self::get($key);
        return $cat['label'] ?? $key;
    }

    public static function filterValid(array $keys): array
    {
        $validKeys = array_keys(self::all());
        $normalizedInput = array_map([self::class, 'normalizeKey'], $keys);
        return array_values(array_intersect($validKeys, array_unique($normalizedInput)));
    }
}
