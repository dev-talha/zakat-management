@extends('layouts.public')

@section('title', 'যাকাত খাত নির্বাচন | ধাপ ১ / ৩')

@push('styles')
<style>
    .reg-hero { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 60%); padding: 45px 0 30px; border-bottom: 1px solid #e5e7eb; }
    .wizard-card { background: white; border: 1px solid #e5e7eb; border-radius: 20px; padding: 32px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); }
    .wizard-progress { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 24px; }
    .progress-bar-inner { background: linear-gradient(90deg, #3b82f6, #1d4ed8); height: 8px; border-radius: 4px; transition: width 0.3s ease; }
    .category-option-card {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        height: 100%;
        background: #fff;
    }
    .category-option-card:hover { border-color: #3b82f6; background: #f0f7ff; transform: translateY(-2px); }
    .category-option-card.selected { border-color: #2563eb; background: #eff6ff; box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
    .category-option-card input[type="checkbox"] { width: 20px; height: 20px; margin-top: 3px; accent-color: #2563eb; cursor: pointer; }
    .category-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .category-summary { font-size: 0.875rem; color: #475569; margin-bottom: 10px; line-height: 1.45; }
    .category-examples { font-size: 0.8125rem; color: #64748b; padding-left: 18px; margin-bottom: 0; }
    .category-note { font-size: 0.78rem; color: #d97706; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px; padding: 6px 10px; margin-top: 8px; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="reg-hero">
    <div class="container">
        <div class="d-flex align-items-center gap-2 mb-2" style="font-size:0.85rem;color:#9ca3af;">
            <a href="{{ url('/') }}" style="color:#3b82f6;text-decoration:none;">হোম</a>
            <i class="bi bi-chevron-right"></i> যাকাত আবেদন উইজার্ড
        </div>
        <h1 class="mb-2" style="font-weight:800;color:#0f172a;">আপনি কোন কোন খাতে যাকাত আবেদন করছেন?</h1>
        <p style="color:#64748b;max-width:650px;">নিচের বর্ণনা ও উদাহরণগুলো পড়ে আপনার বা আপনার পরিবারের পরিস্থিতির সাথে মেলানো খাতগুলো নির্বাচন করুন। এক বা একাধিক খাত নির্বাচন করা যাবে।</p>
    </div>
</div>

<div style="background:#f8fafc;padding:40px 0 60px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                @if($errors->any())
                <div class="alert alert-danger rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>অনুগ্রহ করে ত্রুটিগুলো সংশোধন করুন:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="wizard-progress">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="font-weight:700;font-size:0.9rem;color:#1e293b;">ধাপ ১ / ৩ — খাত নির্বাচন</span>
                        <span style="font-weight:700;color:#2563eb;">৩৩%</span>
                    </div>
                    <div style="background:#e2e8f0;border-radius:4px;height:8px;">
                        <div class="progress-bar-inner" style="width: 33%;"></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('public.beneficiary.step1.store') }}" class="wizard-card">
                    @csrf

                    <div class="mb-4 pb-3 border-bottom">
                        <h4 style="font-weight:700;color:#0f172a;margin-bottom:6px;">কুরআন নির্দেশিত যাকাতের খাতসমূহ</h4>
                        <p style="font-size:0.875rem;color:#64748b;margin:0;">ব্যক্তিগত প্রয়োজন ও দূরবস্থার ভিত্তিতে নিচের ৬টি খাতে সরাসরি আবেদন করা যায়। (আমিল ও রিকাব খাত ব্যক্তিগত প্রয়োজনভিত্তিক আবেদনের বাইরে)।</p>
                    </div>

                    <div class="row g-3 mb-4">
                        @foreach($allCategories as $key => $cat)
                        @php
                            $isChecked = in_array($key, (array)$selectedCategories);
                        @endphp
                        <div class="col-md-6">
                            <label class="category-option-card {{ $isChecked ? 'selected' : '' }}" onclick="toggleCardSelection(this)">
                                <input type="checkbox" name="categories[]" value="{{ $key }}" {{ $isChecked ? 'checked' : '' }}>
                                <div style="flex:1;">
                                    <div class="category-title">{{ $cat['label'] }}</div>
                                    <div class="category-summary">{{ $cat['summary'] }}</div>

                                    @if(!empty($cat['examples']))
                                    <ul class="category-examples">
                                        @foreach($cat['examples'] as $ex)
                                            <li>{{ $ex }}</li>
                                        @endforeach
                                    </ul>
                                    @endif

                                    @if(!empty($cat['note']))
                                    <div class="category-note">
                                        <i class="bi bi-info-circle me-1"></i> {{ $cat['note'] }}
                                    </div>
                                    @endif
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>

                    <div class="alert alert-info rounded-3 mb-4" style="font-size:0.875rem;">
                        <i class="bi bi-lightbulb-fill me-2"></i>
                        <strong>পরামর্শ:</strong> কোনো খাত নিয়ে নিশ্চিত না হলে আপনার অবস্থার কাছাকাছি থাকা সবগুলো টিক দিন। পরবর্তী ধাপে প্রদত্ত তথ্যের ভিত্তিতে আমাদের অটোমেটেড সিস্টেম আপনাকে সঠিক খাতে মূল্যায়ন করবে।
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="text-muted" style="font-size:0.875rem;">নির্বাচন সম্পন্ন করে পরবর্তী ধাপে যান</span>
                        <button type="submit" class="btn btn-primary px-4 py-2.5 rounded-3 fw-bold" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;">
                            পরবর্তী ধাপ: যোগ্যতার তথ্য <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleCardSelection(card) {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (event.target !== checkbox) {
            checkbox.checked = !checkbox.checked;
        }
        if (checkbox.checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    }
</script>
@endpush
