<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\BeneficiaryHousehold;
use App\Models\CaseRecord;
use App\Services\ZakatCategoriesRegistry;
use App\Services\ZakatEligibilityEngine;
use App\Services\ZakatScoringFeatures;
use App\Services\MLScoringService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PublicBeneficiaryController extends Controller
{
    public function create(Request $request)
    {
        $step = (int) $request->query('step', 1);

        if ($step === 2) {
            $step1Data = Session::get('zakat_app_step1', []);
            if (empty($step1Data['categories'])) {
                return redirect()->route('public.beneficiary.register', ['step' => 1]);
            }
            $categories = ZakatCategoriesRegistry::filterValid($step1Data['categories']);
            $step2Data = Session::get('zakat_app_step2', []);

            return view('public.beneficiary.register_step2', compact('categories', 'step2Data'));
        }

        if ($step === 3) {
            $step1Data = Session::get('zakat_app_step1', []);
            $step2Data = Session::get('zakat_app_step2', []);
            $autoEvaluation = Session::get('zakat_app_auto_eval', []);

            if (empty($step1Data['categories']) || empty($step2Data)) {
                return redirect()->route('public.beneficiary.register', ['step' => 1]);
            }

            $categories = ZakatCategoriesRegistry::filterValid($step1Data['categories']);
            $eligibleCategories = array_keys(array_filter($autoEvaluation, fn($verdict) => !empty($verdict['eligible'])));
            
            // Fallback: if none auto-eligible, allow user to fill for selected categories
            if (empty($eligibleCategories)) {
                $eligibleCategories = $categories;
            }

            $step3Data = Session::get('zakat_app_step3', []);

            return view('public.beneficiary.register_step3', compact(
                'categories',
                'step2Data',
                'autoEvaluation',
                'eligibleCategories',
                'step3Data'
            ));
        }

        // Step 1 default
        $step1Data = Session::get('zakat_app_step1', []);
        $selectedCategories = $step1Data['categories'] ?? [];
        $allCategories = ZakatCategoriesRegistry::all();

        return view('public.beneficiary.register_step1', compact('allCategories', 'selectedCategories'));
    }

    public function storeStep1(Request $request)
    {
        $request->validate([
            'categories'   => 'required|array|min:1',
            'categories.*' => 'string',
        ], [
            'categories.required' => 'অনুগ্রহ করে অন্তত একটি যাকাত খাত নির্বাচন করুন।',
        ]);

        $validCategories = ZakatCategoriesRegistry::filterValid($request->categories);

        if (empty($validCategories)) {
            return redirect()->back()->withErrors(['categories' => 'সঠিক যাকাত খাত নির্বাচন করুন।']);
        }

        Session::put('zakat_app_step1', [
            'categories' => $validCategories,
        ]);

        return redirect()->route('public.beneficiary.register', ['step' => 2]);
    }

    public function storeStep2(Request $request)
    {
        $request->validate([
            'primary_person_name'        => 'required|string|max:255',
            'mobile'                     => 'required|string|max:20',
            'identity_type'              => 'nullable|string',
            'identity_no'                => 'nullable|string|max:50',
            'gender'                     => 'nullable|string',
            'division'                   => 'required|string',
            'district'                   => 'required|string',
            'upazila'                    => 'nullable|string',
            'union'                      => 'nullable|string',
            'address'                    => 'nullable|string|max:500',
            'is_muslim'                  => 'required|string|in:yes,no,unknown',
            'is_syed_family'             => 'required|string|in:yes,no,unknown',
            'total_family_members'       => 'required|integer|min:1|max:60',
            'number_of_earning_members'  => 'required|integer|min:0|max:60',
            'number_of_dependent_members' => 'required|integer|min:0|max:60',
            'family_monthly_income_bdt'  => 'required|numeric|min:0',
            'monthly_essential_need_bdt' => 'required|numeric|min:0',
            'monthly_rent_bdt'           => 'nullable|numeric|min:0',
            'monthly_medical_cost_bdt'   => 'nullable|numeric|min:0',
            'total_asset_value_bdt'      => 'nullable|numeric|min:0',
            'food_security_status'       => 'required|string',
            'living_arrangement'         => 'required|string',
            'mobile_banking_provider'    => 'required|string',
            'mobile_banking_account'     => 'required|string',
            'data_consent'               => 'required|accepted',
            'truthful_declaration'       => 'required|accepted',
        ], [
            'data_consent.accepted' => 'তথ্য ব্যবহারের অনুমতি আবশ্যক।',
            'truthful_declaration.accepted' => 'তথ্য সত্যতা নিশ্চিতকরণের ঘোষণা আবশ্যক।',
        ]);

        $step1Data = Session::get('zakat_app_step1', []);
        $categories = ZakatCategoriesRegistry::filterValid($step1Data['categories'] ?? []);
        $catEligibilityAnswers = $request->input('cat', []);

        $step2Data = array_merge($request->except(['_token', 'cat']), [
            'cat_eligibility' => $catEligibilityAnswers,
        ]);

        // Evaluate provisional eligibility with rule engine
        $autoEvaluation = ZakatEligibilityEngine::evaluate($step2Data, $catEligibilityAnswers);

        Session::put('zakat_app_step2', $step2Data);
        Session::put('zakat_app_auto_eval', $autoEvaluation);

        return redirect()->route('public.beneficiary.register', ['step' => 3]);
    }

    public function store(Request $request)
    {
        $step1Data = Session::get('zakat_app_step1', []);
        $step2Data = Session::get('zakat_app_step2', []);
        $autoEvaluation = Session::get('zakat_app_auto_eval', []);

        // Fallback for direct / legacy single-page POST
        if (empty($step1Data) || empty($step2Data)) {
            return $this->storeLegacySinglePage($request);
        }

        $categories = ZakatCategoriesRegistry::filterValid($step1Data['categories'] ?? []);
        $catScoringAnswers = $request->input('cat', []);

        // Calculate all 15 financial ratios
        $calculatedRatios = ZakatScoringFeatures::calculate($step2Data, $catScoringAnswers);

        // Determine primary category (first eligible category or first selected category)
        $primaryCategory = $categories[0] ?? 'fakir';
        foreach ($categories as $catKey) {
            if (!empty($autoEvaluation[$catKey]['eligible'])) {
                $primaryCategory = $catKey;
                break;
            }
        }

        // Run ML Scoring Service (Inference + Heuristic Fallback + Feature Vector Extraction)
        $mlService = app(MLScoringService::class);
        $scoringResult = $mlService->predictPriorityScore(
            array_merge($step2Data, [
                'category_eligibility_answers_json' => $step2Data['cat_eligibility'] ?? [],
                'category_scoring_answers_json'     => $catScoringAnswers,
            ]),
            $primaryCategory
        );

        $autoEligibleCategories = array_keys(array_filter($autoEvaluation, fn($e) => !empty($e['eligible'])));
        $autoReasonCodes = [];
        foreach ($autoEvaluation as $cKey => $res) {
            if (!empty($res['reasons'])) {
                $autoReasonCodes[$cKey] = $res['reasons'];
            }
        }

        // Save Beneficiary Record
        $beneficiary = Beneficiary::create([
            'application_no'                     => Beneficiary::generateApplicationNo(),
            'primary_person_name'                => $step2Data['primary_person_name'],
            'mobile'                             => $step2Data['mobile'],
            'identity_type'                      => $step2Data['identity_type'] ?? 'none',
            'identity_no'                        => $step2Data['identity_no'] ?? null,
            'gender'                             => $step2Data['gender'] ?? null,
            'zakat_category'                     => $primaryCategory,
            'mobile_banking_provider'            => $step2Data['mobile_banking_provider'],
            'mobile_banking_account'             => $step2Data['mobile_banking_account'],
            'geo_area_id'                        => $step2Data['union_id'] ?? $step2Data['upazila_id'] ?? $step2Data['district_id'] ?? null,
            
            // Shariah & Policy
            'is_muslim'                          => $step2Data['is_muslim'] ?? 'unknown',
            'is_syed_family'                     => $step2Data['is_syed_family'] ?? 'unknown',
            'received_other_zakat'               => $step2Data['received_other_zakat'] ?? 'no',

            // Household Composition
            'total_family_members'               => $step2Data['total_family_members'] ?? 1,
            'number_of_earning_members'          => $step2Data['number_of_earning_members'] ?? 0,
            'number_of_dependent_members'        => $step2Data['number_of_dependent_members'] ?? 0,
            'number_of_children'                 => $step2Data['number_of_children'] ?? 0,
            'number_of_elderly_members'          => $step2Data['number_of_elderly_members'] ?? 0,
            'number_of_disabled_members'         => $step2Data['number_of_disabled_members'] ?? 0,

            // Financial Breakdown
            'family_monthly_income_bdt'          => $step2Data['family_monthly_income_bdt'] ?? 0,
            'monthly_assistance_amount_bdt'      => $step2Data['monthly_assistance_amount_bdt'] ?? 0,
            'monthly_essential_need_bdt'         => $step2Data['monthly_essential_need_bdt'] ?? 0,
            'monthly_rent_bdt'                   => $step2Data['monthly_rent_bdt'] ?? 0,
            'monthly_medical_cost_bdt'           => $step2Data['monthly_medical_cost_bdt'] ?? 0,
            'total_asset_value_bdt'              => $step2Data['total_asset_value_bdt'] ?? 0,
            'productive_asset_value_bdt'         => $step2Data['productive_asset_value_bdt'] ?? 0,
            'owns_nisab_gold_silver'             => $step2Data['owns_nisab_gold_silver'] ?? 'unknown',

            // Hardship Signals & Consent
            'food_security_status'               => $step2Data['food_security_status'] ?? 'enough',
            'meals_per_day'                      => $step2Data['meals_per_day'] ?? null,
            'living_arrangement'                 => $step2Data['living_arrangement'] ?? 'own_house',
            'has_disability_flag'                => $step2Data['has_disability_flag'] ?? 'no',
            'has_serious_illness_flag'           => $step2Data['has_serious_illness_flag'] ?? 'no',
            'requested_support_amount_bdt'       => $step2Data['requested_support_amount_bdt'] ?? 0,
            'applicant_need_summary'             => $step2Data['applicant_need_summary'] ?? null,
            'data_consent'                       => true,
            'truthful_declaration'               => true,

            // Multi-Category Selection & Dynamic Form JSON
            'applied_categories_json'            => $categories,
            'category_eligibility_answers_json'  => $step2Data['cat_eligibility'] ?? [],
            'category_scoring_answers_json'      => $catScoringAnswers,

            // Engine & ML Predictions
            'auto_eligible_categories_json'      => $autoEligibleCategories,
            'auto_reason_codes_json'             => $autoReasonCodes,
            'calculated_ratios_json'             => $calculatedRatios,
            'ml_priority_score'                  => $scoringResult['score'],
            'ml_model_version'                   => $scoringResult['version'],
            'ml_feature_vector_json'             => $scoringResult['feature_vector'],
            
            'vulnerability_score'                => $scoringResult['score'],
            'ai_score'                           => $scoringResult['score'],
            'status'                             => 'pending',
            'ai_verification_status'             => 'pending',
        ]);

        // Create Beneficiary Household Address Record
        BeneficiaryHousehold::create([
            'beneficiary_id' => $beneficiary->id,
            'division'       => $step2Data['division'] ?? '',
            'district'       => $step2Data['district'] ?? '',
            'upazila'        => $step2Data['upazila'] ?? null,
            'union_name'     => $step2Data['union'] ?? null,
            'address'        => $step2Data['address'] ?? null,
        ]);

        // Auto-check BD Gov Social Safety Net Allowances by NID (Mock or Live DSS API)
        try {
            app(\App\Services\GovAllowanceService::class)->checkAndSave($beneficiary);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('GovAllowance auto-check skipped: ' . $e->getMessage());
        }

        // Auto-create CaseRecord for Assessment
        CaseRecord::create([
            'case_no'          => CaseRecord::generateCaseNo(),
            'beneficiary_id'   => $beneficiary->id,
            'case_type'        => 'general',
            'priority'         => $scoringResult['score'] >= 75 ? 'high' : ($scoringResult['score'] >= 45 ? 'medium' : 'low'),
            'stage'            => 'assessment',
            'source'           => 'online_ml_wizard',
            'requested_amount' => $step2Data['requested_support_amount_bdt'] ?? 0,
            'description'      => "Multi-Category Zakat Application. Primary: " . ucfirst($primaryCategory) . " (ML Priority Score: {$scoringResult['score']}/100)",
        ]);

        // Clear Session Wizard Data
        Session::forget(['zakat_app_step1', 'zakat_app_step2', 'zakat_app_step3', 'zakat_app_auto_eval']);

        return redirect()->route('public.beneficiary.success', ['application_no' => $beneficiary->application_no]);
    }

    private function storeLegacySinglePage(Request $request)
    {
        $request->validate([
            'primary_person_name' => 'required|string|max:255',
            'mobile'              => 'required|string|max:20',
            'zakat_category'      => ['required', Rule::in(Beneficiary::zakatCategoryKeys())],
            'division'            => 'required|string',
            'district'            => 'required|string',
            'mobile_banking_provider' => 'required|string',
            'mobile_banking_account'  => 'required|string',
        ]);

        $categoryKey = ZakatCategoriesRegistry::normalizeKey($request->zakat_category);

        $beneficiary = Beneficiary::create([
            'application_no'          => Beneficiary::generateApplicationNo(),
            'primary_person_name'     => $request->primary_person_name,
            'mobile'                  => $request->mobile,
            'identity_type'           => $request->identity_type ?: 'none',
            'identity_no'             => $request->identity_no,
            'zakat_category'          => $categoryKey,
            'mobile_banking_provider' => $request->mobile_banking_provider,
            'mobile_banking_account'  => $request->mobile_banking_account,
            'geo_area_id'             => $request->union_id ?: $request->upazila_id ?: $request->district_id,
            'applied_categories_json' => [$categoryKey],
            'status'                  => 'pending',
            'ai_verification_status'  => 'pending',
        ]);

        BeneficiaryHousehold::create([
            'beneficiary_id' => $beneficiary->id,
            'division'       => $request->division,
            'district'       => $request->district,
            'upazila'        => $request->upazila,
            'union_name'     => $request->union,
            'address'        => $request->address,
        ]);

        CaseRecord::create([
            'case_no'          => CaseRecord::generateCaseNo(),
            'beneficiary_id'   => $beneficiary->id,
            'case_type'        => 'general',
            'priority'         => 'medium',
            'stage'            => 'assessment',
            'source'           => 'online',
            'requested_amount' => $request->requested_amount ?? 0,
            'description'      => "Online Application for Zakat category: " . ucfirst($categoryKey),
        ]);

        return redirect()->route('public.beneficiary.success', ['application_no' => $beneficiary->application_no]);
    }

    public function success(Request $request)
    {
        $applicationNo = $request->query('application_no');
        return view('public.beneficiary.success', compact('applicationNo'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $beneficiary = $user->beneficiary;

        if (!$beneficiary) {
            $beneficiary = Beneficiary::where('mobile', $user->mobile)->first();
            if ($beneficiary && !$beneficiary->user_id) {
                $beneficiary->update(['user_id' => $user->id]);
            }
        }

        if ($beneficiary) {
            $allApplications = Beneficiary::where('mobile', $beneficiary->mobile)
                ->orderBy('created_at', 'desc')
                ->get();

            $distributions = $beneficiary->distributions()
                ->with(['caseRecord', 'disbursement'])
                ->orderBy('created_at', 'desc')
                ->get();

            $totalAidCount = $distributions->where('status', 'approved')->count();
            $totalAidAmount = $distributions->where('status', 'approved')->sum('approved_amount');
            $latestCase = $beneficiary->cases()->orderBy('created_at', 'desc')->first();
        } else {
            $allApplications = collect();
            $distributions = collect();
            $totalAidCount = 0;
            $totalAidAmount = 0;
            $latestCase = null;
        }

        return view('public.beneficiary.dashboard', compact(
            'user', 'beneficiary', 'allApplications', 'distributions', 'totalAidCount', 'totalAidAmount', 'latestCase'
        ));
    }

    public function track()
    {
        return view('public.beneficiary.track');
    }

    public function trackByCode(Request $request)
    {
        $request->validate(['application_no' => 'required|string|max:50']);
        $applicationNo = trim($request->application_no);
        $beneficiary = Beneficiary::where('application_no', $applicationNo)->first();

        if (!$beneficiary) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'আবেদন নম্বরটি পাওয়া যায়নি।'], 404);
            }
            return redirect()->back()->withInput()->with('error', 'আবেদন নম্বরটি পাওয়া যায়নি।');
        }

        $latestCase = $beneficiary->cases()->orderBy('created_at', 'desc')->first();
        $data = [
            'application_no'      => $beneficiary->application_no,
            'primary_person_name' => $this->maskName($beneficiary->primary_person_name),
            'zakat_category'      => $beneficiary->zakat_category,
            'status'              => $beneficiary->status,
            'ml_priority_score'   => $beneficiary->ml_priority_score,
            'created_at'          => $beneficiary->created_at->format('d M Y, h:i A'),
            'updated_at'          => $beneficiary->updated_at->format('d M Y, h:i A'),
            'stage'               => $latestCase ? $latestCase->stage : 'assessment',
            'outcome_status'      => $latestCase ? $latestCase->outcome_status : 'pending',
        ];

        if ($request->ajax()) {
            return response()->json(['success' => true, 'data' => $data]);
        }

        return view('public.beneficiary.track', ['searchResult' => $data, 'application_no' => $applicationNo]);
    }

    public function requestOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|string|max:20']);
        $mobile = preg_replace('/[^0-9+]/', '', trim($request->mobile));

        $exists = Beneficiary::where('mobile', $mobile)->exists();
        if (!$exists) {
            return response()->json(['success' => false, 'message' => 'এই মোবাইল নম্বরটি দিয়ে কোনো আবেদন পাওয়া যায়নি।'], 404);
        }

        $otp = config('services.sms.dev_mode', true) 
            ? config('services.sms.default_otp', '1234') 
            : str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);

        DB::table('beneficiary_otps')->insert([
            'mobile'     => $mobile,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $smsService = new \App\Services\SmsService();
        $message = "আপনার সিজেডএম আবেদন ট্র্যাকিং ওটিপি হল {$otp}। এটি ১০ মিনিটের জন্য কার্যকর থাকবে।";
        $smsService->send($mobile, $message);

        return response()->json([
            'success' => true,
            'message' => 'আপনার মোবাইলে ওটিপি পাঠানো হয়েছে।',
            'mobile'  => $mobile
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string|max:20',
            'otp'    => 'required|string|max:10',
        ]);

        $mobile = preg_replace('/[^0-9+]/', '', trim($request->mobile));
        $otp = trim($request->otp);

        $otpRecord = DB::table('beneficiary_otps')
            ->where('mobile', $mobile)
            ->where('otp', $otp)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$otpRecord) {
            return response()->json(['success' => false, 'message' => 'ওটিপি কোডটি সঠিক নয় অথবা মেয়াদ শেষ হয়ে গেছে।'], 422);
        }

        DB::table('beneficiary_otps')->where('id', $otpRecord->id)->update(['used_at' => now()]);

        session([
            'otp_verified_mobile' => $mobile,
            'otp_verified_until'  => now()->addMinutes(30)
        ]);

        return response()->json(['success' => true, 'redirect' => route('public.track.mobile')]);
    }

    public function trackByMobile(Request $request)
    {
        $mobile = session('otp_verified_mobile');
        $until = session('otp_verified_until');

        if (!$mobile || !$until || now()->isAfter($until)) {
            return redirect()->route('public.track')->with('error', 'আপনার সেশন শেষ হয়ে গেছে। অনুগ্রহ করে আবার মোবাইল নম্বর দিয়ে যাচাই করুন।');
        }

        $beneficiaries = Beneficiary::where('mobile', $mobile)->orderBy('created_at', 'desc')->get();
        $applications = [];
        foreach ($beneficiaries as $beneficiary) {
            $latestCase = $beneficiary->cases()->orderBy('created_at', 'desc')->first();
            $applications[] = [
                'application_no'      => $beneficiary->application_no,
                'primary_person_name' => $beneficiary->primary_person_name,
                'zakat_category'      => $beneficiary->zakat_category,
                'status'              => $beneficiary->status,
                'ml_priority_score'   => $beneficiary->ml_priority_score,
                'created_at'          => $beneficiary->created_at->format('d M Y'),
                'updated_at'          => $beneficiary->updated_at->format('d M Y'),
                'stage'               => $latestCase ? $latestCase->stage : 'assessment',
                'outcome_status'      => $latestCase ? $latestCase->outcome_status : 'pending',
            ];
        }

        return view('public.beneficiary.track', ['mobileResults' => $applications, 'mobile' => $mobile]);
    }

    private function maskName($name)
    {
        $parts = explode(' ', $name);
        $maskedParts = [];
        foreach ($parts as $part) {
            $len = mb_strlen($part);
            if ($len <= 2) {
                $maskedParts[] = $part;
            } else {
                $maskedParts[] = mb_substr($part, 0, 1) . str_repeat('*', $len - 2) . mb_substr($part, -1);
            }
        }
        return implode(' ', $maskedParts);
    }
}
