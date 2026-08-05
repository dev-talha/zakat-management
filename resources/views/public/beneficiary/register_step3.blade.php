@extends('layouts.public')

@section('title', 'অগ্রাধিকার নির্ধারণের তথ্য | ধাপ ৩ / ৩')

@push('styles')
<style>
    .reg-hero { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 60%); padding: 40px 0 25px; border-bottom: 1px solid #e5e7eb; }
    .wizard-card { background: white; border: 1px solid #e5e7eb; border-radius: 20px; padding: 32px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .form-subsection { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; margin-bottom: 24px; }
    .subsection-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
    .eval-badge { font-weight: 700; font-size: 0.78rem; padding: 4px 10px; border-radius: 6px; }
    .eval-badge-eligible { background: #dcfce7; color: #15803d; }
    .eval-badge-ineligible { background: #fef3c7; color: #b45309; }
</style>
@endpush

@section('content')
<div class="reg-hero">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:0.85rem;color:#9ca3af;">
            <a href="{{ url('/') }}" style="color:#3b82f6;text-decoration:none;">হোম</a>
            <i class="bi bi-chevron-right"></i> <a href="{{ route('public.beneficiary.register', ['step' => 1]) }}" style="color:#3b82f6;text-decoration:none;">খাত নির্বাচন</a>
            <i class="bi bi-chevron-right"></i> <a href="{{ route('public.beneficiary.register', ['step' => 2]) }}" style="color:#3b82f6;text-decoration:none;">যোগ্যতার তথ্য</a>
            <i class="bi bi-chevron-right"></i> অগ্রাধিকারের তথ্য
        </div>
        <h1 class="mb-2" style="font-weight:800;color:#0f172a;">প্রাথমিক যোগ্যতার ফলাফল ও প্রয়োজনের মাত্রা</h1>
        <p style="color:#64748b;max-width:700px;">সিস্টেমের প্রাথমিক মূল্যায়নের ভিত্তিতে যোগ্য বিবেচিত খাতে প্রয়োজনের মাত্রা (Priority Scoring 0–100) নিরূপণের তথ্য প্রদান করুন।</p>
    </div>
</div>

<div style="background:#f8fafc;padding:40px 0 60px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-weight:700;font-size:0.9rem;color:#1e293b;">ধাপ ৩ / ৩ — অগ্রাধিকারের তথ্য</span>
                        <span style="font-weight:700;color:#16a34a;">১০০%</span>
                    </div>
                    <div style="background:#e2e8f0;border-radius:4px;height:8px;">
                        <div style="background:linear-gradient(90deg, #3b82f6, #16a34a);height:8px;border-radius:4px;width:100%;"></div>
                    </div>
                </div>

                {{-- Rule Engine Provisional Verdict Summary --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background:#ffffff;">
                    <h5 style="font-weight:700;color:#0f172a;" class="mb-3"><i class="bi bi-cpu-fill text-primary me-2"></i>প্রাথমিক স্বয়ংক্রিয় মূল্যায়ন ফলাফল</h5>
                    <div class="list-group list-group-flush border rounded-3 overflow-hidden mb-3">
                        @foreach($categories as $catKey)
                        @php
                            $res = $autoEvaluation[$catKey] ?? ['eligible' => false, 'reasons' => []];
                            $isEligible = !empty($res['eligible']);
                        @endphp
                        <div class="list-group-item d-flex align-items-center justify-content-between p-3">
                            <div>
                                <strong style="font-size:1rem;color:#0f172a;">{{ \App\Services\ZakatCategoriesRegistry::label($catKey) }}</strong>
                                @if(!empty($res['reasons']))
                                    <div style="font-size:0.8rem;color:#64748b;" class="mt-1">
                                        কারণ কোড: {{ implode(', ', $res['reasons']) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                @if($isEligible)
                                    <span class="eval-badge eval-badge-eligible"><i class="bi bi-check-circle-fill me-1"></i> প্রাথমিক যোগ্য</span>
                                @else
                                    <span class="eval-badge eval-badge-ineligible"><i class="bi bi-exclamation-circle-fill me-1"></i> পুনঃপর্যালোচনা প্রয়োজন</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p style="font-size:0.82rem;color:#64748b;margin:0;">
                        * এটি একটি স্বচ্ছ রুল-ইঞ্জিনের সাময়িক প্রাক-মূল্যায়ন। ফিল্ড ভেরিফায়ার ও বোর্ডে চূড়ান্ত যাচাইয়ের পর চূড়ান্ত সিদ্ধান্ত গৃহীত হবে।
                    </p>
                </div>

                <form method="POST" action="{{ route('public.beneficiary.store') }}" class="wizard-card">
                    @csrf

                    <h4 style="font-weight:700;color:#0f172a;" class="mb-3">প্রয়োজনের তীব্রতা নিরূপণের তথ্য</h4>

                    @foreach($eligibleCategories as $catKey)
                    @php
                        $catSpec = \App\Services\ZakatCategoriesRegistry::get($catKey);
                        $askedScoring = $catSpec['scoring'] ?? [];
                    @endphp
                    @if(!empty($askedScoring))
                    <div class="form-subsection">
                        <div class="subsection-title"><i class="bi bi-bar-chart-line-fill text-primary"></i> {{ $catSpec['label'] }} — প্রয়োজনের মাত্রা সংক্রান্ত প্রশ্ন</div>
                        <div class="row g-3">
                            @foreach($askedScoring as $sName => $sSpec)
                            @if(empty($sSpec['auto']))
                            <div class="col-md-6">
                                <label class="pub-form-label">{{ $sSpec['label'] }}</label>

                                @if($sSpec['type'] === 'yesno' || $sSpec['type'] === 'yesno_unknown')
                                    <select name="cat[{{ $catKey }}][{{ $sName }}]" class="pub-form-control">
                                        <option value="no" {{ old("cat.{$catKey}.{$sName}", $step3Data[$catKey][$sName] ?? '') == 'no' ? 'selected' : '' }}>না</option>
                                        <option value="yes" {{ old("cat.{$catKey}.{$sName}", $step3Data[$catKey][$sName] ?? '') == 'yes' ? 'selected' : '' }}>হ্যাঁ</option>
                                        @if($sSpec['type'] === 'yesno_unknown')
                                        <option value="unknown" {{ old("cat.{$catKey}.{$sName}", $step3Data[$catKey][$sName] ?? '') == 'unknown' ? 'selected' : '' }}>জানা নেই</option>
                                        @endif
                                    </select>

                                @elseif($sSpec['type'] === 'select')
                                    <select name="cat[{{ $catKey }}][{{ $sName }}]" class="pub-form-control">
                                        @foreach($sSpec['options'] as $oVal => $oLabel)
                                            <option value="{{ $oVal }}" {{ old("cat.{$catKey}.{$sName}", $step3Data[$catKey][$sName] ?? '') == $oVal ? 'selected' : '' }}>{{ $oLabel }}</option>
                                        @endforeach
                                    </select>

                                @elseif($sSpec['type'] === 'money' || $sSpec['type'] === 'int')
                                    <input type="number" name="cat[{{ $catKey }}][{{ $sName }}]" class="pub-form-control" value="{{ old("cat.{$catKey}.{$sName}", $step3Data[$catKey][$sName] ?? 0) }}">

                                @else
                                    <input type="text" name="cat[{{ $catKey }}][{{ $sName }}]" class="pub-form-control" value="{{ old("cat.{$catKey}.{$sName}", $step3Data[$catKey][$sName] ?? '') }}">
                                @endif
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endforeach

                    <div class="alert alert-warning rounded-3 mb-4" style="font-size:0.85rem;">
                        <i class="bi bi-shield-lock-fill me-2"></i>
                        তথ্য জমা দেওয়ার সাথে সাথেই আপনার আবেদনের জন্য **ML Priority Score (0–100)** এবং আর্থিক অনুপাতসমূহ হিসাব করা হবে।
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('public.beneficiary.register', ['step' => 2]) }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                            <i class="bi bi-arrow-left me-1"></i> পূর্ববর্তী ধাপ
                        </a>
                        <button type="submit" class="btn btn-success px-4 py-2.5 rounded-3 fw-bold" style="background:linear-gradient(135deg,#16a34a,#15803d);border:none;">
                            <i class="bi bi-send-fill me-1"></i> চূড়ান্ত আবেদন জমা দিন
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
