@extends('layouts.public')

@section('title', 'যোগ্যতা যাচাইয়ের তথ্য | ধাপ ২ / ৩')

@push('styles')
<style>
    .reg-hero { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 60%); padding: 40px 0 25px; border-bottom: 1px solid #e5e7eb; }
    .wizard-card { background: white; border: 1px solid #e5e7eb; border-radius: 20px; padding: 32px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .form-subsection { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; margin-bottom: 24px; }
    .subsection-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
    .subsection-title i { color: #2563eb; }
    .badge-cat { background: #dbeafe; color: #1e40af; font-weight: 600; font-size: 0.82rem; padding: 4px 10px; border-radius: 6px; }
</style>
@endpush

@section('content')
<div class="reg-hero">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:0.85rem;color:#9ca3af;">
            <a href="{{ url('/') }}" style="color:#3b82f6;text-decoration:none;">হোম</a>
            <i class="bi bi-chevron-right"></i> <a href="{{ route('public.beneficiary.register', ['step' => 1]) }}" style="color:#3b82f6;text-decoration:none;">খাত নির্বাচন</a>
            <i class="bi bi-chevron-right"></i> যোগ্যতার তথ্য
        </div>
        <h1 class="mb-2" style="font-weight:800;color:#0f172a;">যোগ্যতা যাচাইয়ের পারিবারিক ও আর্থিক তথ্য</h1>
        <p style="color:#64748b;max-width:700px;">নির্বাচিত খাতে আপনি বা আপনার পরিবার শরীয়াহ ও প্রয়োজন অনুযায়ী কতটুকু যোগ্য তা মূল্যায়নের জন্য সঠিক তথ্য দিন।</p>
    </div>
</div>

<div style="background:#f8fafc;padding:40px 0 60px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                @if($errors->any())
                <div class="alert alert-danger rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>অনুগ্রহ করে লাল চিহ্নিত ঘরগুলো সঠিক তথ্যে পূরণ করুন:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-weight:700;font-size:0.9rem;color:#1e293b;">ধাপ ২ / ৩ — যোগ্যতার তথ্য</span>
                        <span style="font-weight:700;color:#2563eb;">৬৬%</span>
                    </div>
                    <div style="background:#e2e8f0;border-radius:4px;height:8px;" class="mb-2">
                        <div style="background:linear-gradient(90deg, #3b82f6, #1d4ed8);height:8px;border-radius:4px;width:66%;"></div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap" style="font-size:0.85rem;">
                        <span class="text-muted">নির্বাচিত খাত:</span>
                        @foreach($categories as $catKey)
                            <span class="badge-cat">{{ \App\Services\ZakatCategoriesRegistry::label($catKey) }}</span>
                        @endforeach
                        <a href="{{ route('public.beneficiary.register', ['step' => 1]) }}" class="ms-auto text-decoration-none fw-bold" style="font-size:0.8rem;color:#2563eb;">(খাত পরিবর্তন করুন)</a>
                    </div>
                </div>

                <form method="POST" action="{{ route('public.beneficiary.step2.store') }}" class="wizard-card">
                    @csrf

                    {{-- 1. Identity & Contact --}}
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-person-badge-fill"></i> ১. ব্যক্তিগত ও পরিচয় সংক্রান্ত তথ্য</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="pub-form-label">আবেদনকারীর পূর্ণ নাম *</label>
                                <input type="text" name="primary_person_name" class="pub-form-control" value="{{ old('primary_person_name', $step2Data['primary_person_name'] ?? '') }}" required placeholder="জাতীয় পরিচয়পত্র অনুযায়ী নাম">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">মোবাইল নম্বর *</label>
                                <input type="tel" name="mobile" class="pub-form-control" value="{{ old('mobile', $step2Data['mobile'] ?? '') }}" required placeholder="01XXXXXXXXX">
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">লিঙ্গ</label>
                                <select name="gender" class="pub-form-control">
                                    <option value="male" {{ old('gender', $step2Data['gender'] ?? '') == 'male' ? 'selected' : '' }}>পুরুষ</option>
                                    <option value="female" {{ old('gender', $step2Data['gender'] ?? '') == 'female' ? 'selected' : '' }}>নারী</option>
                                    <option value="other" {{ old('gender', $step2Data['gender'] ?? '') == 'other' ? 'selected' : '' }}>অন্যান্য</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">পরিচয়পত্রের ধরন</label>
                                <select name="identity_type" class="pub-form-control">
                                    <option value="nid" {{ old('identity_type', $step2Data['identity_type'] ?? '') == 'nid' ? 'selected' : '' }}>NID (জাতীয় পরিচয়পত্র)</option>
                                    <option value="birth_cert" {{ old('identity_type', $step2Data['identity_type'] ?? '') == 'birth_cert' ? 'selected' : '' }}>জন্ম নিবন্ধন সনদ</option>
                                    <option value="none" {{ old('identity_type', $step2Data['identity_type'] ?? '') == 'none' ? 'selected' : '' }}>নেই</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">পরিচয়পত্র নম্বর</label>
                                <input type="text" name="identity_no" class="pub-form-control" value="{{ old('identity_no', $step2Data['identity_no'] ?? '') }}" placeholder="NID বা জন্ম নিবন্ধন নং">
                            </div>
                        </div>
                    </div>

                    {{-- 2. Shariah & Policy Gates --}}
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-shield-check"></i> ২. শরীয়াহ ও নীতিগত প্রশ্নাবলী</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="pub-form-label">আপনি কি মুসলিম? *</label>
                                <select name="is_muslim" class="pub-form-control" required>
                                    <option value="yes" {{ old('is_muslim', $step2Data['is_muslim'] ?? 'yes') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                    <option value="no" {{ old('is_muslim', $step2Data['is_muslim'] ?? '') == 'no' ? 'selected' : '' }}>না</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">আপনি কি সৈয়দ/হাশেমী পরিবারের? *</label>
                                <select name="is_syed_family" class="pub-form-control" required>
                                    <option value="no" {{ old('is_syed_family', $step2Data['is_syed_family'] ?? 'no') == 'no' ? 'selected' : '' }}>না</option>
                                    <option value="yes" {{ old('is_syed_family', $step2Data['is_syed_family'] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                    <option value="unknown" {{ old('is_syed_family', $step2Data['is_syed_family'] ?? '') == 'unknown' ? 'selected' : '' }}>জানা নেই</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">চলতি বছর অন্য কোথাও যাকাত পেয়েছেন?</label>
                                <select name="received_other_zakat" class="pub-form-control">
                                    <option value="no" {{ old('received_other_zakat', $step2Data['received_other_zakat'] ?? 'no') == 'no' ? 'selected' : '' }}>না</option>
                                    <option value="yes" {{ old('received_other_zakat', $step2Data['received_other_zakat'] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Location & Mobile Banking --}}
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-geo-alt-fill"></i> ৩. বাসস্থান ও মোবাইল ব্যাংকিং অ্যাকাউন্ট</div>
                        <x-location-picker :division-required="true" :district-required="true" :emit-ids="true" />
                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <label class="pub-form-label">পূর্ণাঙ্গ ঠিকানা (গ্রাম/মহল্লা, বাসা নং)</label>
                                <textarea name="address" class="pub-form-control" rows="2" placeholder="বিস্তারিত ঠিকানা লিখুন">{{ old('address', $step2Data['address'] ?? '') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">মোবাইল ব্যাংকিং সেবা *</label>
                                <select name="mobile_banking_provider" class="pub-form-control" required>
                                    <option value="bkash" {{ old('mobile_banking_provider', $step2Data['mobile_banking_provider'] ?? '') == 'bkash' ? 'selected' : '' }}>bKash (বিকাশ)</option>
                                    <option value="nagad" {{ old('mobile_banking_provider', $step2Data['mobile_banking_provider'] ?? '') == 'nagad' ? 'selected' : '' }}>Nagad (নগদ)</option>
                                    <option value="rocket" {{ old('mobile_banking_provider', $step2Data['mobile_banking_provider'] ?? '') == 'rocket' ? 'selected' : '' }}>Rocket (রকেট)</option>
                                    <option value="upay" {{ old('mobile_banking_provider', $step2Data['mobile_banking_provider'] ?? '') == 'upay' ? 'selected' : '' }}>Upay (উপায়)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">একাউন্ট নম্বর *</label>
                                <input type="text" name="mobile_banking_account" class="pub-form-control" value="{{ old('mobile_banking_account', $step2Data['mobile_banking_account'] ?? '') }}" required placeholder="01XXXXXXXXX">
                            </div>
                        </div>
                    </div>

                    {{-- 4. Household Composition & Demographics --}}
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-house-door-fill"></i> ৪. পারিবারিক তথ্য ও সদস্য বিন্যাস</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="pub-form-label">মোট পরিবারের সদস্য সংখ্যা *</label>
                                <input type="number" name="total_family_members" class="pub-form-control" min="1" max="60" value="{{ old('total_family_members', $step2Data['total_family_members'] ?? 1) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">উপার্জনকারী সদস্য সংখ্যা *</label>
                                <input type="number" name="number_of_earning_members" class="pub-form-control" min="0" max="60" value="{{ old('number_of_earning_members', $step2Data['number_of_earning_members'] ?? 0) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">নির্ভরশীল সদস্য সংখ্যা *</label>
                                <input type="number" name="number_of_dependent_members" class="pub-form-control" min="0" max="60" value="{{ old('number_of_dependent_members', $step2Data['number_of_dependent_members'] ?? 0) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">শিশু সংখ্যা (১৮ বছরের নিচে)</label>
                                <input type="number" name="number_of_children" class="pub-form-control" min="0" max="40" value="{{ old('number_of_children', $step2Data['number_of_children'] ?? 0) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">বয়োবৃদ্ধ সদস্য (৬০+ বছর)</label>
                                <input type="number" name="number_of_elderly_members" class="pub-form-control" min="0" max="40" value="{{ old('number_of_elderly_members', $step2Data['number_of_elderly_members'] ?? 0) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="pub-form-label">প্রতিবন্ধী সদস্য সংখ্যা</label>
                                <input type="number" name="number_of_disabled_members" class="pub-form-control" min="0" max="40" value="{{ old('number_of_disabled_members', $step2Data['number_of_disabled_members'] ?? 0) }}">
                            </div>
                        </div>
                    </div>

                    {{-- 5. Economic Breakdown & Assets --}}
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-cash-stack"></i> ৫. অর্থনৈতিক আয়, ব্যয় ও নিসাব সংক্রান্ত তথ্য</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="pub-form-label">পরিবারের মোট মাসিক আয় (টাকা) *</label>
                                <input type="number" step="0.01" name="family_monthly_income_bdt" class="pub-form-control" value="{{ old('family_monthly_income_bdt', $step2Data['family_monthly_income_bdt'] ?? 0) }}" required placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">অন্যান্য সাহায্য/ভাতা প্রাপ্তি (টাকা/মাস)</label>
                                <input type="number" step="0.01" name="monthly_assistance_amount_bdt" class="pub-form-control" value="{{ old('monthly_assistance_amount_bdt', $step2Data['monthly_assistance_amount_bdt'] ?? 0) }}" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">মৌলিক মাসিক প্রয়োজন/খরচ (টাকা) *</label>
                                <input type="number" step="0.01" name="monthly_essential_need_bdt" class="pub-form-control" value="{{ old('monthly_essential_need_bdt', $step2Data['monthly_essential_need_bdt'] ?? 0) }}" required placeholder="খাবার, কাপড় ও জীবনযাত্রার মাসিক খরচ">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">বাসস্থান ভাড়া (যদি থাকে, টাকা/মাস)</label>
                                <input type="number" step="0.01" name="monthly_rent_bdt" class="pub-form-control" value="{{ old('monthly_rent_bdt', $step2Data['monthly_rent_bdt'] ?? 0) }}" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">নিয়মিত ওষুধ/চিকিৎসা খরচ (টাকা/মাস)</label>
                                <input type="number" step="0.01" name="monthly_medical_cost_bdt" class="pub-form-control" value="{{ old('monthly_medical_cost_bdt', $step2Data['monthly_medical_cost_bdt'] ?? 0) }}" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">মোট জমা/সম্পদের বাজারমূল্য (টাকা)</label>
                                <input type="number" step="0.01" name="total_asset_value_bdt" class="pub-form-control" value="{{ old('total_asset_value_bdt', $step2Data['total_asset_value_bdt'] ?? 0) }}" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">জীবিকা অর্জনের সম্পদ (দোকান, রিকশা ইত্যাদি)</label>
                                <input type="number" step="0.01" name="productive_asset_value_bdt" class="pub-form-control" value="{{ old('productive_asset_value_bdt', $step2Data['productive_asset_value_bdt'] ?? 0) }}" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">নিসাব পরিমাণ সোনা/রূপা/সম্পদ আছে কি?</label>
                                <select name="owns_nisab_gold_silver" class="pub-form-control">
                                    <option value="no" {{ old('owns_nisab_gold_silver', $step2Data['owns_nisab_gold_silver'] ?? 'no') == 'no' ? 'selected' : '' }}>না</option>
                                    <option value="yes" {{ old('owns_nisab_gold_silver', $step2Data['owns_nisab_gold_silver'] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                    <option value="unknown" {{ old('owns_nisab_gold_silver', $step2Data['owns_nisab_gold_silver'] ?? '') == 'unknown' ? 'selected' : '' }}>জানা নেই</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 6. Living & Hardship Signals --}}
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-heart-pulse-fill"></i> ৬. বাসস্থান ও দূরবস্থার বিবরণ</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="pub-form-label">খাদ্য নিরাপত্তার অবস্থা *</label>
                                <select name="food_security_status" class="pub-form-control" required>
                                    <option value="enough" {{ old('food_security_status', $step2Data['food_security_status'] ?? '') == 'enough' ? 'selected' : '' }}>পর্যাপ্ত খাবার থাকে</option>
                                    <option value="sometimes_insufficient" {{ old('food_security_status', $step2Data['food_security_status'] ?? '') == 'sometimes_insufficient' ? 'selected' : '' }}>মাঝে মাঝে খাবারের ঘাটতি হয়</option>
                                    <option value="frequently_insufficient" {{ old('food_security_status', $step2Data['food_security_status'] ?? '') == 'frequently_insufficient' ? 'selected' : '' }}>প্রায়ই পেট ভরে খাওয়া হয় না</option>
                                    <option value="regularly_skips_meals" {{ old('food_security_status', $step2Data['food_security_status'] ?? '') == 'regularly_skips_meals' ? 'selected' : '' }}>নিয়মিত বেলা বাদ দিতে হয়</option>
                                    <option value="no_reliable_food" {{ old('food_security_status', $step2Data['food_security_status'] ?? '') == 'no_reliable_food' ? 'selected' : '' }}>নিশ্চিত খাবারের ব্যবস্থা নেই</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">বাসস্থানের ধরন *</label>
                                <select name="living_arrangement" class="pub-form-control" required>
                                    <option value="own_house" {{ old('living_arrangement', $step2Data['living_arrangement'] ?? '') == 'own_house' ? 'selected' : '' }}>নিজের ঘর/বাড়ি</option>
                                    <option value="rented_house" {{ old('living_arrangement', $step2Data['living_arrangement'] ?? '') == 'rented_house' ? 'selected' : '' }}>ভাড়া বাড়ি</option>
                                    <option value="with_relatives" {{ old('living_arrangement', $step2Data['living_arrangement'] ?? '') == 'with_relatives' ? 'selected' : '' }}>আত্মীয়ের বাড়ি</option>
                                    <option value="informal_settlement" {{ old('living_arrangement', $step2Data['living_arrangement'] ?? '') == 'informal_settlement' ? 'selected' : '' }}>বস্তি / অনিয়মিত আবাসন</option>
                                    <option value="disaster_shelter" {{ old('living_arrangement', $step2Data['living_arrangement'] ?? '') == 'disaster_shelter' ? 'selected' : '' }}>আশ্রয়কেন্দ্র / দুর্যোগ কবলিত</option>
                                    <option value="homeless" {{ old('living_arrangement', $step2Data['living_arrangement'] ?? '') == 'homeless' ? 'selected' : '' }}>গৃহহীন</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">শারীরিক/মানসিক প্রতিবন্ধিতা আছে?</label>
                                <select name="has_disability_flag" class="pub-form-control">
                                    <option value="no" {{ old('has_disability_flag', $step2Data['has_disability_flag'] ?? 'no') == 'no' ? 'selected' : '' }}>না</option>
                                    <option value="yes" {{ old('has_disability_flag', $step2Data['has_disability_flag'] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">দীর্ঘমেয়াদী বা জটিল অসুস্থতা আছে?</label>
                                <select name="has_serious_illness_flag" class="pub-form-control">
                                    <option value="no" {{ old('has_serious_illness_flag', $step2Data['has_serious_illness_flag'] ?? 'no') == 'no' ? 'selected' : '' }}>না</option>
                                    <option value="yes" {{ old('has_serious_illness_flag', $step2Data['has_serious_illness_flag'] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">অনুরোধকৃত সহায়তার পরিমাণ (টাকা)</label>
                                <input type="number" name="requested_support_amount_bdt" class="pub-form-control" value="{{ old('requested_support_amount_bdt', $step2Data['requested_support_amount_bdt'] ?? 0) }}" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="pub-form-label">আপনার প্রয়োজনের সারসংক্ষেপ</label>
                                <input type="text" name="applicant_need_summary" class="pub-form-control" value="{{ old('applicant_need_summary', $step2Data['applicant_need_summary'] ?? '') }}" placeholder="সংক্ষেপে পরিস্থিতি লিখুন">
                            </div>
                        </div>
                    </div>

                    {{-- 7. Category-Specific Questions --}}
                    @foreach($categories as $catKey)
                    @php
                        $catSpec = \App\Services\ZakatCategoriesRegistry::get($catKey);
                        $eligibilityFields = $catSpec['eligibility'] ?? [];
                    @endphp
                    @if(!empty($eligibilityFields))
                    <div class="form-subsection" style="background:#eff6ff;border-color:#bfdbfe;">
                        <div class="subsection-title" style="color:#1e40af;"><i class="bi bi-patch-question-fill"></i> {{ $catSpec['label'] }} — খাত-নির্দিষ্ট প্রশ্নাবলী</div>
                        <div class="row g-3">
                            @foreach($eligibilityFields as $fName => $fSpec)
                            <div class="col-md-6">
                                <label class="pub-form-label">{{ $fSpec['label'] }}</label>

                                @if($fSpec['type'] === 'yesno' || $fSpec['type'] === 'yesno_unknown')
                                    <select name="cat[{{ $catKey }}][{{ $fName }}]" class="pub-form-control">
                                        <option value="no" {{ old("cat.{$catKey}.{$fName}", $step2Data['cat_eligibility'][$catKey][$fName] ?? '') == 'no' ? 'selected' : '' }}>না</option>
                                        <option value="yes" {{ old("cat.{$catKey}.{$fName}", $step2Data['cat_eligibility'][$catKey][$fName] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                        @if($fSpec['type'] === 'yesno_unknown')
                                        <option value="unknown" {{ old("cat.{$catKey}.{$fName}", $step2Data['cat_eligibility'][$catKey][$fName] ?? '') == 'unknown' ? 'selected' : '' }}>জানা নেই</option>
                                        @endif
                                    </select>

                                @elseif($fSpec['type'] === 'select')
                                    <select name="cat[{{ $catKey }}][{{ $fName }}]" class="pub-form-control">
                                        @foreach($fSpec['options'] as $oVal => $oLabel)
                                            <option value="{{ $oVal }}" {{ old("cat.{$catKey}.{$fName}", $step2Data['cat_eligibility'][$catKey][$fName] ?? '') == $oVal ? 'selected' : '' }}>{{ $oLabel }}</option>
                                        @endforeach
                                    </select>

                                @elseif($fSpec['type'] === 'money' || $fSpec['type'] === 'int')
                                    <input type="number" name="cat[{{ $catKey }}][{{ $fName }}]" class="pub-form-control" value="{{ old("cat.{$catKey}.{$fName}", $step2Data['cat_eligibility'][$catKey][$fName] ?? 0) }}">

                                @else
                                    <input type="text" name="cat[{{ $catKey }}][{{ $fName }}]" class="pub-form-control" value="{{ old("cat.{$catKey}.{$fName}", $step2Data['cat_eligibility'][$catKey][$fName] ?? '') }}">
                                @endif

                                @if(!empty($fSpec['help']))
                                    <div class="pub-form-hint">{{ $fSpec['help'] }}</div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endforeach

                    {{-- 8. Consent and Declaration --}}
                    <div class="form-subsection" style="background:#f0fdf4;border-color:#bbf7d0;">
                        <div class="subsection-title" style="color:#166534;"><i class="bi bi-file-earmark-check-fill"></i> ৮. ঘোষণা ও সম্মতি</div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="data_consent" value="1" id="consentCheck" checked required>
                            <label class="form-check-label" for="consentCheck" style="font-size:0.875rem;color:#166534;">
                                আমি সম্মত যে আমার দেওয়া তথ্য যাকাত মূল্যায়ন ও অগ্রাধিকার নিরূপণের কাজে ব্যবহার করা হবে।
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="truthful_declaration" value="1" id="truthCheck" checked required>
                            <label class="form-check-label" for="truthCheck" style="font-size:0.875rem;color:#166534;">
                                আমি ঘোষণা করছি যে প্রদত্ত সকল তথ্য সত্য। ভুল তথ্য দিলে আবেদন বাতিল হতে পারে।
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('public.beneficiary.register', ['step' => 1]) }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                            <i class="bi bi-arrow-left me-1"></i> পূর্ববর্তী ধাপ
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;">
                            যোগ্যতা যাচাই করুন <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
