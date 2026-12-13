@extends('layouts.public')

@section('title', 'How It Works | কীভাবে কাজ করে — CZM Bangladesh')
@section('meta_description', 'Understand exactly how CZM Bangladesh processes your Zakat — from registration and payment to AI verification and direct disbursement to beneficiaries.')

@push('styles')
<style>
    /* ── Hero ── */
    .how-hero {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e3a8a 100%);
        padding: 100px 0 80px; color: white;
        position: relative; overflow: hidden;
    }
    .how-hero::before {
        content: '';
        position: absolute; top: -80px; right: -80px;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.04) 0%, transparent 70%);
    }
    .how-hero::after {
        content: '';
        position: absolute; bottom: -60px; left: -60px;
        width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, transparent 70%);
    }
    .how-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
        color: rgba(255,255,255,0.9); font-size: 0.82rem; font-weight: 600;
        padding: 6px 18px; border-radius: 100px; margin-bottom: 24px;
    }
    .how-hero h1 {
        font-size: clamp(2.2rem, 5vw, 3.6rem); font-weight: 900;
        line-height: 1.15; margin-bottom: 20px; color: white;
    }
    .how-hero h1 span { color: #a5b4fc; }
    .how-hero p { color: rgba(255,255,255,0.72); font-size: 1.05rem; max-width: 580px; line-height: 1.75; }
    .hero-tabs {
        display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px;
    }
    .hero-tab {
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
        color: rgba(255,255,255,0.85); padding: 8px 18px; border-radius: 100px;
        font-size: 0.85rem; font-weight: 600; text-decoration: none;
        transition: all 0.2s;
    }
    .hero-tab:hover { background: rgba(255,255,255,0.2); color: white; }
    .hero-tab i { margin-right: 6px; }

    /* ── Journey Overview ── */
    .journey-section { padding: 96px 0; background: white; }
    .journey-step {
        text-align: center; padding: 20px;
        transition: all 0.3s;
    }
    .journey-step:hover .step-circle { transform: scale(1.08); }
    .step-circle {
        width: 80px; height: 80px; border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.5rem;
        margin: 0 auto 16px;
        box-shadow: 0 8px 24px rgba(59,130,246,0.3);
        transition: transform 0.3s;
        position: relative;
    }
    .step-circle.green  { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 8px 24px rgba(16,185,129,0.3); }
    .step-circle.amber  { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 8px 24px rgba(245,158,11,0.3); }
    .step-circle.purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); box-shadow: 0 8px 24px rgba(139,92,246,0.3); }
    .step-circle.rose   { background: linear-gradient(135deg, #f43f5e, #be123c); box-shadow: 0 8px 24px rgba(244,63,94,0.3); }
    .step-circle .step-num {
        position: absolute; top: -6px; right: -6px;
        width: 28px; height: 28px; background: white;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem; font-weight: 800; color: #374151;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .journey-step h5 { font-size: 1rem; font-weight: 700; color: #111827; margin-bottom: 8px; }
    .journey-step p  { font-size: 0.875rem; color: #6b7280; line-height: 1.65; max-width: 180px; margin: 0 auto; }
    .journey-arrow {
        display: flex; align-items: center; justify-content: center;
        color: #d1d5db; font-size: 1.5rem; padding-top: 40px;
    }

    /* ── Donor Journey ── */
    .donor-section { padding: 96px 0; background: #f0fdf4; }
    .step-card {
        background: white; border-radius: 20px;
        padding: 36px; border: 1px solid #e5e7eb;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        display: flex; gap: 24px; align-items: flex-start;
        margin-bottom: 20px;
        transition: all 0.3s;
        position: relative;
    }
    .step-card:hover { transform: translateX(4px); box-shadow: 0 8px 40px rgba(0,0,0,0.08); }
    .step-card::before {
        content: '';
        position: absolute; left: -1px; top: 20%; bottom: 20%;
        width: 4px; border-radius: 0 4px 4px 0;
    }
    .step-card.green::before  { background: #10b981; }
    .step-card.blue::before   { background: #3b82f6; }
    .step-card.amber::before  { background: #f59e0b; }
    .step-card.purple::before { background: #8b5cf6; }
    .step-card.rose::before   { background: #f43f5e; }
    .step-num-badge {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; font-weight: 800; color: white;
        flex-shrink: 0;
    }
    .step-card h4 { font-size: 1.1rem; font-weight: 700; color: #111827; margin-bottom: 8px; }
    .step-card p  { font-size: 0.9rem; color: #6b7280; line-height: 1.7; margin: 0; }
    .step-detail {
        display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px;
    }
    .step-tag {
        background: #f3f4f6; color: #374151;
        font-size: 0.78rem; font-weight: 600;
        padding: 4px 12px; border-radius: 20px;
        display: inline-flex; align-items: center; gap: 4px;
    }

    /* ── Beneficiary Journey ── */
    .bene-section { padding: 96px 0; background: #eff6ff; }

    /* ── Technology ── */
    .tech-section { padding: 96px 0; background: white; }
    .tech-card {
        background: #f8faf9; border-radius: 20px; padding: 32px;
        border: 1px solid #e5e7eb; height: 100%;
        transition: all 0.3s;
    }
    .tech-card:hover { background: white; box-shadow: 0 8px 40px rgba(0,0,0,0.08); transform: translateY(-4px); }
    .tech-icon {
        width: 56px; height: 56px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; margin-bottom: 18px;
    }
    .tech-card h4 { font-size: 1rem; font-weight: 700; color: #111827; margin-bottom: 10px; }
    .tech-card p  { font-size: 0.875rem; color: #6b7280; line-height: 1.7; margin: 0; }

    /* ── FAQ ── */
    .faq-section { padding: 96px 0; background: #f8faf9; }
    .faq-item {
        background: white; border: 1px solid #e5e7eb;
        border-radius: 14px; padding: 24px 28px;
        margin-bottom: 12px; cursor: pointer;
        transition: all 0.3s;
    }
    .faq-item:hover { border-color: #10b981; }
    .faq-q {
        font-weight: 700; font-size: 0.95rem; color: #111827;
        display: flex; justify-content: space-between; align-items: center; gap: 12px;
    }
    .faq-q i { color: #10b981; font-size: 1.1rem; flex-shrink: 0; }
    .faq-a {
        font-size: 0.9rem; color: #6b7280; line-height: 1.75;
        margin-top: 12px; padding-top: 12px;
        border-top: 1px solid #f3f4f6;
    }

    /* ── CTA ── */
    .how-cta {
        background: linear-gradient(135deg, #0d6e3f 0%, #065f46 100%);
        padding: 96px 0; text-align: center;
    }
    .how-cta h2 { color: white; font-size: clamp(1.8rem,3.5vw,2.8rem); font-weight: 800; margin-bottom: 16px; }
    .how-cta p  { color: rgba(255,255,255,0.7); font-size: 1rem; max-width: 480px; margin: 0 auto 36px; }
</style>
@endpush

@section('content')

{{-- ── HERO ── --}}
<section class="how-hero">
    <div class="container" style="position:relative;z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="how-badge"><i class="bi bi-gear-fill"></i> <span data-en="Platform Process" data-bn="প্ল্যাটফর্ম প্রক্রিয়া">Platform Process</span></div>
                <h1 data-html-en="How <span>CZM Bangladesh</span><br>Handles Your Zakat" data-html-bn="<span>CZM Bangladesh</span> কীভাবে<br>আপনার যাকাত পরিচালনা করে">How <span>CZM Bangladesh</span><br>Handles Your Zakat</h1>
                <p data-en="From the moment you register to the moment a beneficiary receives aid — every step is automated, audited, and completely transparent." data-bn="আপনার নিবন্ধন থেকে শুরু করে উপকারভোগীর হাতে যাকাত পৌঁছানো পর্যন্ত — প্রতিটি ধাপ স্বয়ংক্রিয়, নিরীক্ষিত এবং সম্পূর্ণ স্বচ্ছ।">From the moment you register to the moment a beneficiary receives aid — every step is automated, audited, and completely transparent.</p>
                <div class="hero-tabs">
                    <a href="#donor-journey" class="hero-tab"><i class="bi bi-heart-fill"></i> <span data-en="Donor Journey" data-bn="দাতার ধাপ">Donor Journey</span></a>
                    <a href="#bene-journey" class="hero-tab"><i class="bi bi-hand-index-fill"></i> <span data-en="Beneficiary Journey" data-bn="উপকারভোগীর ধাপ">Beneficiary Journey</span></a>
                    <a href="#technology" class="hero-tab"><i class="bi bi-cpu-fill"></i> <span data-en="Technology" data-bn="প্রযুক্তি">Technology</span></a>
                    <a href="#faq" class="hero-tab"><i class="bi bi-question-circle-fill"></i> <span data-en="FAQ" data-bn="সাধারণ প্রশ্ন">FAQ</span></a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div style="position:relative; width:100%; max-width:400px;">
                    <div style="width:100%; height:320px; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.1); border-radius:24px; position:relative; overflow:hidden;">
                        <!-- process nodes -->
                        <div style="position:absolute; top:40px; left:40px; width:60px; height:60px; border-radius:16px; background:rgba(16, 185, 129, 0.2); border:1px solid rgba(16, 185, 129, 0.4); display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:#10b981;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <div style="position:absolute; top:68px; left:100px; width:120px; border-bottom:2px dashed rgba(255,255,255,0.2);"></div>
                        
                        <div style="position:absolute; top:40px; right:40px; width:60px; height:60px; border-radius:16px; background:rgba(59, 130, 246, 0.2); border:1px solid rgba(59, 130, 246, 0.4); display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:#3b82f6;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div style="position:absolute; top:100px; right:68px; height:80px; border-left:2px dashed rgba(255,255,255,0.2);"></div>
                        
                        <div style="position:absolute; bottom:40px; right:40px; width:60px; height:60px; border-radius:16px; background:rgba(245, 158, 11, 0.2); border:1px solid rgba(245, 158, 11, 0.4); display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:#f59e0b;">
                            <i class="bi bi-person-heart"></i>
                        </div>
                        <div style="position:absolute; bottom:68px; left:100px; width:120px; border-bottom:2px dashed rgba(255,255,255,0.2);"></div>
                        
                        <div style="position:absolute; bottom:40px; left:40px; width:60px; height:60px; border-radius:16px; background:rgba(236, 72, 153, 0.2); border:1px solid rgba(236, 72, 153, 0.4); display:flex; align-items:center; justify-content:center; font-size:1.5rem; color:#ec4899;">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div style="position:absolute; top:100px; left:68px; height:80px; border-left:2px dashed rgba(255,255,255,0.2);"></div>
                        
                        <!-- center node -->
                        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:100px; height:100px; border-radius:50%; background:rgba(255,255,255,0.1); border:2px solid rgba(255,255,255,0.3); display:flex; align-items:center; justify-content:center; font-size:2.5rem; color:white; box-shadow:0 0 40px rgba(16, 185, 129, 0.3);">
                            <i class="bi bi-arrow-repeat" style="animation: spin 8s linear infinite;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── OVERVIEW ── --}}
<section class="journey-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-map-fill"></i> <span data-en="At a Glance" data-bn="এক নজরে">At a Glance</span></div>
            <h2 class="section-title" data-en="The Complete Journey" data-bn="সম্পূর্ণ প্রক্রিয়া">The Complete Journey</h2>
            <p class="section-subtitle mx-auto" data-en="Five clear steps from donation to disbursement, all completed within 7 days on average." data-bn="দান থেকে বিতরণ পর্যন্ত পাঁচটি সুস্পষ্ট ধাপ — যা গড়ে ৭ দিনের মধ্যে সম্পন্ন হয়।">Five clear steps from donation to disbursement, all completed within 7 days on average.</p>
        </div>
        <div class="row align-items-start g-0">
            <div class="col">
                <div class="journey-step">
                    <div class="step-circle green">
                        <i class="bi bi-person-plus-fill"></i>
                        <div class="step-num">1</div>
                    </div>
                    <h5 data-en="Register" data-bn="নিবন্ধন">Register</h5>
                    <p data-en="Create your donor account with KYC verification" data-bn="কেওয়াইসি যাচাইসহ আপনার দাতা অ্যাকাউন্ট তৈরি করুন">Create your donor account with KYC verification</p>
                </div>
            </div>
            <div class="col-auto d-none d-md-flex"><div class="journey-arrow"><i class="bi bi-chevron-right"></i></div></div>
            <div class="col">
                <div class="journey-step">
                    <div class="step-circle blue">
                        <i class="bi bi-calculator-fill"></i>
                        <div class="step-num">2</div>
                    </div>
                    <h5 data-en="Calculate" data-bn="হিসাব করুন">Calculate</h5>
                    <p data-en="Use our Shariah-certified Nisab calculator" data-bn="শরীয়াহ-সার্টিফাইড নিসাব ক্যালকুলেটর ব্যবহার করুন">Use our Shariah-certified Nisab calculator</p>
                </div>
            </div>
            <div class="col-auto d-none d-md-flex"><div class="journey-arrow"><i class="bi bi-chevron-right"></i></div></div>
            <div class="col">
                <div class="journey-step">
                    <div class="step-circle amber">
                        <i class="bi bi-credit-card-fill"></i>
                        <div class="step-num">3</div>
                    </div>
                    <h5 data-en="Pay" data-bn="পরিশোধ করুন">Pay</h5>
                    <p data-en="Secure payment via bKash, Nagad, or bank" data-bn="বিকাশ, নগদ বা ব্যাংকের মাধ্যমে নিরাপদ পেমেন্ট">Secure payment via bKash, Nagad, or bank</p>
                </div>
            </div>
            <div class="col-auto d-none d-md-flex"><div class="journey-arrow"><i class="bi bi-chevron-right"></i></div></div>
            <div class="col">
                <div class="journey-step">
                    <div class="step-circle purple">
                        <i class="bi bi-shield-fill-check"></i>
                        <div class="step-num">4</div>
                    </div>
                    <h5 data-en="Audit" data-bn="যাচাই ও নিরীক্ষা">Audit</h5>
                    <p data-en="AI screening + Shariah board approval" data-bn="AI স্ক্রীনিং ও শরীয়াহ বোর্ডের অনুমোদন">AI screening + Shariah board approval</p>
                </div>
            </div>
            <div class="col-auto d-none d-md-flex"><div class="journey-arrow"><i class="bi bi-chevron-right"></i></div></div>
            <div class="col">
                <div class="journey-step">
                    <div class="step-circle rose">
                        <i class="bi bi-send-check-fill"></i>
                        <div class="step-num">5</div>
                    </div>
                    <h5 data-en="Reach" data-bn="পৌঁছে দেওয়া">Reach</h5>
                    <p data-en="Direct mobile banking transfer to beneficiary" data-bn="উপকারভোগীর কাছে সরাসরি মোবাইল ব্যাংকিং ট্রান্সফার">Direct mobile banking transfer to beneficiary</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── DONOR JOURNEY ── --}}
<section class="donor-section" id="donor-journey">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="section-badge"><i class="bi bi-heart-fill"></i> <span data-en="For Donors" data-bn="দাতাদের জন্য">For Donors</span></div>
                <h2 class="section-title" data-en="Donor Journey" data-bn="দাতার ধাপসমূহ">Donor Journey</h2>
                <p class="section-subtitle mb-4" data-en="Everything you need to fulfill your Zakat obligation — in under 10 minutes." data-bn="আপনার যাকাত আদায় করার জন্য প্রয়োজনীয় সবকিছু — ১০ মিনিটেরও কম সময়ে।">Everything you need to fulfill your Zakat obligation — in under 10 minutes.</p>
                <div style="background:white;border-radius:20px;padding:28px;border:1px solid #bbf7d0;">
                    <div style="font-weight:700;color:#166534;margin-bottom:16px;"><i class="bi bi-stopwatch-fill me-2"></i><span data-en="Average Time: 7 minutes" data-bn="গড় সময়: ৭ মিনিট">Average Time: 7 minutes</span></div>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#10b981;"></i> <span data-en="No paperwork required" data-bn="কোনো কাগজপত্রের ঝামেলা নেই">No paperwork required</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#10b981;"></i> <span data-en="Instant digital receipt" data-bn="তাৎক্ষণিক ডিজিটাল রসিদ">Instant digital receipt</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#10b981;"></i> <span data-en="Track your donation in real-time" data-bn="রিয়েল-টাইমে আপনার অনুদান ট্র্যাক করুন">Track your donation in real-time</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#10b981;"></i> <span data-en="Tax certificate for income tax return" data-bn="আয়কর রিটার্নের জন্য কর সনদ">Tax certificate for income tax return</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="step-card green">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#10b981,#059669);">1</div>
                    <div>
                        <h4 data-en="Create Your Donor Account" data-bn="আপনার দাতা অ্যাকাউন্ট তৈরি করুন">Create Your Donor Account</h4>
                        <p data-en="Register with your name, mobile number, and email. Optional: add your NID for identity verification and unlock tax certificate generation." data-bn="আপনার নাম, মোবাইল নম্বর এবং ইমেইল দিয়ে নিবন্ধন করুন। ঐচ্ছিক: পরিচয় যাচাই ও কর সনদ পেতে এনআইডি যোগ করুন।">Register with your name, mobile number, and email. Optional: add your NID for identity verification and unlock tax certificate generation.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-clock"></i> <span data-en="2 min" data-bn="২ মিনিট">2 min</span></span>
                            <span class="step-tag"><i class="bi bi-phone"></i> <span data-en="Mobile OTP" data-bn="মোবাইল ওটিপি">Mobile OTP</span></span>
                            <span class="step-tag"><i class="bi bi-shield"></i> 256-bit SSL</span>
                        </div>
                    </div>
                </div>
                <div class="step-card blue">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);">2</div>
                    <div>
                        <h4 data-en="Calculate Your Zakat Obligation" data-bn="আপনার যাকাতের পরিমাণ হিসাব করুন">Calculate Your Zakat Obligation</h4>
                        <p data-en="Our Shariah-certified calculator determines your exact Zakat due based on cash, gold, silver, business inventory, and liabilities. Nisab is updated daily based on current gold market rates." data-bn="আমাদের শরীয়াহ-সার্টিফাইড ক্যালকুলেটর নগদ, সোনা, রুপা, ব্যবসায়িক মজুদ ও দায়ের ভিত্তিতে সঠিক যাকাত নির্ণয় করে।">Our Shariah-certified calculator determines your exact Zakat due based on cash, gold, silver, business inventory, and liabilities. Nisab is updated daily based on current gold market rates.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-calculator"></i> <span data-en="Auto-calculated" data-bn="স্বয়ংক্রিয় হিসাব">Auto-calculated</span></span>
                            <span class="step-tag"><i class="bi bi-gem"></i> <span data-en="Live gold rates" data-bn="লাইভ সোনার দর">Live gold rates</span></span>
                        </div>
                    </div>
                </div>
                <div class="step-card amber">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#f59e0b,#d97706);">3</div>
                    <div>
                        <h4 data-en="Make Your Payment Securely" data-bn="নিরাপদে পেমেন্ট সম্পন্ন করুন">Make Your Payment Securely</h4>
                        <p data-en="Pay via bKash, Nagad, Rocket, or direct bank transfer. All payment gateways are PCI-DSS compliant. An official Zakat receipt is instantly generated and emailed." data-bn="বিকাশ, নগদ, রকেট বা ব্যাংক ট্রান্সফারের মাধ্যমে পরিশোধ করুন। পেমেন্টের সাথে সাথেই অফিশিয়াল ডিজিটাল রসিদ তৈরি হয়।">Pay via bKash, Nagad, Rocket, or direct bank transfer. All payment gateways are PCI-DSS compliant. An official Zakat receipt is instantly generated and emailed.</p>
                        <div class="step-detail">
                            <span class="step-tag" data-en="bKash" data-bn="বিকাশ">bKash</span>
                            <span class="step-tag" data-en="Nagad" data-bn="নগদ">Nagad</span>
                            <span class="step-tag" data-en="Rocket" data-bn="রকেট">Rocket</span>
                            <span class="step-tag" data-en="Bank Transfer" data-bn="ব্যাংক ট্রান্সফার">Bank Transfer</span>
                        </div>
                    </div>
                </div>
                <div class="step-card purple">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);">4</div>
                    <div>
                        <h4 data-en="Track Your Impact" data-bn="আপনার অনুদানের প্রভাব দেখুন">Track Your Impact</h4>
                        <p data-en="Your donor dashboard shows real-time updates as your Zakat is pooled, allocated to a specific category, disbursed to a beneficiary, and confirmed received. Full audit trail preserved." data-bn="আপনার ডোনার ড্যাশবোর্ডে যাকাত সংগ্রহ থেকে শুরু করে উপকারভোগীর হাতে পৌঁছানো পর্যন্ত রিয়েল-টাইম আপডেট দেখা যায়।">Your donor dashboard shows real-time updates as your Zakat is pooled, allocated to a specific category, disbursed to a beneficiary, and confirmed received. Full audit trail preserved.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-graph-up"></i> <span data-en="Live tracking" data-bn="লাইভ ট্র্যাকিং">Live tracking</span></span>
                            <span class="step-tag"><i class="bi bi-download"></i> <span data-en="Download certificate" data-bn="সনদ ডাউনলোড">Download certificate</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── BENEFICIARY JOURNEY ── --}}
<section class="bene-section" id="bene-journey">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="step-card blue">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);">1</div>
                    <div>
                        <h4 data-en="Submit Your Application Online" data-bn="অনলাইনে আবেদন জমা দিন">Submit Your Application Online</h4>
                        <p data-en="Fill our simple beneficiary form with household information, income, and the type of aid needed. Upload supporting documents (NID, proof of hardship). Mobile-friendly for easy submission." data-bn="পরিবারের তথ্য, আয় এবং প্রয়োজনীয় সহায়তার ধরন উল্লেখ করে সহজ ফর্মটি পূরণ করুন। মোবাইলের মাধ্যমেই সহজে আবেদন করা যায়।">Fill our simple beneficiary form with household information, income, and the type of aid needed. Upload supporting documents (NID, proof of hardship). Mobile-friendly for easy submission.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-phone"></i> <span data-en="Mobile-friendly" data-bn="মোবাইল-বান্ধব">Mobile-friendly</span></span>
                            <span class="step-tag"><i class="bi bi-translate"></i> <span data-en="Bangla / English" data-bn="বাংলা / ইংরেজি">Bangla / English</span></span>
                        </div>
                    </div>
                </div>
                <div class="step-card purple">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);">2</div>
                    <div>
                        <h4 data-en="AI-Powered Eligibility Screening" data-bn="AI-ভিত্তিক যোগ্যতা ও দারিদ্র্য স্কোরিং">AI-Powered Eligibility Screening</h4>
                        <p data-en="Our machine learning model cross-references your application against national databases, previous applications, and wealth indicators within 24 hours — flagging suspicious patterns and confirming genuine need." data-bn="আমাদের মেশিন লার্নিং মডেল ২৪ ঘণ্টার মধ্যে আবেদনের তথ্য যাচাই করে দারিদ্র্য অগ্রাধিকার স্কোর নির্ধারণ করে এবং প্রকৃত অভাবীদের শনাক্ত করে।">Our machine learning model cross-references your application against national databases, previous applications, and wealth indicators within 24 hours — flagging suspicious patterns and confirming genuine need.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-cpu"></i> <span data-en="AI scoring" data-bn="AI স্কোরিং">AI scoring</span></span>
                            <span class="step-tag"><i class="bi bi-clock"></i> <span data-en="24-hour response" data-bn="২৪ ঘণ্টার মধ্যে">24-hour response</span></span>
                        </div>
                    </div>
                </div>
                <div class="step-card amber">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#f59e0b,#d97706);">3</div>
                    <div>
                        <h4 data-en="Field Verification by Volunteers" data-bn="স্বেচ্ছাসেবক ও ইমাম দ্বারা সরেজমিন যাচাই">Field Verification by Volunteers</h4>
                        <p data-en="For larger grants, a trained volunteer visits your location to verify living conditions, income sources, and household composition. The visit is announced in advance and completed within 3 days." data-bn="প্রশিক্ষিত স্বেচ্ছাসেবক বা স্থানীয় ইমাম/মুয়াজ্জিন সরেজমিনে পরিবারের অবস্থা, আয় ও জীবনযাত্রা যাচাই করে ৩ দিনের মধ্যে রিপোর্ট প্রদান করেন।">For larger grants, a trained volunteer visits your location to verify living conditions, income sources, and household composition. The visit is announced in advance and completed within 3 days.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-person-check"></i> <span data-en="3-day visit" data-bn="৩ দিনে যাচাই">3-day visit</span></span>
                            <span class="step-tag"><i class="bi bi-shield"></i> <span data-en="Privacy respected" data-bn="গোপনীয়তা সুরক্ষিত">Privacy respected</span></span>
                        </div>
                    </div>
                </div>
                <div class="step-card green">
                    <div class="step-num-badge" style="background:linear-gradient(135deg,#10b981,#059669);">4</div>
                    <div>
                        <h4 data-en="Direct Mobile Banking Transfer" data-bn="সরাসরি মোবাইল ব্যাংকিংয়ে অর্থ প্রেরণ">Direct Mobile Banking Transfer</h4>
                        <p data-en="Upon Shariah board approval, funds are transferred directly to your bKash or Nagad account — no middleman, no delay. You receive an SMS notification with the transfer details and a follow-up welfare check in 30 days." data-bn="শরীয়াহ বোর্ডের অনুমোদনের পর কোনো মধ্যস্থতাকারী ছাড়াই সরাসরি আপনার বিকাশ বা নগদ অ্যাকাউন্টে টাকা পাঠানো হয় এবং ৩০ দিন পর ফলোআপ করা হয়।">Upon Shariah board approval, funds are transferred directly to your bKash or Nagad account — no middleman, no delay. You receive an SMS notification with the transfer details and a follow-up welfare check in 30 days.</p>
                        <div class="step-detail">
                            <span class="step-tag"><i class="bi bi-phone-fill"></i> <span data-en="bKash / Nagad" data-bn="বিকাশ / নগদ">bKash / Nagad</span></span>
                            <span class="step-tag"><i class="bi bi-check2-all"></i> <span data-en="Same-day transfer" data-bn="একই দিনে ট্রান্সফার">Same-day transfer</span></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="section-badge"><i class="bi bi-hand-index-fill"></i> <span data-en="For Beneficiaries" data-bn="উপকারভোগীদের জন্য">For Beneficiaries</span></div>
                <h2 class="section-title" data-en="Beneficiary Journey" data-bn="উপকারভোগীর ধাপসমূহ">Beneficiary Journey</h2>
                <p class="section-subtitle mb-4" data-en="Applying for Zakat aid is simple, dignified, and confidential. Our process is designed to be respectful of your situation." data-bn="যাকাত সহায়তার আবেদন করা সহজ, মর্যাদাপূর্ণ এবং সম্পূর্ণ গোপনীয়।">Applying for Zakat aid is simple, dignified, and confidential. Our process is designed to be respectful of your situation.</p>
                <div style="background:white;border-radius:20px;padding:28px;border:1px solid #bfdbfe;">
                    <div style="font-weight:700;color:#1e40af;margin-bottom:16px;"><i class="bi bi-calendar-check-fill me-2"></i><span data-en="Average Processing: 7 days" data-bn="গড় প্রসেসিং সময়: ৭ দিন">Average Processing: 7 days</span></div>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#3b82f6;"></i> <span data-en="Your information stays private" data-bn="আপনার তথ্য সম্পূর্ণ গোপন থাকে">Your information stays private</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#3b82f6;"></i> <span data-en="Free to apply — no fees" data-bn="আবেদন সম্পূর্ণ বিনামূল্যে — কোনো ফি নেই">Free to apply — no fees</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#3b82f6;"></i> <span data-en="SMS status updates throughout" data-bn="প্রতিটি ধাপে SMS আপডেট">SMS status updates throughout</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:0.875rem;color:#4b5563;">
                            <i class="bi bi-check-circle-fill" style="color:#3b82f6;"></i> <span data-en="Grievance process if declined" data-bn="বাতিল হলে আপিলের সুযোগ">Grievance process if declined</span>
                        </div>
                    </div>
                    <a href="{{ url('/apply') }}" class="btn-pub-primary mt-4 w-100" style="justify-content:center;padding:14px;">
                        <i class="bi bi-file-earmark-plus-fill"></i> <span data-en="Apply for Zakat Aid" data-bn="যাকাত সহায়তার জন্য আবেদন করুন">Apply for Zakat Aid</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── TECHNOLOGY ── --}}
<section class="tech-section" id="technology">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-cpu-fill"></i> <span data-en="Technology Stack" data-bn="প্রযুক্তি কাঠামো">Technology Stack</span></div>
            <h2 class="section-title" data-en="What Powers Our Platform" data-bn="আমাদের প্ল্যাটফর্মের মূল প্রযুক্তি">What Powers Our Platform</h2>
            <p class="section-subtitle mx-auto" data-en="We've combined the best of modern technology with strict Shariah compliance to build the most trusted Zakat platform in Bangladesh." data-bn="আধুনিক প্রযুক্তি ও কঠোর শরীয়াহ নীতিমালার সমন্বয়ে বাংলাদেশে সবচেয়ে বিশ্বস্ত যাকাত প্ল্যাটফর্ম তৈরি করা হয়েছে।">We've combined the best of modern technology with strict Shariah compliance to build the most trusted Zakat platform in Bangladesh.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="tech-card">
                    <div class="tech-icon" style="background:#f0fdf4;color:#10b981;"><i class="bi bi-robot"></i></div>
                    <h4 data-en="AI Beneficiary Screening" data-bn="AI উপকারভোগী স্ক্রীনিং">AI Beneficiary Screening</h4>
                    <p data-en="Our ML model scores eligible applicants based on multi-dimensional hardship indicators and detects fraudulent patterns in real time." data-bn="আমাদের মেশিন লার্নিং মডেল বহুমাত্রিক দারিদ্র্য সূচকের ভিত্তিতে স্কোরিং করে এবং ভুয়া আবেদন শনাক্ত করে।">Our ML model scores eligible applicants based on multi-dimensional hardship indicators and detects fraudulent patterns in real time.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tech-card">
                    <div class="tech-icon" style="background:#eff6ff;color:#3b82f6;"><i class="bi bi-link-45deg"></i></div>
                    <h4 data-en="Blockchain Anchoring" data-bn="ব্লকচেইন অ্যাঙ্করিং">Blockchain Anchoring</h4>
                    <p data-en="Every disbursement record is cryptographically hashed and anchored to an immutable ledger, allowing donors to verify transactions independently." data-bn="প্রতিটি বিতরণ রেকর্ড ক্রিপ্টোগ্রাফিক হ্যাশের মাধ্যমে অপরিবর্তনীয় লেজারে সংরক্ষিত থাকে, যা যেকোনো সময় যাচাই করা যায়।">Every disbursement record is cryptographically hashed and anchored to an immutable ledger, allowing donors to verify transactions independently.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tech-card">
                    <div class="tech-icon" style="background:#fffbeb;color:#f59e0b;"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4 data-en="PCI-DSS Payment Security" data-bn="নিরাপদ পেমেন্ট গেটওয়ে">PCI-DSS Payment Security</h4>
                    <p data-en="All financial transactions are processed through SSLCommerz and bKash certified gateways. Financial credentials are never stored on our servers." data-bn="সব আর্থিক লেনদেন SSLCommerz ও বিকাশ-এর নিরাপদ গেটওয়ের মাধ্যমে সম্পন্ন হয়। কোনো সংবেদনশীল তথ্য সার্ভারে সংরক্ষণ করা হয় না।">All financial transactions are processed through SSLCommerz and bKash certified gateways. Financial credentials are never stored on our servers.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tech-card">
                    <div class="tech-icon" style="background:#f5f3ff;color:#8b5cf6;"><i class="bi bi-geo-alt-fill"></i></div>
                    <h4 data-en="GPS Field Verification" data-bn="GPS ফিল্ড ভেরিফিকেশন">GPS Field Verification</h4>
                    <p data-en="Volunteer field visits are GPS-tagged and timestamped, confirming actual visits to beneficiary locations with encrypted photo documentation." data-bn="স্বেচ্ছাসেবকদের সরেজমিন পরিদর্শন GPS লোকেশন ও সময়সহ রেকর্ড করা হয়, যা অডিটের স্বচ্ছতা নিশ্চিত করে।">Volunteer field visits are GPS-tagged and timestamped, confirming actual visits to beneficiary locations with encrypted photo documentation.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tech-card">
                    <div class="tech-icon" style="background:#fdf2f8;color:#ec4899;"><i class="bi bi-bar-chart-fill"></i></div>
                    <h4 data-en="Real-Time Analytics" data-bn="রিয়েল-টাইম অ্যানালিটিক্স">Real-Time Analytics</h4>
                    <p data-en="Live dashboards for donors, administrators, and the Shariah board track every Taka — collection rates, disbursement velocity, and regional coverage." data-bn="দাতা, অ্যাডমিন এবং শরীয়াহ বোর্ডের জন্য লাইভ ড্যাশবোর্ডে প্রতিটি টাকার সংগ্রহ ও বিতরণের হিসাব দেখা যায়।">Live dashboards for donors, administrators, and the Shariah board track every Taka — collection rates, disbursement velocity, and regional coverage.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="tech-card">
                    <div class="tech-icon" style="background:#f0fdf4;color:#10b981;"><i class="bi bi-phone-fill"></i></div>
                    <h4 data-en="Mobile-First Design" data-bn="মোবাইল-ফার্স্ট ডিজাইন">Mobile-First Design</h4>
                    <p data-en="Designed for fast performance on mobile devices across Bangladesh, with bilingual Bangla/English interfaces for easy rural accessibility." data-bn="বাংলাদেশের সব এলাকার মোবাইল ব্যবহারকারীদের জন্য দ্রুতগতির এবং বাংলা ও ইংরেজি উভয় ভাষায় সহজবোধ্য ইন্টারফেস।">Designed for fast performance on mobile devices across Bangladesh, with bilingual Bangla/English interfaces for easy rural accessibility.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── FAQ ── --}}
<section class="faq-section" id="faq">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge"><i class="bi bi-question-circle-fill"></i> <span data-en="FAQ" data-bn="জিজ্ঞাসা">FAQ</span></div>
            <h2 class="section-title" data-en="Frequently Asked Questions" data-bn="সচরাচর জিজ্ঞাসিত প্রশ্নাবলি">Frequently Asked Questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @foreach([
                    ['Is CZM Bangladesh government-regulated?', 'সিজেডএম বাংলাদেশ কি নিবন্ধিত ও অনুমোদিত?', 'Yes. CZM Bangladesh is registered with the Bangladesh NGO Bureau and operates under the supervision of the Ministry of Religious Affairs. All operations are independently audited annually by a Chartered Accountant firm.', 'হ্যাঁ। সিজেডএম বাংলাদেশ সংশ্লিষ্ট কর্তৃপক্ষের বিধিমালা মেনে পরিচালিত হয় এবং প্রতি বছর স্বাধীন অডিট ফার্ম দ্বারা নিরীক্ষিত হয়।'],
                    ['How do I know my Zakat reached a real beneficiary?', 'আমার যাকাত প্রকৃত অভাবীর কাছে পৌঁছেছে তা কীভাবে বুঝব?', 'Your donor dashboard shows the full chain — payment confirmation, fund allocation, Shariah approval, disbursement date, and the beneficiary\'s district and category. Blockchain hashes are also available for technical verification.', 'আপনার ডোনার ড্যাশবোর্ডে পেমেন্ট কনফার্মেশন, তহবিল বরাদ্দ, শরীয়াহ অনুমোদন, বিতরণের তারিখ এবং ব্লকচেইন হ্যাশসহ পুরো বিবরণ দেখা যায়।'],
                    ['What if my application is rejected?', 'আমার আবেদন বাতিল হলে কী করণীয়?', 'You will receive an SMS and email explaining the reason. You may reapply after 30 days with updated information, or appeal the decision through our formal grievance process — which is reviewed by a committee within 7 working days.', 'কারণ উল্লেখ করে আপনাকে SMS ও ইমেইল পাঠানো হবে। ৩০ দিন পর আপডেট তথ্যসহ পুনরায় আবেদন করতে পারবেন অথবা ৭ কর্মদিবসের মধ্যে আপিল করতে পারবেন।'],
                    ['Can I specify where my Zakat goes?', 'আমি কি নির্দিষ্ট খাতে যাকাত দিতে পারব?', 'You can choose a broad category (e.g., education, medical, extreme poverty). However, the final allocation of funds within that category is determined by our Shariah board to ensure equitable distribution.', 'আপনি শিক্ষা, চিকিৎসা বা চরম দারিদ্র্য ইত্যাদি খাত নির্বাচন করতে পারবেন। শরীয়াহ বোর্ড ন্যায়সংগতভাবে প্রকৃত হকদারদের মধ্যে তা বণ্টন নিশ্চিত করে।'],
                    ['Is online Zakat payment Shariah-valid?', 'অনলাইনে যাকাত প্রদান কি শরীয়াহসম্মত?', 'Yes. Our Shariah Advisory Board has issued a Fatwa confirming that digital Zakat payments are fully valid under Hanafi jurisprudence, provided the amount is correctly calculated and the intention (niyyah) is made at the time of payment.', 'হ্যাঁ। সঠিকভাবে হিসাব করে যাকাতের নিয়তসহ ডিজিটাল মাধ্যমে যাকাত আদায় করা সম্পূর্ণ শরীয়াহসম্মত।'],
                    ['How are volunteer field workers selected?', 'মাঠপর্যায়ের স্বেচ্ছাসেবকদের কীভাবে নির্বাচন করা হয়?', 'Volunteers undergo a 3-day training program, background verification through NID records, and must be recommended by a partner organization. They are periodically re-evaluated based on accuracy and timeliness of their field reports.', 'স্বেচ্ছাসেবকদের এনআইডি যাচাই, পার্টনার প্রতিষ্ঠানের সুপারিশ এবং প্রশিক্ষণের পর নিয়োগ দেওয়া হয়।'],
                ] as $faq)
                <div class="faq-item" onclick="toggleFaq(this)">
                    <div class="faq-q">
                        <span data-en="{{ $faq[0] }}" data-bn="{{ $faq[1] }}">{{ $faq[0] }}</span>
                        <i class="bi bi-plus-circle-fill"></i>
                    </div>
                    <div class="faq-a" style="display:none;" data-en="{{ $faq[2] }}" data-bn="{{ $faq[3] }}">{{ $faq[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<section class="how-cta">
    <div class="container" style="position:relative;z-index:2;">
        <div class="section-badge" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.85);margin-bottom:24px;">
            <i class="bi bi-stars"></i> <span data-en="Ready to Begin?" data-bn="শুরু করতে প্রস্তুত?">Ready to Begin?</span>
        </div>
        <h2 data-en="Start Your Zakat Journey Today" data-bn="আজই আপনার যাকাত আদায় শুরু করুন">Start Your Zakat Journey Today</h2>
        <p data-en="Join over 24,000 donors who are fulfilling their Islamic duty with complete confidence and transparency." data-bn="সম্পূর্ণ আস্থা ও স্বচ্ছতার সাথে যাকাত আদায়কারী হাজারো দাতার সাথে যুক্ত হোন।">Join over 24,000 donors who are fulfilling their Islamic duty with complete confidence and transparency.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="{{ url('/pay') }}" class="btn-pub-primary" style="padding:14px 32px;font-size:1rem;">
                <i class="bi bi-heart-fill"></i> <span data-en="Pay Zakat Now" data-bn="এখনই যাকাত দিন">Pay Zakat Now</span>
            </a>
            <a href="{{ url('/apply') }}" class="btn-pub-outline" style="padding:14px 28px;font-size:1rem;background:transparent;color:white;border-color:rgba(255,255,255,0.4);">
                <i class="bi bi-file-earmark-plus-fill"></i> <span data-en="Apply for Aid" data-bn="সহায়তার আবেদন">Apply for Aid</span>
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function toggleFaq(el) {
        const ans = el.querySelector('.faq-a');
        const icon = el.querySelector('.faq-q i');
        const isOpen = ans.style.display !== 'none';
        // close all
        document.querySelectorAll('.faq-a').forEach(a => a.style.display = 'none');
        document.querySelectorAll('.faq-q i').forEach(i => { i.className = 'bi bi-plus-circle-fill'; });
        if (!isOpen) {
            ans.style.display = 'block';
            icon.className = 'bi bi-dash-circle-fill';
            el.style.borderColor = '#10b981';
        }
    }
    function applyPageTranslations(lang) {
        document.querySelectorAll('[data-en][data-bn]').forEach(el => {
            el.textContent = lang === 'bn' ? el.getAttribute('data-bn') : el.getAttribute('data-en');
        });
        document.querySelectorAll('[data-html-en][data-html-bn]').forEach(el => {
            el.innerHTML = lang === 'bn' ? el.getAttribute('data-html-bn') : el.getAttribute('data-html-en');
        });
    }
</script>
@endpush
